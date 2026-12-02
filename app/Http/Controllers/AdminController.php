<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\School;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = ['Siswa aktif' => DB::table('students')->where('active', true)->count(),
            'Guru' => School::published('teachers')->count(), 'Berita & artikel' => School::published('news')->count(),
            'Pengumuman' => School::published('announcements')->count()];
        $logs = DB::table('activity_logs')->latest('id')->limit(8)->get();
        $recentContents = DB::table('contents')->latest('id')->limit(5)->get();
        return view('admin.dashboard', compact('stats', 'logs', 'recentContents'));
    }

    public function index(Request $request, string $module)
    {
        abort_unless(isset(School::MODULES[$module]), 404);
        if (in_array($module, ['profile', 'ppdb'], true)) {
            $item = DB::table('contents')->where('module', $module)->latest('id')->first();
            $parents = collect();
            $media = collect();
            return view('admin.content_form', compact('module', 'item', 'parents', 'media'));
        }
        $summary = [
            'total' => DB::table('contents')->where('module', $module)->count(),
            'published' => DB::table('contents')->where('module', $module)->where('status', 'published')->count(),
            'draft' => DB::table('contents')->where('module', $module)->where('status', 'draft')->count(),
        ];
        $status = in_array($request->query('status'), ['published', 'draft', 'scheduled', 'archived'], true) ? $request->query('status') : null;
        $items = DB::table('contents')->where('module', $module)->when($status, function ($q) use ($status) {
            $q->where('status', $status);
        })->when($request->filled('q'), function ($q) use ($request) {
            $q->where('title', 'like', '%'.$request->query('q').'%');
        })->latest('id')->paginate(15)->withQueryString();
        return view('admin.contents', compact('module', 'items', 'summary'));
    }

    public function mediaLibrary()
    {
        $additional = DB::table('content_media')->join('contents', 'contents.id', '=', 'content_media.content_id')
            ->select('content_media.id as id', 'content_media.path as path', 'content_media.alt_text as alt_text',
                'contents.title as content_title', 'contents.module as content_module', 'contents.id as owner_id',
                'content_media.created_at as created_at');
        $primary = DB::table('contents')->whereNotNull('image_path')->where('image_path', '!=', '')
            ->select('contents.id as id', 'contents.image_path as path', 'contents.image_alt as alt_text',
                'contents.title as content_title', 'contents.module as content_module', 'contents.id as owner_id',
                'contents.updated_at as created_at');
        $media = DB::query()->fromSub($additional->unionAll($primary), 'media')->orderByDesc('created_at')->paginate(24);
        return view('admin.media', compact('media'));
    }

    public function edit(string $module, ?int $id = null)
    {
        abort_unless(isset(School::MODULES[$module]), 404);
        $item = $id ? DB::table('contents')->where('module', $module)->where('id', $id)->first() : null;
        if ($id) abort_unless($item, 404);
        $parents = $module === 'organization' ? DB::table('contents')->where('module', 'organization')->when($id, function ($q) use ($id) { $q->where('id', '!=', $id); })->orderBy('sort_order')->get() : collect();
        $media = $item ? DB::table('content_media')->where('content_id', $item->id)->orderBy('sort_order')->get() : collect();
        return view('admin.content_form', compact('module', 'item', 'parents', 'media'));
    }

    public function save(Request $request, string $module, ?int $id = null)
    {
        abort_unless(isset(School::MODULES[$module]), 404);
        $item = $id ? DB::table('contents')->where('module', $module)->where('id', $id)->first() : null;
        if ($id) abort_unless($item, 404);
        $data = $request->validate(['title' => 'required|string|max:255', 'slug' => 'nullable|alpha_dash|max:255',
            'summary' => 'nullable|string|max:500', 'body' => 'nullable|string|max:50000',
            'category' => 'nullable|string|max:120', 'extra' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120', 'image_alt' => 'nullable|string|max:255',
            'attachment' => 'nullable|file|mimes:pdf|max:10240',
            'status' => 'required|in:draft,published,scheduled,archived', 'publish_at' => 'nullable|date',
            'starts_at' => 'nullable|date', 'ends_at' => 'nullable|date|after_or_equal:starts_at',
            'sort_order' => 'nullable|integer|min:0|max:999999']);
        $parentId = null;
        if ($module === 'organization' && $request->filled('parent_id')) {
            $parentId = (int) $request->input('parent_id');
            $parent = DB::table('contents')->where('module', 'organization')->where('id', $parentId)->first();
            if (!$parent || $parentId === $id) throw ValidationException::withMessages(['parent_id' => 'Atasan tidak valid.']);
            $cursor = $parent;
            while ($cursor && $cursor->parent_id) {
                if ((int) $cursor->parent_id === $id) throw ValidationException::withMessages(['parent_id' => 'Struktur organisasi tidak boleh melingkar.']);
                $cursor = DB::table('contents')->where('id', $cursor->parent_id)->first();
            }
        }
        if ($data['status'] === 'scheduled' && empty($data['publish_at'])) throw ValidationException::withMessages(['publish_at' => 'Tanggal terbit wajib diisi.']);
        $slug = ($data['slug'] ?? null) ?: Str::slug($data['title']);
        if (!$slug) $slug = 'konten-'.Str::random(8);
        if (DB::table('contents')->where('slug', $slug)->when($id, function ($q) use ($id) { $q->where('id', '!=', $id); })->exists()) {
            throw ValidationException::withMessages(['slug' => 'Slug sudah digunakan.']);
        }
        $values = ['module' => $module, 'title' => $data['title'], 'slug' => $slug,
            'summary' => $data['summary'] ?? null, 'body' => $data['body'] ?? null,
            'category' => $data['category'] ?? null, 'extra' => $data['extra'] ?? null,
            'image_alt' => $data['image_alt'] ?? null, 'status' => $data['status'],
            'publish_at' => $data['publish_at'] ?? null, 'starts_at' => $data['starts_at'] ?? null,
            'ends_at' => $data['ends_at'] ?? null, 'sort_order' => $data['sort_order'] ?? 0,
            'featured' => $request->boolean('featured'), 'updated_at' => now()];
        if ($module === 'organization') $values['parent_id'] = $parentId;
        if ($request->hasFile('image')) $values['image_path'] = $request->file('image')->store('images', 'public');
        if ($request->hasFile('attachment')) $values['attachment_path'] = $request->file('attachment')->store('documents', 'public');
        if ($item) DB::table('contents')->where('id', $id)->update($values);
        else DB::table('contents')->insert($values + ['created_by' => auth()->id(), 'created_at' => now()]);
        School::log($item ? 'content_updated' : 'content_created', $module.' / '.$data['title']);
        return redirect()->route('admin.contents', $module)->with('success', 'Konten berhasil disimpan.');
    }

    public function delete(string $module, int $id)
    {
        abort_unless(isset(School::MODULES[$module]), 404);
        $item = DB::table('contents')->where('module', $module)->where('id', $id)->first();
        abort_unless($item, 404);
        if ($module === 'organization') DB::table('contents')->where('parent_id', $id)->update(['parent_id' => null]);
        DB::table('contents')->where('id', $id)->delete();
        School::log('content_deleted', $module.' / '.$item->title);
        return back()->with('success', 'Konten dihapus.');
    }

    public function addMedia(Request $request, string $module, int $id)
    {
        abort_unless(in_array($module, ['gallery', 'facilities'], true), 404);
        abort_unless(DB::table('contents')->where('module', $module)->where('id', $id)->exists(), 404);
        $data = $request->validate(['images' => 'required|array|min:1|max:10', 'images.*' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'alt_text' => 'nullable|string|max:255']);
        foreach ($data['images'] as $image) {
            DB::table('content_media')->insert(['content_id' => $id, 'path' => $image->store('images', 'public'),
                'alt_text' => $data['alt_text'] ?? null, 'created_at' => now(), 'updated_at' => now()]);
        }
        School::log('media_uploaded', $module.' / ID '.$id);
        return back()->with('success', 'Foto berhasil ditambahkan.');
    }

    public function deleteMedia(string $module, int $id, int $mediaId)
    {
        abort_unless(in_array($module, ['gallery', 'facilities'], true), 404);
        $media = DB::table('content_media')->where('content_id', $id)->where('id', $mediaId)->first();
        abort_unless($media, 404);
        DB::table('content_media')->where('id', $mediaId)->delete();
        \Illuminate\Support\Facades\Storage::disk('public')->delete($media->path);
        School::log('media_deleted', $module.' / ID '.$id);
        return back()->with('success', 'Foto dihapus.');
    }

    public function classes()
    {
        return view('admin.classes', ['classes' => DB::table('school_classes')->orderBy('grade')->orderBy('name')->get()]);
    }

    public function saveClass(Request $request)
    {
        $data = $request->validate(['name' => 'required|string|max:30|unique:school_classes,name',
            'grade' => 'required|integer|between:1,6', 'school_year' => 'nullable|string|max:20']);
        DB::table('school_classes')->insert($data + ['active' => true, 'created_at' => now(), 'updated_at' => now()]);
        School::log('class_created', $data['name']);
        return back()->with('success', 'Kelas ditambahkan.');
    }

    public function students(Request $request)
    {
        $classes = DB::table('school_classes')->orderBy('grade')->get();
        $studentStats = ['total' => DB::table('students')->count(),
            'classes' => DB::table('school_classes')->count(),
            'active' => DB::table('students')->where('active', true)->count()];
        $students = DB::table('students')->join('school_classes', 'students.school_class_id', '=', 'school_classes.id')
            ->select('students.*', 'school_classes.name as class_name')
            ->when($request->filled('q'), function ($q) use ($request) { $q->where('students.name', 'like', '%'.$request->query('q').'%'); })
            ->when($request->filled('class'), function ($q) use ($request) { $q->where('school_class_id', $request->query('class')); })
            ->orderBy('school_classes.grade')->orderBy('students.name')->paginate(25)->withQueryString();
        $edit = $request->filled('edit') ? DB::table('students')->where('id', $request->query('edit'))->first() : null;
        if ($request->filled('edit')) abort_unless($edit, 404);
        return view('admin.students', compact('classes', 'students', 'edit', 'studentStats'));
    }

    public function saveStudent(Request $request, ?int $id = null)
    {
        if ($id) abort_unless(DB::table('students')->where('id', $id)->exists(), 404);
        $data = $request->validate(['name' => 'required|string|max:160', 'gender' => 'required|in:L,P',
            'school_class_id' => 'required|exists:school_classes,id', 'student_number' => 'nullable|string|max:40|unique:students,student_number,'.($id ?: 'NULL')]);
        $data['active'] = $request->boolean('active'); $data['updated_at'] = now();
        if ($id) DB::table('students')->where('id', $id)->update($data);
        else DB::table('students')->insert($data + ['created_at' => now()]);
        School::log('student_saved', 'Data siswa internal diperbarui');
        return redirect()->route('admin.students')->with('success', 'Data siswa disimpan.');
    }

    public function deleteStudent(int $id)
    {
        DB::table('students')->where('id', $id)->delete(); School::log('student_deleted', 'ID '.$id);
        return back()->with('success', 'Data siswa dihapus.');
    }

    public function schedules(Request $request)
    {
        $classes = DB::table('school_classes')->orderBy('grade')->get();
        $schedules = DB::table('schedules')->join('school_classes', 'schedules.school_class_id', '=', 'school_classes.id')
            ->select('schedules.*', 'school_classes.name as class_name')->orderBy('school_classes.grade')->orderBy('day')->orderBy('starts_at')->get();
        return view('admin.schedules', compact('classes', 'schedules'));
    }

    public function saveSchedule(Request $request)
    {
        $data = $request->validate(['school_class_id' => 'required|exists:school_classes,id', 'day' => 'required|integer|between:1,6',
            'starts_at' => 'required|date_format:H:i', 'ends_at' => 'required|date_format:H:i|after:starts_at',
            'subject' => 'required|string|max:120', 'teacher_name' => 'nullable|string|max:160']);
        DB::transaction(function () use ($data) {
            DB::table('school_classes')->where('id', $data['school_class_id'])->lockForUpdate()->first();
            $overlap = DB::table('schedules')->where('school_class_id', $data['school_class_id'])->where('day', $data['day'])
                ->where('starts_at', '<', $data['ends_at'])->where('ends_at', '>', $data['starts_at'])->exists();
            if ($overlap) throw ValidationException::withMessages(['starts_at' => 'Jam bertabrakan dengan jadwal kelas ini.']);
            DB::table('schedules')->insert($data + ['created_at' => now(), 'updated_at' => now()]);
            School::log('schedule_created', $data['subject']);
        });
        return back()->with('success', 'Jadwal ditambahkan.');
    }

    public function deleteSchedule(int $id)
    {
        DB::table('schedules')->where('id', $id)->delete(); School::log('schedule_deleted', 'ID '.$id);
        return back()->with('success', 'Jadwal dihapus.');
    }

    public function messages(Request $request)
    {
        $messages = DB::table('contact_messages')->when($request->filled('status'), function ($q) use ($request) {
            $q->where('status', $request->query('status'));
        })->latest('id')->paginate(20)->withQueryString();
        return view('admin.messages', compact('messages'));
    }

    public function messageStatus(Request $request, int $id)
    {
        $data = $request->validate(['status' => 'required|in:unread,read,replied']);
        DB::table('contact_messages')->where('id', $id)->update($data + ['updated_at' => now()]);
        School::log('message_status', 'Pesan '.$id.' menjadi '.$data['status']);
        return back()->with('success', 'Status pesan diperbarui.');
    }

    public function settings()
    {
        return view('admin.settings');
    }

    public function saveSettings(Request $request)
    {
        $data = $request->validate(['school_name' => 'required|string|max:160', 'school_tagline' => 'nullable|string|max:255',
            'school_address' => 'nullable|string|max:500', 'school_email' => 'nullable|email|max:160',
            'school_phone' => 'nullable|string|max:50', 'school_whatsapp' => 'nullable|string|max:40',
            'maps_url' => 'nullable|url|max:500', 'instagram' => 'nullable|url|max:500',
            'ppdb_year' => 'nullable|string|max:30', 'ppdb_status' => 'required|in:Belum dibuka,Dibuka,Ditutup',
            'ppdb_external_url' => 'nullable|url|max:500', 'ppdb_period' => 'nullable|string|max:150',
            'student_consent_reference' => 'nullable|string|max:255',
            'school_logo_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120']);
        if ($request->hasFile('school_logo_file')) {
            $data['school_logo'] = $request->file('school_logo_file')->store('branding', 'public');
        }
        unset($data['school_logo_file']);
        $data['student_directory_public_enabled'] = $request->boolean('student_directory_public_enabled') ? '1' : '0';
        $data['student_consent_documented'] = $request->boolean('student_consent_documented') ? '1' : '0';
        if ($data['student_directory_public_enabled'] === '1' && ($data['student_consent_documented'] !== '1' || empty($data['student_consent_reference']))) {
            throw ValidationException::withMessages(['student_consent_documented' => 'Konfirmasi dan referensi dokumen persetujuan wajib diisi sebelum publikasi.']);
        }
        foreach ($data as $key => $value) DB::table('school_settings')->updateOrInsert(['key' => $key], ['value' => $value ?? '']);
        School::log('settings_updated', 'Pengaturan situs diperbarui');
        return back()->with('success', 'Pengaturan disimpan.');
    }

    public function users() { return view('admin.users', ['users' => User::orderBy('name')->get()]); }

    public function createUser(Request $request)
    {
        $data = $request->validate(['name' => 'required|string|min:4|max:80|unique:users,name', 'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|regex:/[A-Za-z]/|regex:/[0-9]/', 'role' => 'required|in:Administrator,Editor']);
        User::create(['name' => $data['name'], 'email' => $data['email'], 'password' => Hash::make($data['password']), 'role' => $data['role']]);
        School::log('user_created', $data['name']);
        return back()->with('success', 'Pengguna dibuat.');
    }

    public function updateUser(Request $request, int $id)
    {
        $user = User::findOrFail($id);
        $data = $request->validate(['role' => 'required|in:Administrator,Editor', 'password' => 'nullable|min:8|regex:/[A-Za-z]/|regex:/[0-9]/']);
        $active = $request->boolean('active');
        if ($user->role === 'Administrator' && (!$active || $data['role'] !== 'Administrator') && User::where('role', 'Administrator')->where('active', true)->count() <= 1) {
            throw ValidationException::withMessages(['role' => 'Administrator aktif terakhir tidak dapat dinonaktifkan atau diturunkan.']);
        }
        if ($user->id === auth()->id() && !$active) throw ValidationException::withMessages(['active' => 'Akun sendiri tidak dapat dinonaktifkan.']);
        $values = ['role' => $data['role'], 'active' => $active];
        if (!empty($data['password'])) $values['password'] = Hash::make($data['password']);
        $user->forceFill($values)->save(); School::log('user_updated', $user->name);
        return back()->with('success', 'Pengguna diperbarui.');
    }
}

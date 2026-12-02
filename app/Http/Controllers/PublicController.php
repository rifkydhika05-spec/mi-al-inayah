<?php

namespace App\Http\Controllers;

use App\Support\School;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PublicController extends Controller
{
    public function home()
    {
        $featured = [];
        foreach (['achievements', 'news', 'announcements', 'facilities', 'extracurricular'] as $module) {
            $featured[$module] = School::published($module)->orderByDesc('featured')->latest('id')->limit(3)->get();
        }
        $banner = School::published('banners')->orderByDesc('featured')->orderBy('sort_order')->first();
        $intro = School::published('profile')->whereNotNull('image_path')->orderBy('sort_order')->first();
        $greeting = School::published('profile')->where('category', 'like', '%sambutan%')->first();
        $uniforms = School::published('uniforms')->orderBy('sort_order')->limit(6)->get();
        return view('public.home', compact('featured', 'banner', 'intro', 'greeting', 'uniforms'));
    }

    public function listing(Request $request, string $module)
    {
        abort_unless(isset(School::MODULES[$module]), 404);
        if ($module === 'profile') {
            $items = School::published('profile')->orderBy('sort_order')->get();
            $visions = School::published('vision')->orderBy('sort_order')->limit(3)->get();
            $programs = School::published('program')->orderBy('sort_order')->limit(3)->get();
            return view('public.profile', compact('items', 'visions', 'programs'));
        }
        if ($module === 'vision') {
            $items = School::published('vision')->orderBy('sort_order')->get();
            return view('public.vision', compact('items'));
        }
        if ($module === 'organization') {
            $members = School::published('organization')->orderBy('sort_order')->get();
            $groups = $members->groupBy(function ($item) { return $item->parent_id ?: 0; });
            return view('public.organization', compact('groups', 'members'));
        }
        if ($module === 'facilities') {
            $published = School::published('facilities')->orderBy('sort_order')->latest('id')->get();
            $reservedSlugs = DB::table('contents')->whereIn('slug', collect(config('facilities'))->pluck('slug'))->pluck('slug');
            $facilities = collect(config('facilities'))
                ->reject(fn ($facility) => $reservedSlugs->contains($facility['slug']))
                ->map(fn ($facility) => array_merge($facility, ['image_url' => asset($facility['image'])]));
            $managed = $published->map(fn ($item) => [
                'slug' => $item->slug,
                'title' => $item->title,
                'category' => $item->category ?: 'Fasilitas madrasah',
                'summary' => $item->summary ?: \Illuminate\Support\Str::limit(strip_tags($item->body ?? ''), 125),
                'image_url' => $item->image_path ? asset('storage/'.$item->image_path) : null,
                'image_alt' => $item->image_alt ?: $item->title,
            ]);
            $facilities = $facilities->concat($managed)->values();
            if ($request->filled('q')) {
                $term = mb_strtolower(trim($request->query('q')));
                $facilities = $facilities->filter(fn ($facility) => str_contains(mb_strtolower($facility['title'].' '.$facility['category']), $term))->values();
            }
            return view('public.facilities', compact('facilities'));
        }
        $query = School::published($module)->orderBy('sort_order')->latest('id');
        if ($request->filled('q')) $query->where('title', 'like', '%'.$request->query('q').'%');
        if ($request->filled('category')) $query->where('category', $request->query('category'));
        $items = $query->paginate($module === 'gallery' ? 4 : 12)->withQueryString();
        if ($module === 'program') {
            $visionItems = School::published('vision')->orderBy('sort_order')->get();
            return view('public.program', compact('module', 'items', 'visionItems'));
        }
        if ($module === 'gallery') {
            return view('public.gallery', compact('items'));
        }
        return view('public.listing', compact('module', 'items'));
    }

    public function detail(string $module, string $slug)
    {
        abort_unless(isset(School::MODULES[$module]), 404);
        if ($module === 'facilities') {
            $item = School::published('facilities')->where('slug', $slug)->first();
            if ($item) {
                $media = DB::table('content_media')->where('content_id', $item->id)->orderBy('sort_order')->orderBy('id')->get();
                $facility = [
                    'slug' => $item->slug,
                    'title' => $item->title,
                    'category' => $item->category ?: 'Fasilitas madrasah',
                    'summary' => $item->summary,
                    'body' => $item->body,
                    'image_url' => $item->image_path ? asset('storage/'.$item->image_path) : null,
                    'image_alt' => $item->image_alt ?: $item->title,
                    'photos' => $media->map(fn ($photo) => [
                        'url' => asset('storage/'.$photo->path),
                        'alt' => $photo->alt_text ?: $item->title,
                    ])->all(),
                ];
            } else {
                abort_if(DB::table('contents')->where('slug', $slug)->exists(), 404);
                $facility = collect(config('facilities'))->firstWhere('slug', $slug);
                abort_unless($facility, 404);
                $facility['image_url'] = asset($facility['image']);
                $facility['photos'] = [['url' => asset($facility['detail_image']), 'alt' => $facility['detail_alt']]];
            }
            return view('public.facility-detail', compact('facility'));
        }
        $item = School::published($module)->where('slug', $slug)->first();
        abort_unless($item, 404);
        $media = DB::table('content_media')->where('content_id', $item->id)->orderBy('sort_order')->orderBy('id')->get();
        return view('public.detail', compact('module', 'item', 'media'));
    }

    public function information(Request $request)
    {
        $published = DB::table('contents')->whereIn('module', ['news', 'announcements', 'agenda'])
            ->where('status', 'published')->where(function ($q) {
                $q->whereNull('publish_at')->orWhere('publish_at', '<=', now());
            });
        $showExamples = !(clone $published)->exists();
        $activeFilter = $request->query('filter', 'all');
        if (!in_array($activeFilter, ['all', 'news', 'activities', 'announcements', 'academic'], true)) {
            $activeFilter = 'all';
        }

        $items = (clone $published)->when($activeFilter === 'news', function ($q) {
                $q->where('module', 'news');
            })->when($activeFilter === 'activities', function ($q) {
                $q->where(function ($q) {
                    $q->where('module', 'agenda')->orWhere('category', 'like', '%kegiatan%');
                });
            })->when($activeFilter === 'announcements', function ($q) {
                $q->where('module', 'announcements');
            })->when($activeFilter === 'academic', function ($q) {
                $q->where('category', 'like', '%akademik%');
            })->when($request->filled('q'), function ($q) use ($request) {
                $q->where('title', 'like', '%'.$request->query('q').'%');
            })->latest('id')->paginate(6)->withQueryString();

        return view('public.information', compact('items', 'activeFilter', 'showExamples'));
    }

    public function students(Request $request)
    {
        $classes = DB::table('school_classes')->where('active', true)->orderBy('grade')->orderBy('name')->get();
        $public = School::setting('student_directory_public_enabled') === '1'
            && School::setting('student_consent_documented') === '1'
            && School::setting('student_consent_reference') !== '';
        $students = null;
        if ($public) {
            $students = DB::table('students')->join('school_classes', 'students.school_class_id', '=', 'school_classes.id')
                ->where('students.active', true)->select('students.name', 'students.gender', 'school_classes.name as class_name')
                ->when($request->filled('q'), function ($q) use ($request) { $q->where('students.name', 'like', '%'.$request->query('q').'%'); })
                ->when($request->filled('class'), function ($q) use ($request) { $q->where('school_classes.id', $request->query('class')); })
                ->orderBy('school_classes.grade')->orderBy('students.name')->paginate(25)->withQueryString();
        }
        return view('public.students', compact('classes', 'students', 'public'));
    }

    public function schedule(Request $request)
    {
        $classes = DB::table('school_classes')->where('active', true)->orderBy('grade')->get();
        $selected = $classes->firstWhere('id', (int) $request->query('class')) ?? $classes->first();
        $schedules = $selected ? DB::table('schedules')->where('school_class_id', $selected->id)->orderBy('day')->orderBy('starts_at')->get()->groupBy('day') : collect();
        return view('public.schedule', compact('classes', 'selected', 'schedules'));
    }

    public function ppdb()
    {
        $items = School::published('ppdb')->orderBy('sort_order')->get();
        // First PPDB contact on the school banner supplied for this website.
        $whatsappNumber = trim(School::setting('school_whatsapp')) ?: '085219892673';
        $whatsappMessage = 'Assalamualaikum, saya ingin bertanya mengenai pendaftaran siswa baru MI Al-Inayah. Mohon informasi persyaratan, biaya, dan alur pendaftaran. Terima kasih.';
        $whatsappUrl = School::whatsappUrl($whatsappNumber, $whatsappMessage);
        return view('public.ppdb', compact('items', 'whatsappUrl'));
    }

    public function contact()
    {
        return view('public.contact');
    }

    public function sendContact(Request $request)
    {
        $data = $request->validate(['name' => 'required|string|max:120', 'contact' => 'required|string|max:160',
            'subject' => 'required|string|max:200', 'message' => 'required|string|min:10|max:5000', 'website' => 'prohibited']);
        DB::table('contact_messages')->insert(['name' => $data['name'], 'contact' => $data['contact'],
            'subject' => $data['subject'], 'message' => $data['message'], 'status' => 'unread', 'created_at' => now(), 'updated_at' => now()]);
        return back()->with('success', 'Pesan berhasil dikirim.');
    }

    public function sitemap()
    {
        $urls = [url('/'), route('public.information'), route('public.ppdb'), route('public.contact')];
        foreach (array_keys(School::MODULES) as $module) $urls[] = route('public.listing', $module);
        foreach (School::published('news')->get(['slug']) as $item) $urls[] = route('public.detail', ['news', $item->slug]);
        return response()->view('public.sitemap', compact('urls'))->header('Content-Type', 'application/xml');
    }
}

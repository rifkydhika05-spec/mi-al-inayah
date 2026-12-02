<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/informasi', [PublicController::class, 'information'])->name('public.information');
Route::get('/siswa', [PublicController::class, 'students'])->name('public.students');
Route::get('/jadwal', [PublicController::class, 'schedule'])->name('public.schedule');
Route::get('/ppdb', [PublicController::class, 'ppdb'])->name('public.ppdb');
Route::get('/kontak', [PublicController::class, 'contact'])->name('public.contact');
Route::post('/kontak', [PublicController::class, 'sendContact'])->middleware('throttle:5,15')->name('public.contact.send');
Route::get('/sitemap.xml', [PublicController::class, 'sitemap']);

foreach (['profil/visi-misi' => 'vision', 'profil' => 'profile', 'program' => 'program', 'guru' => 'teachers',
    'prestasi' => 'achievements', 'fasilitas' => 'facilities', 'ekstrakurikuler' => 'extracurricular',
    'struktur-organisasi' => 'organization', 'berita' => 'news', 'pengumuman' => 'announcements',
    'agenda' => 'agenda', 'galeri' => 'gallery', 'video' => 'videos'] as $path => $module) {
    Route::get('/'.$path, function (\Illuminate\Http\Request $request) use ($module) {
        return app(PublicController::class)->listing($request, $module);
    })->name('public.'.$module);
    Route::get('/'.$path.'/{slug}', function ($slug) use ($module) {
        return app(PublicController::class)->detail($module, $slug);
    })->name('public.'.$module.'.detail');
}
Route::get('/konten/{module}', [PublicController::class, 'listing'])->name('public.listing');
Route::get('/konten/{module}/{slug}', [PublicController::class, 'detail'])->name('public.detail');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.submit');
    Route::get('/forgot-password', [AuthController::class, 'forgotForm'])->name('forgot');
    Route::post('/forgot-password', [AuthController::class, 'forgot'])->middleware('throttle:5,15')->name('forgot.submit');
    Route::get('/reset-password/{token}', [AuthController::class, 'resetForm'])->name('reset');
    Route::post('/reset-password', [AuthController::class, 'reset'])->name('reset.submit');
    Route::middleware(['auth', 'active.user'])->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/media', [AdminController::class, 'mediaLibrary'])->name('media');
        Route::get('/konten/{module}', [AdminController::class, 'index'])->name('contents');
        Route::get('/konten/{module}/tambah', [AdminController::class, 'edit'])->name('contents.create');
        Route::post('/konten/{module}', [AdminController::class, 'save'])->name('contents.store');
        Route::get('/konten/{module}/{id}/edit', [AdminController::class, 'edit'])->name('contents.edit');
        Route::put('/konten/{module}/{id}', [AdminController::class, 'save'])->name('contents.update');
        Route::delete('/konten/{module}/{id}', [AdminController::class, 'delete'])->name('contents.delete');
        Route::post('/konten/{module}/{id}/media', [AdminController::class, 'addMedia'])->name('contents.media.store');
        Route::delete('/konten/{module}/{id}/media/{mediaId}', [AdminController::class, 'deleteMedia'])->name('contents.media.delete');
        Route::get('/kelas', [AdminController::class, 'classes'])->name('classes');
        Route::post('/kelas', [AdminController::class, 'saveClass'])->name('classes.store');
        Route::get('/siswa', [AdminController::class, 'students'])->name('students');
        Route::post('/siswa', [AdminController::class, 'saveStudent'])->name('students.store');
        Route::put('/siswa/{id}', [AdminController::class, 'saveStudent'])->name('students.update');
        Route::delete('/siswa/{id}', [AdminController::class, 'deleteStudent'])->name('students.delete');
        Route::get('/jadwal', [AdminController::class, 'schedules'])->name('schedules');
        Route::post('/jadwal', [AdminController::class, 'saveSchedule'])->name('schedules.store');
        Route::delete('/jadwal/{id}', [AdminController::class, 'deleteSchedule'])->name('schedules.delete');
        Route::get('/pesan', [AdminController::class, 'messages'])->name('messages');
        Route::put('/pesan/{id}', [AdminController::class, 'messageStatus'])->name('messages.status');
        Route::middleware('admin.only')->group(function () {
            Route::get('/pengaturan', [AdminController::class, 'settings'])->name('settings');
            Route::put('/pengaturan', [AdminController::class, 'saveSettings'])->name('settings.update');
            Route::get('/pengguna', [AdminController::class, 'users'])->name('users');
            Route::post('/pengguna', [AdminController::class, 'createUser'])->name('users.store');
            Route::put('/pengguna/{id}', [AdminController::class, 'updateUser'])->name('users.update');
        });
    });
});

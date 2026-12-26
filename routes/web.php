<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FormBuilderController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\RegistrationController;
use App\Http\Controllers\Admin\ResourceController;
use App\Http\Controllers\Admin\SchoolController;
use App\Http\Controllers\Admin\SchoolRuleController;
use App\Http\Controllers\Admin\SchoolSurahController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\SliderPhotoController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\StudentParentController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\PpdbAuthController;
use App\Http\Controllers\PpdbController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\SitemapController;
use App\Http\Middleware\CheckPageMaintenance;
use App\Http\Middleware\EnsureRole;
use Illuminate\Support\Facades\Route;

// Rute SEO & AI Readiness: sitemap.xml
Route::get('sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

/*
|--------------------------------------------------------------------------
| Panel admin  (/admin)  — harus didaftarkan SEBELUM rute sekolah
|--------------------------------------------------------------------------
*/
// Nama 'login' wajib ada: dipakai middleware `auth` untuk mengarahkan tamu.
Route::get('admin/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('admin/login', [AuthController::class, 'login'])->middleware('throttle:6,1')->name('admin.login.submit');

Route::middleware(['auth', EnsureRole::class.':super_admin,admin,operator'])
    ->prefix('admin')->name('admin.')->group(function () {

        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');

        // Modul CRUD (berita, galeri, guru, program, keunggulan, faq) — izin per modul di config/admin.php
        Route::prefix('r/{resource}')->where(['resource' => '[a-z]+'])->name('resource.')->group(function () {
            Route::get('/', [ResourceController::class, 'index'])->name('index');
            Route::get('create', [ResourceController::class, 'create'])->name('create');
            Route::post('/', [ResourceController::class, 'store'])->name('store');
            Route::get('{id}/edit', [ResourceController::class, 'edit'])->whereNumber('id')->name('edit');
            Route::match(['put', 'post'], '{id}', [ResourceController::class, 'update'])->whereNumber('id')->name('update');
            Route::delete('{id}', [ResourceController::class, 'destroy'])->whereNumber('id')->name('destroy');
        });

        // Admin sekolah + super admin
        Route::middleware(EnsureRole::class.':super_admin,admin')->group(function () {
            Route::get('pengaturan', [SettingsController::class, 'edit'])->name('settings');
            Route::match(['put', 'post'], 'pengaturan', [SettingsController::class, 'update'])->name('settings.update');

            // Form builder pendaftaran PPDB per jenjang
            Route::get('formulir-ppdb', [FormBuilderController::class, 'edit'])->name('ppdb.form-builder');
            Route::put('formulir-ppdb', [FormBuilderController::class, 'update'])->name('ppdb.form-builder.update');
            Route::post('formulir-ppdb/reset', [FormBuilderController::class, 'reset'])->name('ppdb.form-builder.reset');

            Route::get('ppdb', [RegistrationController::class, 'index'])->name('ppdb.index');
            Route::get('ppdb/export', [RegistrationController::class, 'export'])->name('ppdb.export');
            Route::get('ppdb/{id}', [RegistrationController::class, 'show'])->whereNumber('id')->name('ppdb.show');
            Route::put('ppdb/{id}', [RegistrationController::class, 'update'])->whereNumber('id')->name('ppdb.update');
            Route::post('ppdb/{id}/sinkron-siswa', [RegistrationController::class, 'syncStudent'])->whereNumber('id')->name('ppdb.sync-student');
            Route::delete('ppdb/{id}', [RegistrationController::class, 'destroy'])->whereNumber('id')->name('ppdb.destroy');
            Route::get('ppdb/{id}/dokumen/{field}', [RegistrationController::class, 'document'])
                ->whereNumber('id')->name('ppdb.document');

            // Data Siswa per jenjang (PAUD sampai SMA)
            Route::prefix('siswa')->name('students.')->group(function () {
                Route::get('/', [StudentController::class, 'index'])->name('index');
                Route::get('export', [StudentController::class, 'export'])->name('export');
                Route::post('sinkron-ppdb', [StudentController::class, 'syncPpdb'])->name('sync-ppdb');
                Route::get('create', [StudentController::class, 'create'])->name('create');
                Route::post('/', [StudentController::class, 'store'])->name('store');
                Route::get('{id}/edit', [StudentController::class, 'edit'])->whereNumber('id')->name('edit');
                Route::match(['put', 'post'], '{id}', [StudentController::class, 'update'])->whereNumber('id')->name('update');
                Route::delete('{id}', [StudentController::class, 'destroy'])->whereNumber('id')->name('destroy');
                Route::get('{id}/foto', [StudentController::class, 'photo'])->whereNumber('id')->name('photo');
            });

            // Data Orang Tua / Wali per jenjang (PAUD sampai SMA)
            Route::prefix('orang-tua')->name('parents.')->group(function () {
                Route::get('/', [StudentParentController::class, 'index'])->name('index');
                Route::get('export', [StudentParentController::class, 'export'])->name('export');
                Route::get('create', [StudentParentController::class, 'create'])->name('create');
                Route::post('/', [StudentParentController::class, 'store'])->name('store');
                Route::get('{id}/edit', [StudentParentController::class, 'edit'])->whereNumber('id')->name('edit');
                Route::put('{id}', [StudentParentController::class, 'update'])->whereNumber('id')->name('update');
                Route::delete('{id}', [StudentParentController::class, 'destroy'])->whereNumber('id')->name('destroy');
            });

            // Tata Tertib per jenjang (PAUD sampai SMA; tidak berlaku untuk yayasan)
            Route::prefix('tata-tertib')->name('rules.')->group(function () {
                Route::get('/', [SchoolRuleController::class, 'index'])->name('index');
                Route::get('export', [SchoolRuleController::class, 'export'])->name('export');
                Route::post('muat-template', [SchoolRuleController::class, 'loadTemplate'])->name('load-template');
                Route::get('create', [SchoolRuleController::class, 'create'])->name('create');
                Route::post('/', [SchoolRuleController::class, 'store'])->name('store');
                Route::get('{id}/edit', [SchoolRuleController::class, 'edit'])->whereNumber('id')->name('edit');
                Route::put('{id}', [SchoolRuleController::class, 'update'])->whereNumber('id')->name('update');
                Route::delete('{id}', [SchoolRuleController::class, 'destroy'])->whereNumber('id')->name('destroy');
            });

            // Hafalan Surah per jenjang (PAUD sampai SMA; tidak berlaku untuk yayasan)
            Route::prefix('hafalan-surah')->name('surahs.')->group(function () {
                Route::get('/', [SchoolSurahController::class, 'index'])->name('index');
                Route::get('export', [SchoolSurahController::class, 'export'])->name('export');
                Route::post('muat-template', [SchoolSurahController::class, 'loadTemplate'])->name('load-template');
                Route::get('create', [SchoolSurahController::class, 'create'])->name('create');
                Route::post('/', [SchoolSurahController::class, 'store'])->name('store');
                Route::get('{id}/edit', [SchoolSurahController::class, 'edit'])->whereNumber('id')->name('edit');
                Route::put('{id}', [SchoolSurahController::class, 'update'])->whereNumber('id')->name('update');
                Route::delete('{id}', [SchoolSurahController::class, 'destroy'])->whereNumber('id')->name('destroy');
            });

            // Pesan kontak: dibatasi per jenjang di MessageController (AdminContext::schoolId())
            Route::get('pesan', [MessageController::class, 'index'])->name('messages.index');
            Route::post('pesan/{id}/baca', [MessageController::class, 'read'])->whereNumber('id')->name('messages.read');
            Route::post('pesan/{id}/balas', [MessageController::class, 'reply'])->whereNumber('id')->name('messages.reply');
            Route::delete('pesan/{id}', [MessageController::class, 'destroy'])->whereNumber('id')->name('messages.destroy');

            Route::get('akun', [UserController::class, 'index'])->name('users.index');
            Route::get('akun/create', [UserController::class, 'create'])->name('users.create');
            Route::post('akun', [UserController::class, 'store'])->name('users.store');
            Route::get('akun/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
            Route::put('akun/{user}', [UserController::class, 'update'])->name('users.update');
            Route::delete('akun/{user}', [UserController::class, 'destroy'])->name('users.destroy');
        });

        // Khusus super admin (yayasan)
        Route::middleware(EnsureRole::class.':super_admin')->group(function () {
            Route::post('pilih-sekolah', [DashboardController::class, 'switchSchool'])->name('switch-school');

            // Pendaftar semua jenjang (PAUD sampai SMA)
            Route::get('semua-pendaftar', [RegistrationController::class, 'all'])->name('ppdb.all');
            Route::get('semua-pendaftar/export', [RegistrationController::class, 'exportAll'])->name('ppdb.all.export');

            Route::get('sekolah', [SchoolController::class, 'index'])->name('schools.index');
            Route::get('sekolah/create', [SchoolController::class, 'create'])->name('schools.create');
            Route::post('sekolah', [SchoolController::class, 'store'])->name('schools.store');
            Route::get('sekolah/{managed}/edit', [SchoolController::class, 'edit'])->name('schools.edit');
            Route::put('sekolah/{managed}', [SchoolController::class, 'update'])->name('schools.update');
        });
    });

// Slider foto. Dibatasi role admin supaya akun orang tua tidak bisa masuk.
Route::middleware(['auth', EnsureRole::class.':super_admin,admin,operator'])
    ->prefix('admin/{school}/slider')->name('admin.slider.')->group(function () {
        Route::get('/', [SliderPhotoController::class, 'index'])->name('index');
        Route::post('/', [SliderPhotoController::class, 'store'])->name('store');
        Route::match(['put', 'post'], '/{photo}', [SliderPhotoController::class, 'update'])->name('update');
        Route::delete('/{photo}', [SliderPhotoController::class, 'destroy'])->name('destroy');
    });

/*
|--------------------------------------------------------------------------
| Situs induk yayasan (domain utama)
|--------------------------------------------------------------------------
| Harus didaftarkan SEBELUM rute sekolah, supaya /berita tidak dianggap
| sebagai sekolah bernama "berita".
*/
$portalRoutes = function () {
    Route::get('/', [PortalController::class, 'home'])->name('portal');
    Route::get('/profil/{page}', [PortalController::class, 'profile'])
        ->whereIn('page', ['struktur', 'visi-misi', 'sejarah', 'pegawai'])->name('portal.profile');
    Route::get('/spmb/pendaftaran', [PortalController::class, 'spmb'])->name('portal.spmb');
    Route::get('/spmb/pengumuman', [PortalController::class, 'announcements'])->name('portal.announcements');
    Route::get('/berita', [PortalController::class, 'news'])->name('portal.news');
    Route::get('/berita/{slug}', [PortalController::class, 'newsShow'])->name('portal.news.show');
};

// Mode subdomain: situs yayasan hanya di domain utama, supaya tidak bentrok dengan sd.domain/berita.
if (config('school.routing') === 'subdomain') {
    Route::domain(config('school.base_domain'))
        ->middleware(CheckPageMaintenance::class)
        ->group($portalRoutes);
} else {
    Route::middleware(CheckPageMaintenance::class)->group($portalRoutes);
}

/*
|--------------------------------------------------------------------------
| Situs publik tiap jenjang
|--------------------------------------------------------------------------
| SCHOOL_ROUTING=path      -> /sd, /smp, ...        (lokal)
| SCHOOL_ROUTING=subdomain -> sd.domain, smp.domain (produksi)
| Nama rute sama di kedua mode, jadi tampilan tidak perlu diubah.
*/
$schoolRoutes = function () {
    Route::get('/', [SiteController::class, 'home'])->name('home');

    // Menu Profil (dropdown): sejarah, visi-misi (termasuk tujuan), struktur, pegawai, tata-tertib
    Route::get('/profil', [SiteController::class, 'profileIndex'])->name('profile.index');
    Route::get('/profil/{page}', [SiteController::class, 'profile'])
        ->whereIn('page', ['sejarah', 'visi-misi', 'struktur', 'pegawai', 'tata-tertib'])->name('profile');

    // Menu Program Akademik (dropdown): unggulan, kurikulum, ekstrakurikuler, hafalan-surah
    Route::get('/program-akademik', [SiteController::class, 'programsIndex'])->name('programs.index');
    Route::get('/program-akademik/{page}', [SiteController::class, 'programs'])
        ->whereIn('page', ['unggulan', 'kurikulum', 'ekstrakurikuler', 'hafalan-surah'])->name('programs');

    Route::get('/berita', [SiteController::class, 'news'])->name('news');
    Route::get('/berita/{slug}', [SiteController::class, 'newsShow'])->name('news.show');
    Route::get('/galeri', [SiteController::class, 'gallery'])->name('gallery');

    // Kontak: kirim pesan wajib login (dicek di SiteController, karena login per jenjang lewat ppdb.login)
    Route::get('/kontak', [SiteController::class, 'contact'])->name('contact');
    Route::post('/kontak', [SiteController::class, 'contactStore'])->middleware('throttle:5,10')->name('contact.store');

    // --- PPDB: halaman publik (poster + informasi + cek status) ---
    Route::get('/ppdb', [PpdbController::class, 'index'])->name('ppdb');
    Route::get('/ppdb/cek-status', [PpdbController::class, 'status'])->name('ppdb.status');
    Route::post('/ppdb/cek-status', [PpdbController::class, 'check'])->middleware('throttle:10,1')->name('ppdb.check');
    Route::get('/ppdb/bukti/{registration:reg_number}', [PpdbController::class, 'printProof'])->middleware('throttle:30,1')->name('ppdb.print');
    Route::get('/ppdb/kartu-ujian/{registration:reg_number}', [PpdbController::class, 'printExamCard'])->middleware('throttle:30,1')->name('ppdb.card');
    Route::get('/ppdb/foto/{registration:reg_number}', [PpdbController::class, 'printPhoto'])->middleware('throttle:60,1')->name('ppdb.photo');

    // --- PPDB: akun pendaftar (orang tua / wali) ---
    Route::get('/ppdb/masuk', [PpdbAuthController::class, 'showLogin'])->name('ppdb.login');
    Route::post('/ppdb/masuk', [PpdbAuthController::class, 'login'])->middleware('throttle:6,1')->name('ppdb.login.submit');
    Route::get('/ppdb/daftar-akun', [PpdbAuthController::class, 'showRegister'])->name('ppdb.register');
    Route::post('/ppdb/daftar-akun', [PpdbAuthController::class, 'register'])->middleware('throttle:5,10')->name('ppdb.register.submit');

    // Lupa kata sandi akun pendaftar (orang tua / wali)
    Route::get('/ppdb/lupa-password', [PpdbAuthController::class, 'showForgotPassword'])->name('ppdb.password.request');
    Route::post('/ppdb/lupa-password', [PpdbAuthController::class, 'sendResetOtp'])->middleware('throttle:5,10')->name('ppdb.password.email');
    Route::get('/ppdb/reset-password', [PpdbAuthController::class, 'showResetPassword'])->name('ppdb.password.reset');
    Route::post('/ppdb/reset-password', [PpdbAuthController::class, 'resetPassword'])->middleware('throttle:10,10')->name('ppdb.password.update');

    // Verifikasi email dengan kode OTP (akun dibuat setelah kode benar)
    Route::get('/ppdb/verifikasi', [PpdbAuthController::class, 'showVerify'])->name('ppdb.verify');
    Route::post('/ppdb/verifikasi', [PpdbAuthController::class, 'verify'])->middleware('throttle:10,10')->name('ppdb.verify.submit');
    Route::post('/ppdb/verifikasi/kirim-ulang', [PpdbAuthController::class, 'resend'])->middleware('throttle:5,10')->name('ppdb.verify.resend');

    Route::post('/ppdb/keluar', [PpdbAuthController::class, 'logout'])->middleware('auth')->name('ppdb.logout');

    // --- PPDB: wajib login sebagai orang tua / wali ---
    Route::middleware(['auth', EnsureRole::class.':parent'])->group(function () {
        Route::get('/ppdb/formulir', [PpdbController::class, 'form'])->name('ppdb.form');
        Route::post('/ppdb/formulir', [PpdbController::class, 'store'])->middleware('throttle:5,10')->name('ppdb.store');
        Route::post('/ppdb/formulir/draft', [PpdbController::class, 'saveDraft'])->middleware('throttle:60,1')->name('ppdb.draft.save');
        Route::post('/ppdb/formulir/draft-file', [PpdbController::class, 'uploadDraftFile'])->middleware('throttle:30,1')->name('ppdb.draft.file');
        Route::post('/ppdb/formulir/draft-file/hapus', [PpdbController::class, 'deleteDraftFile'])->middleware('throttle:30,1')->name('ppdb.draft.file.delete');
        Route::post('/ppdb/formulir/draft/reset', [PpdbController::class, 'resetDraft'])->middleware('throttle:20,1')->name('ppdb.draft.reset');
        Route::get('/ppdb/berhasil', [PpdbController::class, 'success'])->name('ppdb.success');
    });
};

if (config('school.routing') === 'subdomain') {
    Route::domain('{school}.'.config('school.base_domain'))
        ->where(['school' => '[a-z0-9-]+'])
        ->middleware(CheckPageMaintenance::class)
        ->group($schoolRoutes);
} else {
    Route::prefix('{school}')
        ->where(['school' => '[a-z0-9-]+'])
        ->group(function () use ($schoolRoutes) {
            Route::middleware(CheckPageMaintenance::class)->group($schoolRoutes);

            // Pintasan mode path: /{school}/admin & /{school}/admin/login -> panel/login admin utama
            Route::get('/admin', fn () => auth()->check() && ! auth()->user()->isParent()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('login'));
            Route::get('/admin/login', fn () => redirect()->route('login'));
        });
}
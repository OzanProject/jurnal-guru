<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

use App\Http\Controllers\SuperAdmin\DashboardController as AdminDashboard;
use App\Http\Controllers\SuperAdmin\UserController as AdminUser;
use App\Http\Controllers\SuperAdmin\ScheduleController as AdminSchedule;
use App\Http\Controllers\SuperAdmin\SubjectController as AdminSubject;
use App\Http\Controllers\SuperAdmin\ClassroomController as AdminClassroom;
use App\Http\Controllers\SuperAdmin\LevelController as AdminLevel;
use App\Http\Controllers\SuperAdmin\AcademicYearController as AdminAcademic;
use App\Http\Controllers\SuperAdmin\AdminManageController;
use App\Http\Controllers\SuperAdmin\SettingController;

use App\Http\Controllers\Kepsek\ReportController as KepsekReport;
// IMPORT CONTROLLER GURU
use App\Http\Controllers\Guru\DashboardController as GuruDashboard;
use App\Http\Controllers\Guru\JournalController as GuruJournal;
use App\Http\Controllers\Guru\ScheduleController as GuruSchedule;

// IMPORT CONTROLLER KEPSEK (Ini yang tadi menyebabkan error jika terlewat)
use App\Http\Controllers\Kepsek\DashboardController as KepsekDashboard;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Jika user membuka domain utama, arahkan langsung ke halaman login
Route::get('/', function () {
    return redirect()->route('login');
});

// --- RUTE AUTENTIKASI ---
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rute Registrasi Publik
Route::get('/register', [App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [App\Http\Controllers\Auth\RegisterController::class, 'register']);

// Rute Lupa Password (OTP)
Route::get('/forgot-password', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/forgot-password', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendResetOtp'])->name('password.email');
Route::get('/reset-password', [App\Http\Controllers\Auth\ResetPasswordController::class, 'showResetForm'])->name('password.reset.form');
Route::post('/reset-password', [App\Http\Controllers\Auth\ResetPasswordController::class, 'reset'])->name('password.update');


// --- RUTE GURU (Hanya boleh diakses oleh role: guru) ---
Route::prefix('guru')->name('guru.')->middleware(['auth', 'role:guru'])->group(function () {

    // Rute Dashboard & Riwayat
    Route::get('/dashboard', [GuruDashboard::class, 'index'])->name('dashboard');
    Route::get('/journal', [GuruJournal::class, 'index'])->name('journal.index');

    // Rute Jurnal Baru & Edit
    Route::get('/journal/{schedule_id}/create', [GuruJournal::class, 'create'])->name('journal.create');
    Route::post('/journal/{schedule_id}/store', [GuruJournal::class, 'store'])->name('journal.store');
    Route::get('/journal/{id}/edit', [GuruJournal::class, 'edit'])->name('journal.edit');
    Route::put('/journal/{id}/update', [GuruJournal::class, 'update'])->name('journal.update');
    
    // Rute Pengajuan Edit
    Route::post('/journal/{id}/request-edit', [App\Http\Controllers\Guru\EditRequestController::class, 'store'])->name('journal.request-edit');

    // Rute Rekap Absensi Guru
    Route::get('/attendance/recap', [App\Http\Controllers\Guru\AttendanceRecapController::class, 'index'])->name('attendance.recap');
    Route::get('/attendance/export', [App\Http\Controllers\Guru\AttendanceRecapController::class, 'export'])->name('attendance.export');

    // Rute Ekspor PDF Jurnal
    Route::get('/journal/export/pdf', [GuruJournal::class, 'exportPdf'])->name('journal.export-pdf');

    // Route untuk mengambil data jurnal terakhir berdasarkan mapel (AJAX)
    Route::get('/journal/last-data/{subject_id}', [GuruJournal::class, 'getLastJournalBySubject'])->name('journal.last-data');

    // Rute Profil
    Route::get('/profile', [App\Http\Controllers\Guru\ProfileController::class, 'index'])->name('profile.index');
    Route::post('/profile', [App\Http\Controllers\Guru\ProfileController::class, 'update'])->name('profile.update');

    // Rute Jadwal Mandiri Guru
    Route::resource('schedules', GuruSchedule::class);

});


use App\Http\Controllers\Kepsek\VerificationController as KepsekVerification;
use App\Http\Controllers\Kepsek\StudentController as KepsekStudent;
use App\Http\Controllers\Kepsek\AttendanceRecapController as KepsekAttendance;
use App\Http\Controllers\Kepsek\EditRequestController as KepsekEditRequest;

// --- RUTE KEPALA SEKOLAH ---
Route::prefix('kepsek')->name('kepsek.')->middleware(['auth', 'role:kepsek'])->group(function () {
    Route::get('/dashboard', [KepsekDashboard::class, 'index'])->name('dashboard');

    // Rute Verifikasi Jurnal
    Route::get('/verification', [KepsekVerification::class, 'index'])->name('verification.index');
    Route::post('/verification/{id}/approve', [KepsekVerification::class, 'approve'])->name('verification.approve');
    Route::post('/verification/{id}/reject', [KepsekVerification::class, 'reject'])->name('verification.reject');

    // Rute Manajemen Permintaan Edit
    Route::get('/edit-requests', [KepsekEditRequest::class, 'index'])->name('edit-requests.index');
    Route::post('/edit-requests/{id}/approve', [KepsekEditRequest::class, 'approve'])->name('edit-requests.approve');
    Route::post('/edit-requests/{id}/reject', [KepsekEditRequest::class, 'reject'])->name('edit-requests.reject');

    // Rute Rekap Absensi (Monitoring)
    Route::get('/attendance/recap', [KepsekAttendance::class, 'index'])->name('attendance.recap');
    Route::get('/attendance/export', [KepsekAttendance::class, 'export'])->name('attendance.export');

    // Rute Data Guru (Monitoring)
    Route::get('/users', [App\Http\Controllers\Kepsek\UserController::class, 'index'])->name('users.index');

    // Rute Profil
    Route::get('/profile', [App\Http\Controllers\Kepsek\ProfileController::class, 'index'])->name('profile.index');
    Route::post('/profile', [App\Http\Controllers\Kepsek\ProfileController::class, 'update'])->name('profile.update');

    // Rute Analitik Kinerja Guru
    Route::get('/performance', [App\Http\Controllers\Kepsek\PerformanceController::class, 'index'])->name('performance.index');

    // Rute Laporan (Export)
    Route::get('/export/excel', [KepsekReport::class, 'exportExcel'])->name('export.excel');
    Route::get('/export/pdf', [KepsekReport::class, 'exportPdf'])->name('export.pdf');
});

// --- RUTE SUPER-ADMIN (Hanya boleh diakses oleh role: superadmin) ---
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:superadmin'])->group(function () {

    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

    // Rute CRUD Data Guru
    Route::get('/users', [AdminUser::class, 'index'])->name('users.index'); // Menampilkan Tabel
    Route::get('/users/create', [AdminUser::class, 'create'])->name('users.create'); // Menampilkan Form
    Route::post('/users/store', [AdminUser::class, 'store'])->name('users.store'); // Proses Simpan

    Route::get('/users/{id}/edit', [AdminUser::class, 'edit'])->name('users.edit'); // Update Form
    Route::put('/users/{id}/update', [AdminUser::class, 'update'])->name('users.update'); // Update Process
    Route::delete('/users/bulk', [AdminUser::class, 'bulkDestroy'])->name('users.bulkDestroy'); // Bulk Delete
    Route::delete('/users/{id}/destroy', [AdminUser::class, 'destroy'])->name('users.destroy'); // Delete Process
    Route::post('/users/{id}/toggle-status', [AdminUser::class, 'toggleStatus'])->name('users.toggle'); // Aktivasi Akun

    // Rute CRUD Jadwal Mengajar
    Route::get('/schedules', [AdminSchedule::class, 'index'])->name('schedules.index');
    Route::get('/schedules/create', [AdminSchedule::class, 'create'])->name('schedules.create');
    Route::post('/schedules/store', [AdminSchedule::class, 'store'])->name('schedules.store');

    Route::get('/schedules/{id}/edit', [AdminSchedule::class, 'edit'])->name('schedules.edit');
    Route::put('/schedules/{id}/update', [AdminSchedule::class, 'update'])->name('schedules.update');
    Route::delete('/schedules/{id}/destroy', [AdminSchedule::class, 'destroy'])->name('schedules.destroy');

    // Rute CRUD Mata Pelajaran
    Route::get('/subjects', [AdminSubject::class, 'index'])->name('subjects.index');
    Route::get('/subjects/create', [AdminSubject::class, 'create'])->name('subjects.create');
    Route::post('/subjects/store', [AdminSubject::class, 'store'])->name('subjects.store');
    Route::get('/subjects/{id}/edit', [AdminSubject::class, 'edit'])->name('subjects.edit');
    Route::put('/subjects/{id}/update', [AdminSubject::class, 'update'])->name('subjects.update');
    Route::delete('/subjects/bulk', [AdminSubject::class, 'bulkDestroy'])->name('subjects.bulkDestroy');
    Route::delete('/subjects/{id}/destroy', [AdminSubject::class, 'destroy'])->name('subjects.destroy');

    // Rute CRUD Ruang Kelas
    Route::get('/classrooms', [AdminClassroom::class, 'index'])->name('classrooms.index');
    Route::get('/classrooms/create', [AdminClassroom::class, 'create'])->name('classrooms.create');
    Route::post('/classrooms/store', [AdminClassroom::class, 'store'])->name('classrooms.store');
    Route::get('/classrooms/{id}/edit', [AdminClassroom::class, 'edit'])->name('classrooms.edit');
    Route::put('/classrooms/{id}/update', [AdminClassroom::class, 'update'])->name('classrooms.update');
    Route::delete('/classrooms/bulk', [AdminClassroom::class, 'bulkDestroy'])->name('classrooms.bulkDestroy');
    Route::delete('/classrooms/{id}/destroy', [AdminClassroom::class, 'destroy'])->name('classrooms.destroy');

    // Rute CRUD Tingkatan (Levels)
    Route::delete('/levels/bulk', [AdminLevel::class, 'bulkDestroy'])->name('levels.bulkDestroy');
    Route::resource('levels', AdminLevel::class);

    // Rute CRUD Tahun Ajaran
    Route::delete('academic-years/bulk', [AdminAcademic::class, 'bulkDestroy'])->name('academic-years.bulkDestroy');
    Route::patch('academic-years/{academic_year}/activate', [AdminAcademic::class, 'activate'])->name('academic-years.activate');
    Route::resource('academic-years', AdminAcademic::class)->except(['show', 'create', 'edit', 'update']);

    // Reports
    Route::get('reports', [\App\Http\Controllers\SuperAdmin\ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/export/pdf', [\App\Http\Controllers\SuperAdmin\ReportController::class, 'exportPdf'])->name('reports.pdf');
    Route::get('reports/export/excel', [\App\Http\Controllers\SuperAdmin\ReportController::class, 'exportExcel'])->name('reports.excel');

    Route::resource('admins', AdminManageController::class);
    Route::resource('kepsek-manage', App\Http\Controllers\SuperAdmin\KepsekManageController::class);

    // Rute Notifikasi Admin
    Route::get('/notifications', [App\Http\Controllers\SuperAdmin\NotificationController::class, 'index'])->name('notifications.index');
    Route::put('/notifications/{id}/read', [App\Http\Controllers\SuperAdmin\NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::put('/notifications/read-all', [App\Http\Controllers\SuperAdmin\NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');

    // Pengumuman & Log
    Route::resource('announcements', \App\Http\Controllers\SuperAdmin\AnnouncementController::class)->except(['show']);
    Route::get('activity-logs', [\App\Http\Controllers\SuperAdmin\ActivityLogController::class, 'index'])->name('activity-logs.index');

    // Rute Manajemen Murid (Dipindahkan dari Kepsek)
    Route::get('/students/template/{classroom_id?}', [App\Http\Controllers\SuperAdmin\StudentController::class, 'downloadTemplate'])->name('students.template');
    Route::get('/students', [App\Http\Controllers\SuperAdmin\StudentController::class, 'index'])->name('students.index');
    Route::post('/students', [App\Http\Controllers\SuperAdmin\StudentController::class, 'store'])->name('students.store');
    Route::put('/students/{id}', [App\Http\Controllers\SuperAdmin\StudentController::class, 'update'])->name('students.update');
    Route::delete('/students/bulk', [App\Http\Controllers\SuperAdmin\StudentController::class, 'bulkDestroy'])->name('students.bulkDestroy');
    Route::delete('/students/{id}', [App\Http\Controllers\SuperAdmin\StudentController::class, 'destroy'])->name('students.destroy');
    Route::post('/students/import', [App\Http\Controllers\SuperAdmin\StudentController::class, 'import'])->name('students.import');

    // Rute Profil Admin
    Route::get('/profile', [App\Http\Controllers\SuperAdmin\ProfileController::class, 'index'])->name('profile.index');
    Route::post('/profile', [App\Http\Controllers\SuperAdmin\ProfileController::class, 'update'])->name('profile.update');

    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
});
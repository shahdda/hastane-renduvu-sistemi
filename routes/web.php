<?php

use App\Http\Controllers\Admin\AppointmentManagementController;
use App\Http\Controllers\Admin\DoctorManagementController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DoctorRegistrationController;
use App\Http\Controllers\PatientRegistrationController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\UserRoleController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;

Route::get('/', function () {
    $user = auth()->user();

    if (! $user) {
        $departments = \App\Models\Doctor::select('uzmanlik')
            ->distinct()
            ->whereNotNull('uzmanlik')
            ->orderBy('uzmanlik')
            ->pluck('uzmanlik');
        
        return view('welcome', compact('departments'));
    }

    if ($user->hasRole('admin')) {
        return redirect()->route('admin.dashboard');
    }

    if ($user->hasRole('doktor')) {
        return redirect()->route('doktor.dashboard');
    }

    if ($user->hasRole('hasta')) {
        return redirect()->route('hasta.dashboard');
    }

    return redirect()->route('login');
})->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('/giris-yap', [LoginController::class, 'create'])->name('login');
    Route::post('/giris-yap', [LoginController::class, 'store'])->name('login.attempt');
    Route::get('/hasta/kayit', [PatientRegistrationController::class, 'create'])->name('patients.create');
    Route::post('/hasta/kayit', [PatientRegistrationController::class, 'store'])->name('patients.store');
    Route::get('/doktor/kayit', [DoctorRegistrationController::class, 'create'])->name('doctors.create');
    Route::post('/doktor/kayit', [DoctorRegistrationController::class, 'store'])->name('doctors.store');
    Route::get('/admin/kayit', [\App\Http\Controllers\AdminRegistrationController::class, 'create'])->name('admin.register.create');
    Route::post('/admin/kayit', [\App\Http\Controllers\AdminRegistrationController::class, 'store'])->name('admin.register.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function (): void {
    Route::middleware('role:admin')->group(function (): void {
        Route::get('/admin/dashboard', [DashboardController::class, 'admin'])->name('admin.dashboard');
        
        // User Management
        Route::get('/admin/kullanicilar', [DashboardController::class, 'users'])->name('admin.users.index');
        Route::post('/users/{user}/role', [UserRoleController::class, 'assign'])->name('users.assign-role');
        
        // Appointment Management
        Route::prefix('yonetici')->group(function (): void {
            Route::get('/randevular', [AppointmentManagementController::class, 'index'])->name('admin.appointments.index');
            Route::patch('/randevular/{appointment}', [AppointmentManagementController::class, 'updateStatus'])->name('admin.appointments.update');
        });
        
        // Doctor Management
        Route::prefix('admin/doktorlar')->name('admin.doctors.')->group(function (): void {
            Route::get('/', [DoctorManagementController::class, 'index'])->name('index');
            Route::get('/ekle', [DoctorManagementController::class, 'create'])->name('create');
            Route::post('/', [DoctorManagementController::class, 'store'])->name('store');
            Route::get('/{doctor}/duzenle', [DoctorManagementController::class, 'edit'])->name('edit');
            Route::patch('/{doctor}', [DoctorManagementController::class, 'update'])->name('update');
            Route::delete('/{doctor}', [DoctorManagementController::class, 'destroy'])->name('destroy');
        });
    });

    Route::middleware('role:doktor')->group(function (): void {
        Route::get('/doktor/panel', [\App\Http\Controllers\Doctor\AppointmentController::class, 'index'])->name('doktor.dashboard');
        Route::patch('/doktor/randevular/{appointment}', [\App\Http\Controllers\Doctor\AppointmentController::class, 'updateStatus'])->name('doktor.appointments.update');
            Route::patch('/doktor/randevular/{appointment}/degistir', [\App\Http\Controllers\Doctor\AppointmentController::class, 'reschedule'])->name('doktor.appointments.reschedule');
            Route::get('/doktor/hasta/{patient}', [\App\Http\Controllers\Doctor\PatientRecordController::class, 'show'])->name('doktor.patient.record');
            Route::get('/doktor/profil', [\App\Http\Controllers\Doctor\ProfileController::class, 'edit'])->name('doktor.profile.edit');
            Route::patch('/doktor/profil', [\App\Http\Controllers\Doctor\ProfileController::class, 'update'])->name('doktor.profile.update');
            Route::patch('/doktor/profil/sifre', [\App\Http\Controllers\Doctor\ProfileController::class, 'updatePassword'])->name('doktor.profile.password');
        
       
        Route::get('/doktor/calisma-saatleri', [\App\Http\Controllers\Doctor\ScheduleController::class, 'index'])->name('doctor.schedule.index');
        Route::post('/doktor/calisma-saatleri', [\App\Http\Controllers\Doctor\ScheduleController::class, 'store'])->name('doctor.schedule.store');
        Route::delete('/doktor/calisma-saatleri/{schedule}', [\App\Http\Controllers\Doctor\ScheduleController::class, 'destroy'])->name('doctor.schedule.destroy');
        
       
        Route::prefix('doktor/musait-tarihler')->name('doctor.available-dates.')->group(function (): void {
            Route::get('/', [\App\Http\Controllers\Doctor\AvailableDateController::class, 'index'])->name('index');
            Route::post('/', [\App\Http\Controllers\Doctor\AvailableDateController::class, 'store'])->name('store');
            Route::patch('/{availableDate}', [\App\Http\Controllers\Doctor\AvailableDateController::class, 'update'])->name('update');
            Route::delete('/{availableDate}', [\App\Http\Controllers\Doctor\AvailableDateController::class, 'destroy'])->name('destroy');
            Route::post('/kopyala', [\App\Http\Controllers\Doctor\AvailableDateController::class, 'copyDates'])->name('copy');
        });
    });

    Route::middleware('role:hasta')->group(function (): void {
        Route::get('/hasta/panel', [DashboardController::class, 'patient'])->name('hasta.dashboard');
        Route::get('/hasta/randevu', [AppointmentController::class, 'create'])->name('appointments.create');
        Route::post('/hasta/randevu', [AppointmentController::class, 'store'])->name('appointments.store');
        Route::post('/hasta/randevu/{appointment}/iptal', [AppointmentController::class, 'cancel'])->name('appointments.cancel');
        
        // Patient Profile Management
        Route::get('/hasta/profil', [\App\Http\Controllers\Patient\ProfileController::class, 'edit'])->name('patient.profile.edit');
        Route::patch('/hasta/profil', [\App\Http\Controllers\Patient\ProfileController::class, 'update'])->name('patient.profile.update');
        Route::patch('/hasta/profil/sifre', [\App\Http\Controllers\Patient\ProfileController::class, 'updatePassword'])->name('patient.profile.password');
    });
});

Route::get('/api/departments', [SearchController::class, 'departments'])->name('api.departments');
Route::get('/api/doctors', [SearchController::class, 'doctorsByDepartment'])->name('api.doctors');
Route::get('/arama', [SearchController::class, 'search'])->name('search.available-slots');

Route::get('/test-mail', function () {
    $defaultRecipient = env('MAIL_TEST_RECIPIENT') ?: env('MAIL_FROM_ADDRESS');
    $testRecipient = request('email', $defaultRecipient);

    if (! $testRecipient) {
        return 'Lütfen MAIL_TEST_RECIPIENT veya MAIL_FROM_ADDRESS değerini .env dosyasında tanımlayın.';
    }

    try {
        Mail::raw('Brevo SMTP test email. Everything looks good!', function ($message) use ($testRecipient) {
            $message->to($testRecipient)
                ->subject('Brevo SMTP Test Successful');
        });
        
        return 'Brevo test email sent! Check your inbox.';
    } catch (\Throwable $e) {
        return 'Error sending email: '.$e->getMessage();
    }
});

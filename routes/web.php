<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\GoogleCalendarController;
use App\Http\Controllers\MicrosoftController;
use App\Http\Controllers\ReminderController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\UserController;
use App\Models\Reminder;
use Illuminate\Support\Facades\Route;
use PhpParser\Node\Expr\FuncCall;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

Route::get('/', function () {
    if (!Auth::guard('admin')->check()) {
        return redirect()->route('admin.login');
        
    }else{
        return redirect()->route('admin.dashboard');
    }
});

// Route::get('/about/{name}',function($name){
//    return view('/about',['name'=> $name]);
// });

// Route::get('/', function () {
//     return view('welcome');
// });

// // route::redirect('/{anything}','/home');


// Route::get('user',[UserController::class,'getUser']);




Route::get('/admin/login', [AdminController::class, 'login'])->name('admin.login');
Route::post('/admin/authenticate', [AdminController::class, 'authenticate'])->name('admin.authenticate');
Route::get('/admin/forgot-password', [AdminController::class, 'showForgotPassword'])->name('admin.password.request');
Route::post('/admin/forgot-password', [AdminController::class, 'sendResetLink'])->name('admin.password.email');
Route::get('/admin/reset-password/{token}', [AdminController::class, 'showResetPassword'])->name('admin.password.reset');
Route::post('/admin/reset-password', [AdminController::class, 'resetPassword'])->name('admin.password.update');
// Admin Registration
Route::get('/admin/register', [AdminController::class, 'showRegister'])->name('admin.register');
Route::post('/admin/register', [AdminController::class, 'register'])->name('admin.register.store');


Route::middleware('admin')->group(function (){
    
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');
 
    
    Route::get('/admin/appointments', [AppointmentController::class, 'index'])->name('admin.appointments.index');
    Route::get('/admin/appointment/create',[AppointmentController::class,'create'])->name('admin.appointments.create');
    Route::post('/admin/appointments', [AppointmentController::class, 'store'])->name('admin.appointments.store');
    Route::get('/admin/appointments/{id}/edit', [AppointmentController::class, 'edit'])->name('admin.appointments.edit');
    Route::put('/admin/appointments/{id}',[AppointmentController::class,'update'])->name('admin.appointments.update');
    Route::delete('/admin/appointments/{id}', [AppointmentController::class, 'delete'])->name('admin.appointments.delete');
    Route::get('/admin/appointments/{id}/view', [AppointmentController::class, 'view'])->name('admin.appointments.view');
    


    Route::get('/admin/reminders',[ReminderController::class, 'index'])->name('admin.reminders.index');
    Route::get('/admin/reminders/{id}/create', [ReminderController::class,'create'])->name('admin.reminders.create');
    Route::post('/admin/reminders', [ReminderController::class,'store'])->name('admin.reminders.store');


    Route::get('/google-calendar/connect',[GoogleCalendarController::class,'googleConnection'])->name('google.calendar.connect');
    Route::get('/google-calendar/callback',[GoogleCalendarController::class, 'callback'])->name('google.calendar.callback');
    // Route::get('/google-calendar/create-event/{appointmentId}',[GoogleCalendarController::class,'createEvent'])->name('google.calender.create');
    Route::post('/google-calendar/disconnect',[GoogleCalendarController::class, 'disconnect'])->name('google.calendar.disconnect');



    Route::get('/admin/settings', [SettingsController::class, 'index'])->name('admin.settings');
    Route::put('/admin/settings', [SettingsController::class, 'update'])->name('admin.settings.update');
    Route::put('/admin/settings', [SettingsController::class, 'update'])->name('admin.settings.update');
    Route::put('/admin/settings/password', [SettingsController::class, 'updatePassword'])->name('admin.settings.password');

    Route::delete('/admin/profile/delete',[SettingsController::class,'deleteProfile'])->name('admin.profile.delete');
    });
    
    Route::get('/auth/google', [AdminController::class, 'redirectToGoogle'])->name('google.login');
    Route::get('/auth/google/callback',[AdminController::class, 'handleGoogleCallback'])->name('google.callback');

    Route::get('/auth/github',[AdminController::class,'redirectToGithub'])->name('github.login');
    Route::get('/auth/github/callback',[AdminController::class,'handleGithubCallback'])->name('github.callback');

    Route::get('/auth/microsoft', [MicrosoftController::class, 'redirectToMicrosoft'])->name('microsoft.login');
    Route::get('/auth/microsoft/callback', [MicrosoftController::class, 'handleMicrosoftCallback'])->name('microsoft.callback');
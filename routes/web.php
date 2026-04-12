<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EventCategoryController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\EventRegistrationController;
use App\Http\Controllers\FacultyController;
use App\Http\Controllers\NotificationController;
use App\Mail\TestStudentMail;
use App\Models\EventRegistration;
use Illuminate\Support\Facades\Route;


// admin.auth
// To have access to below given routes the user must be logged In
//  If not Logged In then error 'Must Login First'

Route::middleware(['admin.auth'])->group(function(){

Route::get('/dashboard', function () {
    return view(view: 'admin.partials.dashboard');
})->name('dashboard');

// Event crud Routes
Route::resource('event',EventController::class);
// Event Category Crud  Routes
Route::resource('event-category', EventCategoryController::class);
// by using resource method all crud routes are created automatically
// FOllowing are the routes created
// GET	/event-category	index()	Show all event categories
// GET	/event-category/create	create()	Show create form
// POST	/event-category	store()	Save new category
// GET	/event-category/{event_category}	show()	Show single category
// GET	/event-category/{event_category}/edit	edit()	Show edit form
// PUT/PATCH	/event-category/{event_category}	update()	Update category
// DELETE	/event-category/{event_category}	destroy()	Delete category


// Notifications
Route::get('/notifications',[NotificationController::class,'index'])->name('notifications');
Route::get('/registrations/update-status/{id}/{status}',[NotificationController::class, 'updateStudentStatus'])->name('registration.status');
Route::get('/events/update-status/{id}/{status}',[NotificationController::class, 'updateEventStatus'])->name('event.status');

// departments
Route::get('/departments/index',[DepartmentController::class,'index'])->name('department.index');
Route::get('/departments/create',[DepartmentController::class,'create'])->name('department.create');
Route::post('/departments/store',[DepartmentController::class,'store'])->name('department.store');
Route::get('/departments/edit/{id?}',[DepartmentController::class,'edit'])->name('department.edit');
Route::post('/departments/update/{id?}',[DepartmentController::class,'update'])->name('department.update');
Route::delete('/departments/delete/{id?}',[DepartmentController::class,'destroy'])->name('department.destroy');

// student Registrations
Route::get('/student-registrations',[EventRegistrationController::class,'RegisteredStudents'])->name('student-registrations.index');

// Faculty Routes
Route::get('/faculty',[FacultyController::class,'index'])->name('faculty.index');

// Reusable template components
Route::prefix('admin')->group(function () {
    Route::get('cards', [AdminController::class, 'cards'])->name('admin.cards');
    Route::get('forgot-password', [AdminController::class, 'ForgotPass'])->name('admin.forgot-password');
    Route::get('text-divider', [AdminController::class, 'textDivider'])->name('admin.text-divider');
    Route::get('form-layout-horizontal', [AdminController::class, 'formLayoutHorizontal'])->name('admin.form-layout-horizontal');
    Route::get('form-layout-vertical', [AdminController::class, 'formLayoutVertical'])->name('admin.form-layout-vertical');
    Route::get('form-basic-input', [AdminController::class, 'formBasicInput'])->name('admin.form-basic-input');
    Route::get('form-input-group', [AdminController::class, 'formInputGrp'])->name('admin.form-input-group');
    Route::get('icons', [AdminController::class, 'Icons'])->name('admin.icons');
    Route::get('account', [AdminController::class, 'Account'])->name('admin.account');
    Route::get('connections', [AdminController::class, 'Connections'])->name('admin.connections');
    Route::get('notifications', [AdminController::class, 'Notifications'])->name('admin.notifications');
    Route::get('tables', [AdminController::class, 'Tables'])->name('admin.tables');
});


});
Route::get('/scan/{id}',[AttendanceController::class,'scan'])->name('scan.qr');

// Guest-only Routes (Login / Register) admin.guest
// Guest Can access this routes easily

// Admin Auth Routes
Route::middleware(['admin.guest'])->group(function(){

Route::get('/', [AdminAuthController::class, 'showRegister'])->name('admin.Register');
Route::post('/admin/store',[AdminAuthController::class,'storeRegister'])->name('admin.Store');
Route::get('/adminLogin',[AdminAuthController::class,'showLogin'])->name('admin.Login');
Route::post('/admin/authenticate',[AdminAuthController::class,'authenticateUser'])->name('admin.AuthenticateUser');

});


// Admin logout
Route::get('/admin/logout',[AdminAuthController::class,'logout'])->name('admin.Logout');


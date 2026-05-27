<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\SuperAdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/forgot-password', [AuthController::class, 'forgot'])->name('password.forgot');
Route::post('/reset-password', [AuthController::class, 'reset'])->name('password.reset');
Route::get('/change-password', [AuthController::class, 'changeForm'])->middleware('role:Student,Teacher,Staff,SuperAdmin')->name('password.change');
Route::post('/change-password', [AuthController::class, 'change'])->middleware('role:Student,Teacher,Staff,SuperAdmin')->name('password.update');

Route::middleware('role:Student,Teacher,Staff')->group(function () {
    Route::get('/portal', [PortalController::class, 'dashboard'])->name('portal.dashboard');
    Route::post('/portal/add', [PortalController::class, 'addToOrder'])->name('portal.add');
    Route::get('/portal/my-order', [PortalController::class, 'myOrder'])->name('portal.my-order');
    Route::post('/portal/order-item/{id}/update', [PortalController::class, 'updateOrderItem'])->name('portal.item.update');
    Route::post('/portal/order-item/{id}/remove', [PortalController::class, 'removeOrderItem'])->name('portal.item.remove');
    Route::post('/portal/order/{id}/confirm', [PortalController::class, 'confirm'])->name('portal.confirm');
    Route::get('/portal/orders/{status}', [PortalController::class, 'orders'])->whereIn('status', ['pending', 'preparing', 'ready', 'completed', 'cancelled'])->name('portal.orders');
    Route::get('/portal/order/{id}/details', [PortalController::class, 'details'])->name('portal.details');
});

Route::middleware('role:Staff')->group(function () {
    Route::get('/employee', [EmployeeController::class, 'dashboard'])->name('employee.dashboard');
    Route::get('/employee/orders/{status}', [EmployeeController::class, 'orders'])->whereIn('status', ['pending', 'preparing', 'ready', 'completed', 'cancelled'])->name('employee.orders');
    Route::post('/employee/orders/{id}/paid', [EmployeeController::class, 'markPaid'])->name('employee.paid');
    Route::post('/employee/orders/{id}/preparing', [EmployeeController::class, 'markPreparing'])->name('employee.preparing');
    Route::post('/employee/orders/{id}/ready', [EmployeeController::class, 'markReady'])->name('employee.ready');
    Route::post('/employee/orders/{id}/completed', [EmployeeController::class, 'markCompleted'])->name('employee.completed');
    Route::post('/employee/orders/{id}/cancel', [EmployeeController::class, 'cancel'])->name('employee.cancel');
    Route::get('/employee/order/{id}/details', [EmployeeController::class, 'details'])->name('employee.details');
    Route::get('/employee/transactions/{id}/receipt', [EmployeeController::class, 'receipt'])->name('employee.receipt');
    Route::get('/employee/pos', [EmployeeController::class, 'pos'])->name('employee.pos');
    Route::post('/employee/pos', [EmployeeController::class, 'checkout'])->name('employee.checkout');
    Route::get('/employee/daily-sales', [EmployeeController::class, 'dailySales'])->name('employee.sales');

    Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/menu', [AdminController::class, 'menu'])->name('admin.menu');
    Route::get('/admin/menu/create', [AdminController::class, 'createMenu'])->name('admin.menu.create');
    Route::post('/admin/menu', [AdminController::class, 'storeMenu'])->name('admin.menu.store');
    Route::post('/admin/menu/assign', [AdminController::class, 'assignToCanteen'])->name('admin.menu.assign');
    Route::get('/admin/menu/{id}/edit', [AdminController::class, 'editMenu'])->name('admin.menu.edit');
    Route::post('/admin/menu/{id}', [AdminController::class, 'updateMenu'])->name('admin.menu.update');
    Route::post('/admin/menu/{id}/delete', [AdminController::class, 'deleteMenu'])->name('admin.menu.delete');
    Route::get('/admin/schedule', [AdminController::class, 'schedule'])->name('admin.schedule');
    Route::post('/admin/schedule', [AdminController::class, 'storeSchedule'])->name('admin.schedule.store');
    Route::post('/admin/schedule/{id}/delete', [AdminController::class, 'deleteSchedule'])->name('admin.schedule.delete');
});

Route::middleware('role:SuperAdmin')->group(function () {
    Route::get('/superadmin', [SuperAdminController::class, 'dashboard'])->name('superadmin.dashboard');
    Route::get('/superadmin/users', [SuperAdminController::class, 'users'])->name('superadmin.users');
    Route::post('/superadmin/users/{id}/toggle', [SuperAdminController::class, 'toggleUser'])->name('superadmin.users.toggle');
    Route::post('/superadmin/users/{id}/archive', [SuperAdminController::class, 'archiveUser'])->name('superadmin.users.archive');
    Route::post('/superadmin/students/import', [SuperAdminController::class, 'importStudents'])->name('superadmin.students.import');

    Route::get('/superadmin/canteens', [SuperAdminController::class, 'canteens'])->name('superadmin.canteens');
    Route::get('/superadmin/canteens/create', [SuperAdminController::class, 'createCanteen'])->name('superadmin.canteens.create');
    Route::post('/superadmin/canteens', [SuperAdminController::class, 'storeCanteen'])->name('superadmin.canteens.store');
    Route::get('/superadmin/canteens/{id}/edit', [SuperAdminController::class, 'editCanteen'])->name('superadmin.canteens.edit');
    Route::post('/superadmin/canteens/{id}', [SuperAdminController::class, 'updateCanteen'])->name('superadmin.canteens.update');
    Route::post('/superadmin/canteens/{id}/toggle', [SuperAdminController::class, 'toggleCanteen'])->name('superadmin.canteens.toggle');

    Route::get('/superadmin/settings', [SuperAdminController::class, 'settings'])->name('superadmin.settings');
    Route::post('/superadmin/settings', [SuperAdminController::class, 'saveSettings'])->name('superadmin.settings.save');

    Route::get('/superadmin/{type}', [SuperAdminController::class, 'people'])->whereIn('type', ['students', 'teachers', 'employees'])->name('superadmin.people');
    Route::get('/superadmin/{type}/create', [SuperAdminController::class, 'createPerson'])->whereIn('type', ['students', 'teachers', 'employees'])->name('superadmin.people.create');
    Route::post('/superadmin/{type}', [SuperAdminController::class, 'storePerson'])->whereIn('type', ['students', 'teachers', 'employees'])->name('superadmin.people.store');
    Route::get('/superadmin/{type}/{id}/edit', [SuperAdminController::class, 'editPerson'])->whereIn('type', ['students', 'teachers', 'employees'])->name('superadmin.people.edit');
    Route::post('/superadmin/{type}/{id}', [SuperAdminController::class, 'updatePerson'])->whereIn('type', ['students', 'teachers', 'employees'])->name('superadmin.people.update');
    Route::post('/superadmin/{type}/{id}/archive', [SuperAdminController::class, 'archivePerson'])->whereIn('type', ['students', 'teachers', 'employees'])->name('superadmin.people.archive');
    Route::post('/superadmin/{type}/{id}/login', [SuperAdminController::class, 'createLogin'])->whereIn('type', ['students', 'teachers', 'employees'])->name('superadmin.people.login');
    Route::post('/superadmin/{type}/{id}/reset', [SuperAdminController::class, 'resetPassword'])->whereIn('type', ['students', 'teachers', 'employees'])->name('superadmin.people.reset');
});

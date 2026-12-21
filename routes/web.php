<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\EmployeeAuthController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\MenuItemController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\SectionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Public list pages
Route::get('/menuitems', [MenuItemController::class, 'index'])->name('menuitems.index');
Route::get('/sections', [SectionController::class, 'index'])->name('sections.index');

Route::middleware('guest:employee')->group(function () {
    Route::get('/employee/login', [EmployeeAuthController::class, 'showLogin'])->name('employee.login');
    Route::post('/employee/login', [EmployeeAuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('employee.login.attempt');
});

Route::post('/employee/logout', [EmployeeAuthController::class, 'logout'])
    ->middleware('auth:employee')
    ->name('employee.logout');

Route::middleware('auth:employee')->group(function () {
    // Menu item mutations
    Route::get('/menuitems/create', [MenuItemController::class, 'create']);
    Route::post('/menuitems', [MenuItemController::class, 'store']);
    Route::get('/menuitems/edit/{menuItem}', [MenuItemController::class, 'edit']);
    Route::put('/menuitems/{menuItem}', [MenuItemController::class, 'update']);
    Route::delete('/menuitems/{menuItem}', [MenuItemController::class, 'destroy']);

    // Section mutations
    Route::get('/sections/create', [SectionController::class, 'create'])->name('sections.create');
    Route::post('/sections', [SectionController::class, 'store'])->name('sections.store');
    Route::get('/sections/edit/{section}', [SectionController::class, 'edit'])->name('sections.edit');
    Route::put('/sections/{section}', [SectionController::class, 'update'])->name('section.update');
    Route::delete('/sections/{section}', [SectionController::class, 'destroy'])->name('sections.delete');

    // Employee CRUD
    Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');
    Route::get('/employees/create', [EmployeeController::class, 'create'])->name('employees.create');
    Route::post('/employees', [EmployeeController::class, 'store']);
    Route::get('/employees/{employee}/edit', [EmployeeController::class, 'edit'])->name('employees.edit');
    Route::put('/employees/{employee}', [EmployeeController::class, 'update'])->name('employees.update');
    Route::delete('/employees/{employee}', [EmployeeController::class, 'destroy'])->name('employees.destroy');
    Route::get('/employees/{employee}', [EmployeeController::class, 'show'])->name('employees.show');

    // Employee orders management
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
});

// Public show pages AFTER the auth:employee group so /create isn't caught as an id
Route::get('/menuitems/{menuItem}', [MenuItemController::class, 'show'])->name('menuitems.show');
Route::get('/sections/{section}', [SectionController::class, 'show'])->name('sections.show');

Route::middleware('guest:customer')->group(function () {
    Route::get('/customers/register', [CustomerController::class, 'showRegister'])->name('customers.register');
    Route::post('/customers/register', [CustomerController::class, 'register'])->name('customers.register.store');
    Route::get('/customers/login', [CustomerController::class, 'showLogin'])->name('customers.login');
    Route::post('/customers/login', [CustomerController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('customers.login.attempt');
});

Route::middleware('auth:customer')->group(function () {
    Route::get('/customers/me', [CustomerController::class, 'me'])->name('customers.me');
    Route::post('/customers/logout', [CustomerController::class, 'logout'])->name('customers.logout');

    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
    Route::patch('/cart/{menuItem}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{menuItem}', [CartController::class, 'destroy'])->name('cart.destroy');

    Route::get('/my-orders', [OrderController::class, 'mine'])->name('orders.mine');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
});

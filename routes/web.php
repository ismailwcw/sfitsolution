<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Member\MemberController;
use App\Http\Controllers\PageSettingController;
use App\Http\Controllers\serviceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Service\ServiceController as ServiceServiceController;
use Illuminate\Support\Facades\Route;

// frontend routing

Route::get('/', function () {
    return view('frontend.pages.home');
})->name('home');
Route::get('/about', function () {
    return view('frontend.pages.about');
})->name('about');
Route::get('/blog', function () {
    return view('frontend.pages.blog');
})->name('blog');
Route::get('/projects', function () {
    return view('frontend.pages.projects');
})->name('projects');
Route::get('/services', function () {
    return view('frontend.pages.services');
})->name('services');

Route::get('/services-digital', function () {
    return view('frontend.pages.service-digital');
})->name('service.digital');

Route::get('/contacts', function () {
    return view('frontend.pages.contacts');
})->name('contacts');

Route::get('/projects.puntopago', function () {
    return view('frontend.pages.project-puntopago');
})->name('projects.puntopago');
Route::get('/blog.how-make-ui-ux-website-development', function () {
    return view('frontend.pages.blog-how-make-ui-ux-website-development');
})->name('blog.how-make-ui-ux-website-development');




// backend routing

Route::get('/admin', [AdminController::class,'index'])->middleware(['auth', 'verified'])->name('dashboard');
Route::get('/admin/dashboard', [AdminController::class,'index'])->middleware(['auth', 'verified'])->name('dashboard');



// page setting section

Route::get('/admin/page-settings', [PageSettingController::class,'index'])
->middleware(['auth', 'verified'])->name('pageSetting.list');
Route::get('/admin/page-settings-create', [PageSettingController::class,'create'])
->middleware(['auth', 'verified'])->name('pageSetting.create');
Route::post('/admin/page-settings-store', [PageSettingController::class,'store'])
->middleware(['auth', 'verified'])->name('pageSetting.store');
Route::get('/admin/page-settings-edit/{id}', [PageSettingController::class,'edit'])
->middleware(['auth', 'verified'])->name('pageSetting.edit');
Route::post('/admin/page-settings-update/{id}', [PageSettingController::class,'update'])
->middleware(['auth', 'verified'])->name('pageSetting.update');
Route::get('/admin/page-settings-delete/{id}', [PageSettingController::class,'delete'])
->middleware(['auth', 'verified'])->name('pageSetting.delete');





route::get('/admin/page-data',[PageSettingController::class, 'index']);
route::get('/admin/create-page-data',[PageSettingController::class, 'create']);
route::get('/admin/store-page-data',[PageSettingController::class, 'store']);
route::get('/admin/delet-page-data',[PageSettingController::class, 'delet']);



// member section
Route::get('/admin/members', [MemberController::class,'index'])
->middleware(['auth', 'verified'])->name('member.list');
Route::get('/admin/members-create', [MemberController::class,'create'])
->middleware(['auth', 'verified'])->name('member.create');
Route::post('/admin/members-store', [MemberController::class,'store'])
->middleware(['auth', 'verified'])->name('member.store');



// service section
Route::get('/admin/services', [ServiceServiceController::class,'index'])
->middleware(['auth', 'verified'])->name('service.list');
Route::get('/admin/services-create', [ServiceServiceController::class,'create'])
->middleware(['auth', 'verified'])->name('service.create');
Route::post('/admin/services-store', [ServiceServiceController::class,'store'])
->middleware(['auth', 'verified'])->name('service.store');



// Project section
Route::get('/admin/projects', [ServiceServiceController::class,'index'])
->middleware(['auth', 'verified'])->name('project.list');
Route::get('/admin/projects-create', [ServiceServiceController::class,'create'])
->middleware(['auth', 'verified'])->name('project.create');
Route::post('/admin/projects-store', [ServiceServiceController::class,'store'])
->middleware(['auth', 'verified'])->name('project.store');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';





// backend routing

// services

route::get('/service-list', [serviceController::class, 'index'])->name('service.list');
route::get('/create-student', [serviceController::class, 'create'])->name('service.create');
route::post('/student-store', [serviceController::class, 'store'])->name('service.store');
route::get('/student-edit/{id}', [serviceController::class, 'edit'])->name('service.edit');
route::post('/student-update/{id}', [serviceController::class, 'update'])->name('service.update');
route::get('/student-delete/{id}', [serviceController::class, 'delete'])->name('service.delete');




// project routing

// route::get('/project-list', [projec]);
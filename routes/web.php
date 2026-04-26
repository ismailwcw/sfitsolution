<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\fontend\fronendContantController;
use App\Http\Controllers\Frontend\BlogController;
use App\Http\Controllers\Member\MemberController;
use App\Http\Controllers\PageSettingController;
use App\Models\PageSetting;
use App\Http\Controllers\serviceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Service\ProjectController;
use App\Http\Controllers\Service\ServiceController as ServiceServiceController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\backend\blogs\blogController as BackendBlogController;

// frontend routing


route::get('/', [fronendContantController::class, 'home'])->name('home');
route::get('/about', [fronendContantController::class, 'about'])->name('about');
route::get('/blog', [BlogController::class, 'index'])->name('blog');
route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
route::get('/projects', [fronendContantController::class, 'projects'])->name('projects');
route::get('/projects/{slug}', [fronendContantController::class, 'projectDetail'])->name('projects.show');
route::get('/services', [fronendContantController::class, 'services'])->name('services');
route::get('/services/{slug}', [fronendContantController::class, 'serviceDetail'])->name('services.show');
route::get('/contacts', [fronendContantController::class, 'contacts'])->name('contacts');
route::get('/profile', [fronendContantController::class, 'profile'])->middleware(['auth'])->name('profile');
route::get('/members', [fronendContantController::class, 'members'])->name('members');
route::get('/member/{memberid}', [fronendContantController::class, 'memberDetail'])->name('member.detail');
route::post('/member/cv-request', [fronendContantController::class, 'cvRequest'])->name('member.cv-request');




Route::get('/services-digital', function () {
    return view('frontend.pages.service.digital');
})->name('service.digital');

Route::get('/projects.puntopago', function () {
    return redirect()->route('projects.show', 'puntopago');
})->name('projects.puntopago');
Route::get('/blog.how-make-ui-ux-website-development', function () {
    return view('frontend.pages.blog.how-make-ui-ux-website-development');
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
Route::get('/admin/members/{id}', [MemberController::class,'show'])
->middleware(['auth', 'verified'])->name('member.show');
Route::get('/admin/members/{id}/qr-download', [MemberController::class,'downloadQr'])
->middleware(['auth', 'verified'])->name('member.qr.download');
Route::get('/admin/members-edit/{id}', [MemberController::class,'edit'])
->middleware(['auth', 'verified'])->name('member.edit');
Route::post('/admin/members-update/{id}', [MemberController::class,'update'])
->middleware(['auth', 'verified'])->name('member.update');
Route::get('/admin/members-delete/{id}', [MemberController::class,'delete'])
->middleware(['auth', 'verified'])->name('member.delete');



// service section
Route::get('/admin/services', [ServiceServiceController::class,'index'])
->middleware(['auth', 'verified'])->name('service.list');
Route::get('/admin/services-create', [ServiceServiceController::class,'create'])
->middleware(['auth', 'verified'])->name('service.create');
Route::post('/admin/services-store', [ServiceServiceController::class,'store'])
->middleware(['auth', 'verified'])->name('service.store');
Route::get('/admin/services-edit/{id}', [ServiceServiceController::class,'edit'])
->middleware(['auth', 'verified'])->name('service.edit');
Route::post('/admin/services-update/{id}', [ServiceServiceController::class,'update'])
->middleware(['auth', 'verified'])->name('service.update');
Route::get('/admin/services-delete/{id}', [ServiceServiceController::class,'delete'])
->middleware(['auth', 'verified'])->name('service.delete');



// Project section
Route::get('/admin/projects', [ProjectController::class,'index'])
->middleware(['auth', 'verified'])->name('project.list');
Route::get('/admin/projects-create', [ProjectController::class,'create'])
->middleware(['auth', 'verified'])->name('project.create');
Route::post('/admin/projects-store', [ProjectController::class,'store'])
->middleware(['auth', 'verified'])->name('project.store');
Route::get('/admin/projects-edit/{id}', [ProjectController::class,'edit'])
->middleware(['auth', 'verified'])->name('project.edit');
Route::post('/admin/projects-update/{id}', [ProjectController::class,'update'])
->middleware(['auth', 'verified'])->name('project.update');
Route::get('/admin/projects-delete/{id}', [ProjectController::class,'delete'])
->middleware(['auth', 'verified'])->name('project.delete');


//blog section
Route::get('/admin/blogs', [BackendBlogController::class,'index'])
->middleware(['auth', 'verified'])->name('blog.list');
Route::get('/admin/blogs-create', [BackendBlogController::class,'create'])
->middleware(['auth', 'verified'])->name('blog.create');
Route::post('/admin/blogs-store', [BackendBlogController::class,'store'])
->middleware(['auth', 'verified'])->name('blog.store');
Route::get('/admin/blogs-edit/{id}', [BackendBlogController::class,'edit'])
->middleware(['auth', 'verified'])->name('blog.edit');
Route::post('/admin/blogs-update/{id}', [BackendBlogController::class,'update'])
->middleware(['auth', 'verified'])->name('blog.update');
Route::get('/admin/blogs-delete/{id}', [BackendBlogController::class,'delete'])
->middleware(['auth', 'verified'])->name('blog.delete');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';





// backend routing

// services
// Legacy routes removed - use Service\ServiceController instead
// These routes are deprecated




// project routing

// route::get('/project-list', [projec]);
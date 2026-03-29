<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('frontend.index');
});
Route::get('/tamplate', function () {
    return view('frontend.tamplate.tamplate');
});
Route::get('/projects', function () {
    return view('frontend.projects.index');
});
Route::get('/services', function () {
    return view('frontend.services.index');
});





// backend routing


Route::get('/admin/deshboard', function () {
    return view('backend.index');
})->name('dashboard');

// services routing


Route::get('/admin/services', function () {
    return view('backend.services.index'); 
})->name('service-list');
Route::get('/admin/create-service', function () {
    return view('backend.services.create');
})->name('create-service');
Route::get('/admin/edit-service', function () {
    return view('backend.services.edit');
});




// projects routing


Route::get('/admin/projects', function () {
    return view('backend.projects.index'); 
})->name('project-list');
Route::get('/admin/create-project', function () {
    return view('backend.projects.create');
})->name('create-project');
Route::get('/admin/edit-project', function () {
    return view('backend.projects.edit');
});


// blog routing


Route::get('/admin/blogs', function () {
    return view('backend.blogs.index'); 
})->name('blog-list');
Route::get('/admin/create-blog', function () {
    return view('backend.blogs.create');
})->name('create-blog');
Route::get('/admin/edit-blog', function () {
    return view('backend.blogs.edit');
});



// text


Route::view('/', 'frontend.pages.home')->name('home');
Route::view('/services', 'frontend.pages.services')->name('services');
Route::view('/services/digital', 'frontend.pages.service-digital')->name('service.digital');
Route::view('/projects', 'frontend.pages.projects')->name('projects');
Route::view('/projects/puntopago', 'frontend.pages.project-puntopago')->name('projects.puntopago');
Route::view('/blog', 'frontend.pages.blog')->name('blog');
Route::view('/blog/how-make-ui-ux-website-development', 'frontend.pages.blog-how-make-ui-ux-website-development')->name('blog.how-make-ui-ux-website-development');
Route::view('/about', 'frontend.pages.about')->name('about');
Route::view('/contacts', 'frontend.pages.contacts')->name('contacts');

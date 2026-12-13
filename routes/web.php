<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/properties', function () {
    return view('prperties');
})->name('properties');

Route::get('/services', function () {
    return view('services');
})->name('services');

Route::get('/details/{id?}', function ($id = null) {
    return view('details', ['id' => $id]);
})->name('details');

Route::post('/contact', function (Request $request) {
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'subject' => 'required|string|max:255',
        'message' => 'required|string',
    ]);

    return back()->with('success', 'Thank you! Your inquiry has been received. We will contact you shortly.');
})->name('contact.submit');

Route::post('/inquiry', function (Request $request) {
    return back()->with('inquiry_success', 'Thank you! Your inquiry has been received. We will contact you shortly.');
})->name('inquiries.store');
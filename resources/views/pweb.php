<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('home'))->name('home');
Route::get('/properties', fn () => view('properties'))->name('properties');

Route::post('/contact', function (Request $request) {
    $data = $request->validate([
        'name'    => ['required', 'string', 'max:120'],
        'email'   => ['required', 'email', 'max:160'],
        'phone'   => ['nullable', 'string', 'max:40'],
        'subject' => ['required', 'string', 'max:120'],
        'message' => ['required', 'string', 'max:3000'],
    ]);

    // TODO: send email or save to the database, e.g.
    // Mail::to('info@rem.mk')->send(new \App\Mail\Inquiry($data));

    return redirect(url('/') . '#contact')->with('success', 'Thank you. We will reply with a clear next step.');
})->name('contact.submit');
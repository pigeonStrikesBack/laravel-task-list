<?php

// Main page routeuse Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // Return the main page content
    return 'Main Page';
});

Route::get('/xxx', function () {
    // Simple greeting
    return 'Hello, World!';
})->name('hello'); // Named route 'hello'

Route::get('/hallo', function () {
    // Redirect to hello route    return redirect()->route('hello');
});

Route::get('/greet/{name}', function ($name) {
    // Greet the given name
    return "Hello $name!";
});

Route::fallback(function () {
    return '<marquee style="width: 80%; margin: 0 10%; display: block;"><h1>404: Still got somewhere</h1></marquee>';
});

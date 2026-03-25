<?php

use Illuminate\Support\Facades\Route;

Route::get('/student', function () {
    return view('student', [
        'name' => 'Niño Angelo C. Cirunay',
        'course' => 'BSIT',
        'subjects' => ['Programming', 'Database', 'Networking', 'Web Dev', 'AI'],
        'isEnrolled' => true
    ]);
});


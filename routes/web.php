<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');
Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register')->name('register');

// Frontend routes (handled by Alpine.js for auth)
Route::view('/dashboard', 'student.dashboard')->name('student.dashboard');
Route::view('/courses', 'student.catalog')->name('student.catalog');
Route::view('/teacher/dashboard', 'teacher.dashboard')->name('teacher.dashboard');

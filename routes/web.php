<?php

use App\Http\Controllers\FooterController;
use App\Http\Controllers\HeaderController;
use App\Http\Controllers\NavbarController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\TestController;
use Illuminate\Support\Facades\Route;

Route::get('/navbar',[NavbarController::class,'navbar']);
Route::get('/footer',[FooterController::class,'footer']);
Route::get('/header',[HeaderController::class,'header']);

Route::get('/', [PageController::class, 'index']);
Route::get('/resume', [PageController::class, 'resume']);
Route::get('/projects', [PageController::class, 'project']);
Route::get('/contact', [PageController::class, 'contact']);

<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\TagController;
use App\Http\Controllers\GalleryImageController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\CommunitiesController;
use App\Http\Controllers\ActivitiesController;


Route::get('/gallery_image', [GalleryImageController::class,'index']);
Route::get('/activities', [ActivitiesController::class, 'index']);


Route::resource('/tag',    TagController::class);
Route::resource('/gallery',    GalleryController::class);
Route::resource('/Communities',    CommunitiesController::class);
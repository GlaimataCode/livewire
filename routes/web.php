<?php

use App\Livewire\Home;
use App\Livewire\About;
use App\Livewire\Users;
use App\Livewire\Counter;
use App\Livewire\Contacts;
use Illuminate\Support\Facades\Route;


Route::get('/counter', Counter::class);


Route::get('/', Home::class);
Route::get('/about', About::class);
Route::get('/contacts', Contacts::class);
Route::get('/users', Users::class);

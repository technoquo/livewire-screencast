<?php

use Illuminate\Support\Facades\Route;

Route::get('/', \App\Livewire\Todos::class);
Route::get('/counter', \App\Livewire\Counter::class);


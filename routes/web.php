<?php

use Illuminate\Support\Facades\Route;

Route::get('/', \App\Livewire\Todos::class);
Route::get('/counter', \App\Livewire\Counter::class);
Route::get('/show-posts', \App\Livewire\ShowPosts::class);
Route::get('/create-post', \App\Livewire\CreatePost::class);


<?php

use App\Livewire\NoteWall;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', NoteWall::class)->name('note-wall');

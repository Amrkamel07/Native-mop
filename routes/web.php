<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

use App\Livewire\Tasks;

Route::get('/', Tasks::class);
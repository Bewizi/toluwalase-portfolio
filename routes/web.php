<?php

use Illuminate\Support\Facades\Route;

Route::livewire('/', 'pages::home')->name('home');

Route::livewire('/projects/{project}', 'pages::projects.show')->name('projects.show');

require __DIR__ . '/settings.php';

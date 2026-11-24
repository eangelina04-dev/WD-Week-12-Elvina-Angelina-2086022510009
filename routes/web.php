<?php

use Illuminate\Support\Facades\Route;
use App\Models\Home;
use App\Models\Skill;
use App\Models\Post;
use App\Models\Project;

Route::get('/', function () {
    $gallery = Home::all();

    return view('home', compact('gallery'));
})->name('home');

Route::get('/about', function () {
    $skills = Skill::all();

    return view('about', compact('skills'));
})->name('about');

Route::get('/blog', function () {
    $posts = Post::with('user')->get();

    return view('blog', compact('posts'));
})->name('blog');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::get('/projects', function () {
    $projects = Project::all();

    return view('projects', compact('projects'));
})->name('projects');
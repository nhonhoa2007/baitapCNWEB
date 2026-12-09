<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $news = DB::table('news')->orderBy('id')->get();
    return view('news_list', compact('news'));
});

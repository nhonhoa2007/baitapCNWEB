<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $columns = DB::select('PRAGMA table_info(news)');
    $migrations = DB::table('migrations')->orderBy('id')->get();
    return view('news_schema', compact('columns', 'migrations'));
});

<?php

use Illuminate\Support\Facades\Route;
use App\Models\CclpiItem;


Route::get('/', function () {
    return view('welcome');
});

Route::get('cclpi_items', function () {
    return response()->json([
        'CclpiItems' => CclpiItem::all(),
        'message' => 'CCLPI Items'
    ]);
});

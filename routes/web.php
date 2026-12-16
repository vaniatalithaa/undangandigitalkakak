
<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $guestName = request()->query('to', 'Tamu Undangan');

    return view('invitation', [
        'guestName' => $guestName,
    ]);
})->name('invitation');

<?php

use Illuminate\Support\Facades\Route; //ori
use App\Models\Mahasiswa;

/*ori
Route::get('/', function () {
    return view('welcome');
});
*/

Route::get('/mahasiswa', function () {
$data = Mahasiswa::all();
return view('mahasiswa.index', compact('data'));
});
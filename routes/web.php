<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
   // return view('ftik');
   return redirect('perpus');
})->middleware('auth');
Route::get('/info',function() {
    return view('info',['progdi'=>'TI']);
});

use App\Http\Controllers\InfoController;
Route::get('/info/{kd}',[InfoController::class,'infoMhs']);
            // UNTUK BUKU //
/*
Route::get('/buku', function () {
    return view('buku.add',[
        'is_update' => 0,
        'optkategori' => [
            '' => '-Pilih salah satu -',
            'teori' => 'Teori',
            'komik' => 'Komik',
            'kamus' => 'Kamus',
            'program' => 'Pemrograman'
        ]
    ]);
});
*/

            // UNTUK ANGGOTA //
/*
Route::get('/anggota', function () {
    return view('anggota.add',[
        'is_update' => 0,
        'optkategori' => [
            '' => '-Pilih Progdi anda -',
            'ti' => 'Teknik Informatika',
            'si' => 'Sistem Informasi',
            'ik' => 'Ilmu Komunikasi',
            'pw' => 'Pariwisata'
        ]
    ]);
});
*/

            // UNTUK PINJAM
/*
Route::get('/pinjam', function () {
    return view('pinjam.add', [
        'optanggota' => [
            '1' => 'G.211.24.0078 - Fatih Haidar Mahardhika',
            '2' => 'G.211.24.0091 - Moehamad Safii',
            '3' => 'G.231.24.0060 -  Arya Dwi Rasyid',
        ],
        'optbuku' => [    
            '1' => ' Donal Bebek - Disney',
            '2' => 'UML - Rosa',
            '3' => 'Pemrograman Web - April',
        ],
    ]);
});
*/

//Buku
use App\Http\Controllers\BukuController;
Route::get('/buku', [BukuController::class, 'index'])->middleware('auth');
Route::get('/buku/add', [BukuController::class, 'add_new']);
Route::post('/buku/save', [BukuController::class, 'save']);
Route::get('/buku/edit/{id}', [BukuController::class, 'edit']);
Route::get('/buku/delete/{id}', [BukuController::class, 'delete']);

//Anggota
use App\Http\Controllers\AnggotaController;
Route::get('/anggota', [AnggotaController::class, 'index'])->middleware('auth');
Route::get('/anggota/add', [AnggotaController::class, 'add_new']);
Route::post('/anggota/save', [AnggotaController::class, 'save']);
Route::get('/anggota/edit/{id}', [AnggotaController::class, 'edit']);
Route::get('/anggota/delete/{id}', [AnggotaController::class, 'delete']);

//Pinjam
use App\Http\Controllers\PinjamController;
Route::get('/pinjam', [PinjamController::class, 'index'])->middleware('auth');
Route::get('/pinjam/add', [PinjamController::class, 'add']);
Route::post('/pinjam/save', [PinjamController::class, 'save']);
Route::get('/pinjam/edit/{id}', [PinjamController::class, 'edit']);
Route::get('/pinjam/delete/{id}', [PinjamController::class, 'delete']);
Route::post('/pinjam/update/{id}', [PinjamController::class, 'update']);

/*
Route::get('/perpus', function(){
    return view('perpus.main');
});
*/
use App\Http\Controllers\PerpusController;
Route::get('/perpus', [PerpusController::class, 'index'])->middleware('auth');
/*
Route::get('/login', function() {
    return view('perpus.login');
});
*/
Route::get('/login', [PerpusController::class, 'login'])->name('login')
        ->middleware('guest');

use App\Http\Controllers\LoginController;
Route::post('/login', [LoginController::class, 'authenticate']);
Route::get('/logout', [LoginController::class, 'logout']);
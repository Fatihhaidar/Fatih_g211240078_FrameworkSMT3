<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Anggota_m;

class AnggotaController extends Controller
{
     //Controller Anggota (1)
    var $data;

    public function __construct() {
        $this->data['opt_kategori'] = [
            '' => '-Pilih Progdi anda -',
            'Teknik Informatika' => 'Teknik Informatika',
            'Sistem Informasi' => 'Sistem Informasi',
            'Ilmu Komunikasi' => 'Ilmu Komunikasi',
            'Pariwisata' => 'Pariwisata'
        ];
    }

    // Controller Anggota (2)
    public function index(Anggota_m $anggota) {
        $data = [
            //'query' => $anggota->get_records(),
            'query' => $anggota->paginate(5),
            'optkategori' => $this->data['opt_kategori']
        ];
        return view('anggota.list', $data);
    }
    public function add_new() {
        $data = [
            'is_update' => 0,
            'optkategori' => $this->data['opt_kategori']
        ];
        return view('anggota.add', $data);
    }

    //Controller Anggota (3)
    public function save(Anggota_m $anggota, Request $request) {
        $validated = $request->validate([
        'nim' => 'required',
        'nama' => 'required',
        'progdi' => 'required',
        ]);
        
        $data['nim']     = $request->input('nim');
        $data['nama']    = $request->input('nama');
        $data['progdi']  = $request->input('progdi');
        $is_update = $request->input('is_update');
    
    if($is_update == 0){
        if($anggota->insert_record($data))
            return redirect('anggota');
    }
    else{
        $id = $request->input('id');
        if($anggota->update_by_id($data, $id))
            return redirect('anggota');
    }
}


    //Controller Anggota (4)
    public function edit($id, Anggota_m $anggota) {
    $data = [
        'query' => $anggota->get_records($id)->first(),
        'is_update' => 1,
        'optkategori' => $this->data['opt_kategori']
    ];
    return view('anggota.edit', $data);
    }
    public function delete($id, Anggota_m $anggota){
        if($anggota->delete_by_id($id))
        return redirect('anggota');
    } 
}

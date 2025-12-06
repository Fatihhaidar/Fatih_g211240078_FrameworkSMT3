<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku_m;
use App\Models\Anggota_m;
use App\Models\Pinjam_m;

class PinjamController extends Controller
{
    public function index(Pinjam_m $pinjam)
    {
        $data['query'] = $pinjam->all();
        return view('pinjam.list', $data);
    }

    public function add(Buku_m $buku, Anggota_m $anggota)
    {
        return view('pinjam.add', [
            'optanggota' => $anggota->opt_Anggota(),
            'optbuku'    => $buku->opt_Buku()
        ]);
    }

    public function save(Pinjam_m $pinjam, Request $request)
    {
        $validated = $request->validate([
            'ID_Buku'     => 'required',
            'ID_Anggota'  => 'required',
            'tgl_pinjam'  => 'required',
            'tgl_kembali' => 'required',
        ]);

        $data = [
            'ID_Anggota'  => $request->ID_Anggota,
            'ID_Buku'     => $request->ID_Buku,
            'tgl_pinjam'  => $request->tgl_pinjam,
            'tgl_kembali' => $request->tgl_kembali
        ];

        $pinjam->insert_record($data);
        return redirect('/pinjam');
    }

    // ❗ DIPERBAIKI: $id harus di paling depan
    public function edit($id)
    {
        $row = Pinjam_m::find($id);

        return view('pinjam.edit', [
            'row'        => $row,
            'optanggota' => Anggota_m::opt_Anggota(),
            'optbuku'    => Buku_m::opt_Buku()
        ]);
    }

    // Update data pinjam
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'ID_Buku'     => 'required',
            'ID_Anggota'  => 'required',
            'tgl_pinjam'  => 'required',
            'tgl_kembali' => 'required',
        ]);

        Pinjam_m::where('ID_Pinjam', $id)->update([
            'ID_Anggota'  => $request->ID_Anggota,
            'ID_Buku'     => $request->ID_Buku,
            'tgl_pinjam'  => $request->tgl_pinjam,
            'tgl_kembali' => $request->tgl_kembali
        ]);

        return redirect('/pinjam');
    }

    public function delete($id)
    {
        Pinjam_m::where('ID_Pinjam', $id)->delete();
        return redirect('/pinjam');
    }
}

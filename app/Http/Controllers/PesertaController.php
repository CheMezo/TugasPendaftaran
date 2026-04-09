<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PesertaController extends Controller
{
    public function index(Request $request)
    {
        // 1. Logika Hapus
        if ($request->has('hapus')) {
            DB::table('peserta')->where('id', $request->hapus)->delete();
            return redirect('/');
        }

        // 2. Logika Ambil Data untuk Edit
        $editData = null;
        if ($request->has('edit')) {
            $editData = (array) DB::table('peserta')->where('id', $request->edit)->first();
        }

        // 3. Ambil Data untuk Tampilan
        $peserta = DB::table('peserta')->get();
        $provinsi = DB::table('provinsi')->orderBy('id', 'asc')->get();

        return view('peserta', compact('peserta', 'provinsi', 'editData'));
    }

    public function store(Request $request)
    {
        // Gabungkan hobi
        $hobi = $request->hobi ? implode(", ", $request->hobi) : "";

        // Logika Upload Foto
        $foto = $request->foto_lama;
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')->getClientOriginalName();
            $request->file('foto')->move(public_path('uploads'), $foto);
        }

        $data = [
            'nama' => $request->nama,
            'tempatlahir' => $request->tempatlahir,
            'tanggallahir' => $request->tanggallahir,
            'agama' => $request->agama,
            'alamat' => $request->alamat,
            'telepon' => $request->telepon,
            'jk' => $request->jk,
            'hobi' => $hobi,
            'foto' => $foto,
            'idkabko' => $request->kabko
        ];

        if ($request->id) {
            DB::table('peserta')->where('id', $request->id)->update($data);
        } else {
            DB::table('peserta')->insert($data);
        }

        return redirect('/');
    }

    // GANTINYA kabko.php (AJAX)
    public function getKabupaten(Request $request)
    {
        $idProv = $request->id_prov;
        $kabko = DB::table('kabko')->where('id_provinsi', $idProv)->orderBy('nama', 'asc')->get();

        $html = '<select name="kabko">
                 <option value="">-- Pilih Kabupaten/Kota --</option>';
        foreach ($kabko as $k) {
            $html .= '<option value="'.$k->id.'">'.$k->nama.'</option>';
        }
        $html .= '</select>';

        return $html;
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jabatan;
use DataTables;
use Session;
use RealRashid\SweetAlert\Facades\Alert;
use PDF; // PENTING: Tambahkan ini agar tidak error saat cetak PDF

class JabatanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Kode untuk menampilkan view index jabatan
        return view('masterdata.jabatan.index');
    }

    /**
     * Method untuk mengambil data jabatan (AJAX DataTables)
     */
    public function getJabatan(Request $request)
    {
        if ($request->ajax()) {
            $jabatan = Jabatan::all();
            return DataTables::of($jabatan)
                ->editColumn('aksi', function ($jabatan) {
                    return view('partials._action', [
                        'model' => $jabatan,
                        // URL ini akan ditangkap oleh _action.blade.php
                        'form_url' => route('jabatan.destroy', $jabatan->id),
                        'edit_url' => route('jabatan.edit', $jabatan->id),
                    ]);
                })
                ->addIndexColumn()
                ->rawColumns(['aksi'])
                ->make(true);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Menampilkan view tambah data jabatan
        return view('masterdata.jabatan.tambah');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Memvalidasi inputan
        $this->validate($request, [
            'nama_jabatan'       => 'required',
            'gapok_jabatan'      => 'required|numeric',
            'tunjangan_jabatan'  => 'required|numeric',
            'uang_makan_perhari' => 'required|numeric',
        ]);

        // 2. Insert data ke database
        Jabatan::create($request->all());

        // 3. Tampilkan notifikasi sukses
        Alert::success('Sukses', 'Berhasil Menambahkan Jabatan Baru');
        return redirect()->route('jabatan.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Jabatan $jabatan)
    {
        // Menampilkan view edit data jabatan dengan membawa data yang dipilih
        return view('masterdata.jabatan.edit', compact('jabatan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Jabatan $jabatan)
    {
        // 1. Memvalidasi inputan (Sama seperti store)
        $this->validate($request, [
            'nama_jabatan'       => 'required',
            'gapok_jabatan'      => 'required|numeric',
            'tunjangan_jabatan'  => 'required|numeric',
            'uang_makan_perhari' => 'required|numeric',
        ]);

        // 2. Update data ke database
        $jabatan->update($request->all());

        // 3. Tampilkan notifikasi sukses dan redirect
        Alert::success('Sukses', 'Berhasil Mengupdate Jabatan');
        return redirect()->route('jabatan.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Jabatan $jabatan)
    {
        // Menghapus data jabatan
        $jabatan->destroy($jabatan->id);

        // Menampilkan notifikasi dan redirect
        Alert::success('Sukses', 'Berhasil Menghapus Jabatan ');
        return redirect()->route('jabatan.index');
    }

    // ===========================================================
    // TAMBAHAN KODE MODUL PERTEMUAN 4 (LAPORAN & GRAFIK)
    // ===========================================================

    public function printPdf()
    {
        $jabatan = Jabatan::all();
        // Memanggil view _pdf yang akan kita buat
        $pdf = PDF::loadView('masterdata.jabatan._pdf', compact('jabatan'));
        // Set ukuran kertas dan orientasi
        $pdf->setPaper('A4', 'landscape');
        // Stream untuk menampilkan di browser
        return $pdf->stream('Data_Jabatan.pdf', array("Attachment" => false));
    }

    public function grafikJabatan()
    {
        return view('masterdata.jabatan.chart');
    }

    // Method untuk mengambil data JSON khusus untuk ChartJS
    public function getGrafik()
    {
        $jabatan = Jabatan::select('nama_jabatan', 'gapok_jabatan')->get();
        return response()->json([
            'data' => $jabatan
        ]);
    }

    public function exportExcel()
    {
        $jabatan = Jabatan::all();
        return view('masterdata.jabatan._excel', compact('jabatan'));
    }
}

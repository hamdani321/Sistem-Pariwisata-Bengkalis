<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\BeritaDataTable;
use App\Http\Controllers\Controller;
use App\Models\BeritaModel;
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    public function index(BeritaDataTable $dataTable)
    {
        return $dataTable->render('admin-views.berita.index');
    }

    public function form_tambah_berita()
    {
        return view('admin-views.berita.tambah');
    }

    public function detail_berita($slug)
    {
        $berita =  BeritaModel::where('slug', $slug)->first();
        if ($berita) {
            return view('landing-pages.detail-berita', compact('berita'));
        }

        return back();
    }

    public function tambah_berita(Request $request)
    {
        $dataBerita = $request->validate(['judul' => ['required'], 'deskripsi' => ['required'], 'lokasi' => ['required'], 'file' => ['required']]);
        $dataBerita['slug'] = str_replace(" ", "-", strtolower($dataBerita['judul']));
        $dataBerita['thumbnail'] = $request->file('file')->store('/uploads/berita');
        $berita = BeritaModel::create($dataBerita);

        if ($berita) {
            return redirect("/admin/berita")->with('message', "Berhasil tambah berita");
        }
        return redirect("/admin/berita")->with('failed', "Gagal tambah berita");
    }

    public function form_edit_berita($beritaId)
    {
        $berita = BeritaModel::find($beritaId);
        if ($berita) {
            return view('admin-views.berita.edit', compact('berita'));
        }
        return back()->with("message", 'Data tidak ditemukan!');
    }

    public function edit_berita(Request $request)
    {

        $berita = BeritaModel::find($request->post('id'));

        if ($berita) {
            $berita->slug = str_replace(" ", "-", strtolower($request->post('judul')));
            $berita->judul = $request->post('judul');
            $berita->deskripsi = $request->post('deskripsi');
            $berita->lokasi = $request->post('lokasi');
            if ($request->hasFile('file')) {
                $berita->thumbnail = $request->file('file')->store('/uploads/berita');
            }

            $berita->save();
            return redirect('/admin/berita')->with('message', 'Berhasil edit berita');
        }

        return back()->with('message', "Gagal edit berita!");
    }

    public function delete_berita($beritaId)
    {
        $berita = BeritaModel::find($beritaId);

        if ($berita) {
            $berita->delete();
            return redirect('admin/berita')->with('message', 'Berhasil hapus berita!');
        }

        return back()->with('failed', "Data tidak ditemukan");
    }
}

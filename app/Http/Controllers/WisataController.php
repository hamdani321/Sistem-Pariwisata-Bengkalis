<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\KomentarRequest;
use App\Http\Requests\WisataRequest;
use App\Models\BeritaModel;
use App\Models\FotoWisataModel;
use App\Models\KomentarModel;
use App\Models\LikeModel;
use App\Models\WisataModel;
use App\Services\WisataService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
// use PhpOffice\PhpSpreadsheet\Style\Alignment;
// use PhpOffice\PhpSpreadsheet\Style\Border;

use function Symfony\Component\Clock\now;

class WisataController extends Controller
{
    private WisataService $wisataService;

    public function __construct(WisataService $wisataService)
    {
        $this->wisataService = $wisataService;
    }

    public function index()
    {
        $dataWisata = WisataModel::all();
        $berita = BeritaModel::all();
        return view('landing-pages.wisata-terbaik', compact('dataWisata', 'berita'));
    }

    public function data_wisata()
    {
        $dataWisata = WisataModel::lazy();
        return view("admin-views.data-wisata", compact("dataWisata"));
    }

    public function data_wisata_kategori($kategori)
    {
        $dataWisata = WisataModel::where(['kategori' => $kategori])->get();
        return view("admin-views.data-wisata", compact("dataWisata", 'kategori'));
    }

    public function delete_wisata($wisataId)
    {
        $wisata = WisataModel::find($wisataId);
        if ($wisata) {
            $wisata->delete();
            return redirect('/admin/wisata')->with('message', 'Berhasil hapus data!');
        }

        return back()->with("failed", "Data tidak ditemukan!");
    }

    public function wisata()
    {
        $dataWisata = WisataModel::with(['foto_wisata'])->get();
        return view('landing-pages.wisata', compact("dataWisata"));
    }

    public function kategori()
    {
        $saranaUmum = WisataModel::where(['kategori' => "Sarana Umum"])->get();
        $berita = BeritaModel::get();
        return view('landing-pages.kategori', compact('saranaUmum', 'berita'));
    }

    public function search_wisata(Request $request)
    {
        $queryParameter = $request->query('search_query');
        // $saranaUmum = WisataModel::where(['kategori' => "Sarana Umum"])->get();
        $dataWisata = WisataModel::where('nama', 'like', "%" . $queryParameter . "%")->get();
        return view('landing-pages.wisata', compact('dataWisata'));
    }

    public function populer()
    {

        $wisataPopuler = WisataModel::with(['foto_wisata'])->where(['kategori' => "Wisata"])->orderBy('jumlah_like', "desc")->limit(3)->get();
        $kulinerPopuler = WisataModel::with(['foto_wisata'])->where(['kategori' => "kuliner"])->orderBy('jumlah_like', "desc")->limit(3)->get();
        $olehOlehPopuler = WisataModel::with(['foto_wisata'])->where(['kategori' => "Oleh-Oleh"])->orderBy('jumlah_like', "desc")->limit(3)->get();
        return view('landing-pages.wisata-populer', compact('wisataPopuler', 'kulinerPopuler', 'olehOlehPopuler'));
    }

    public function form_edit_wisata($wisataId)
    {
        $wisata = WisataModel::with(['foto_wisata'])->find($wisataId);
        // return response()->json($wisata);
        return view("admin-views.edit-wisata", compact('wisata'));
    }

    function edit_wisata(Request $request)
    {

        $wisata = WisataModel::find($request->post('wisata_id'));

        if ($wisata) {
            $wisata->nama = $request->post('nama');
            $wisata->lokasi = $request->post('lokasi');
            $wisata->deskripsi = $request->post('deskripsi');
            $wisata->latitude = $request->post('latitude');
            $wisata->longitude = $request->post('longitude');
            $wisata->link_google_map = $request->post('link_google_map');

            if ($request->hasFile("foto")) {
                FotoWisataModel::where(['wisata_id' => $request->post('wisata_id')])->update(['path' => $request->file('foto')->store('/uploads')]);
            }
            if ($wisata->save()) {
                return redirect('/admin/wisata')->with('message', "Berhasil edit data wisata!");
            }
        }
        return back()->with('error-message', "Gagal edit wisata!");
    }

    public function moto_pelayanan()
    {
        return view('landing-pages.moto-pelayanan');
    }

    public function struktur_organisasi()
    {
        return view('landing-pages.struktur-organisasi');
    }

    public function visi_misi()
    {
        return view('landing-pages.visi-misi');
    }

    public function delete_berita($beritaId)
    {
        $berita = BeritaModel::find($beritaId);

        if ($berita) {
            $berita->delete();
            return redirect('/admin/berita')->with("message", "Berhasil hapus data!");
        }

        return back()->with("failed", 'Data tidak ditemukan!');
    }

    public function kategori_wisata($kategori)
    {
        $kategoriWisata = match ($kategori) {
            "transportasi" => "Transportasi",
            "akomodasi" => "Akomodasi",
            "kuliner" => "Kuliner",
            "wisata" => "Wisata",
            "kesehatan" => "Kesehatan",
            "oleh-oleh" => "Oleh-Oleh",
            "rumah-ibadah" => "Rumah Ibadah"
        };
        $dataWisata = WisataModel::where(['kategori' => $kategoriWisata])->get();
        return view('landing-pages.wisata', compact("dataWisata", 'kategori'));
    }

    public function generate_all_komentar_kategori($kategori)
    {
        $dataWisata = WisataModel::with(['komentar' => function ($queryKomentar) {
            return $queryKomentar->with(['user']);
        }])->where('kategori', $kategori)->get(); //KomentarModel::with(['wisata', 'user'])->get();
        // return response()->json($wisata);

        $data = [];

        foreach ($dataWisata as $key => $wisata) {

            foreach ($wisata->komentar as $key => $komentar) {
                $data[] = [
                    "Nama Pengguna" => $komentar->user->username,
                    "Nama Wisata" => $wisata->nama,
                    "Lokasi Wisata" => $wisata->lokasi,
                    "Komentar" => $komentar->komentar,
                    "Tanggal Komentar" => $komentar->created_at
                ];
            }
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Komentar');

        $sheet->fromArray($data, null, 'A2');

        $sheet->setCellValue("A1", "Nama Pengguna");
        $sheet->setCellValue("B1", "Nama Wisata");
        $sheet->setCellValue("C1", "Lokasi Wisata");
        $sheet->setCellValue("D1", "Komentar");
        $sheet->setCellValue("E1", "Tanggal Komentar");

        // Isi data ke Excel
        // $sheet->fromArray($data, null, 'A10');

        // Styling Header
        // $sheet->getStyle('A1:C1')->applyFromArray([
        //     'font' => [
        //         'bold' => true
        //     ],
        //     'alignment' => [
        //         'horizontal' => Alignment::HORIZONTAL_CENTER
        //     ],
        //     'borders' => [
        //         'allBorders' => [
        //             'borderStyle' => Border::BORDER_THIN
        //         ]
        //     ]
        // ]);

        // Auto size column
        foreach (range('A', 'C') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Stream download (BEST PRACTICE)
        return new StreamedResponse(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, 200, [
            'Content-Type'        => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment;filename="data-user.xlsx"',
            'Cache-Control'       => 'max-age=0',
        ]);

        // return response()->json($komentar);
    }

    public function generate_all_komentar()
    {
        $komentar = KomentarModel::with(['wisata', 'user'])->get();

        $data = [];

        foreach ($komentar as $key => $value) {
            $data[] = [
                "Nama Pengguna" => $value->user->username,
                "Nama Wisata" => $value->wisata->nama,
                "Lokasi Wisata" => $value->wisata->lokasi,
                "Komentar" => $value->komentar,
                "Tanggal Komentar" => $value->created_at
            ];
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Komentar');

        $sheet->fromArray($data, null, 'A2');

        $sheet->setCellValue("A1", "Nama Pengguna");
        $sheet->setCellValue("B1", "Nama Wisata");
        $sheet->setCellValue("C1", "Lokasi Wisata");
        $sheet->setCellValue("D1", "Komentar");
        $sheet->setCellValue("E1", "Tanggal Komentar");

        // Auto size column
        foreach (range('A', 'C') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Stream download (BEST PRACTICE)
        return new StreamedResponse(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, 200, [
            'Content-Type'        => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment;filename="data-user.xlsx"',
            'Cache-Control'       => 'max-age=0',
        ]);

        // return response()->json($komentar);
    }

    public function generate_komentar($wisataId)
    {
        $wisata = WisataModel::with(['komentar' => function ($query) {
            return $query->with(['user']);
        }])->where(['id' => $wisataId])->first();

        $data = [];
        foreach ($wisata->komentar as $key => $value) {
            $data[] = [
                "Nama" => $value->user->username,
                "Nama Wisata" => $wisata->nama,
                "Lokasi Wisata" => $wisata->lokasi,
                "Komentar" => $value->komentar,
                "Tanggal Komentar" => $value->created_at
            ];
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Komentar');

        $sheet->setCellValue("A2", "Nama Wisata : ");
        $sheet->setCellValue("A3", "Lokasi : ");
        $sheet->setCellValue("A4", "Deskripsi : ");
        $sheet->setCellValue("A5", "Kategori : ");
        $sheet->setCellValue("A6", "Latitude : ");
        $sheet->setCellValue("A7", "Longitude : ");

        $sheet->setCellValue("B2", $wisata->nama);
        $sheet->setCellValue("B3", $wisata->lokasi);
        $sheet->setCellValue("B4", $wisata->deskripsi);
        $sheet->setCellValue("B5", $wisata->kategori);
        $sheet->setCellValue("B6", $wisata->latitude);
        $sheet->setCellValue("B7", $wisata->longitude);

        $sheet->setCellValue("A9", "Nama Pengguna");
        $sheet->setCellValue("B9", "Nama Wisata");
        $sheet->setCellValue("C9", "Lokasi Wisata");
        $sheet->setCellValue("D9", "Komentar");
        $sheet->setCellValue("E9", "Tanggal Komentar");

        // Isi data ke Excel
        $sheet->fromArray($data, null, 'A10');


        // Auto size column
        foreach (range('A', 'C') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Stream download (BEST PRACTICE)
        return new StreamedResponse(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, 200, [
            'Content-Type'        => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment;filename="data-user.xlsx"',
            'Cache-Control'       => 'max-age=0',
        ]);
    }

    function form_tambah_wisata()
    {
        return view('admin-views.form-tambah-wisata');
    }

    function  form_tambah_wisata_kategori($kategori)
    {

        return view('admin-views.form-tambah-wisata', compact('kategori'));
    }

    function tambah_wisata(WisataRequest $request)
    {
        $wisata = WisataModel::create($request->except('foto'));

        foreach ($request->file('foto') as $file) {
            // Simpan file ke storage/app/public/uploads
            $path = $file->store('uploads', 'public');
            $paths[] = [
                "wisata_id" => $wisata->id,
                "path" => $path,
                "created_at" => now('Asia/Jakarta'),
                "updated_at" => now('Asia/Jakarta')

            ];
        }

        $resultStore = FotoWisataModel::insert($paths);
        if ($resultStore) {
            return redirect('/admin/wisata')->with('message', "berhasil simpan data!");
        }
        return back()->with("error-message", "Gagal simpan data!");
    }

    public function admin_detail_wisata($wisataId)
    {
        $wisata = WisataModel::with(['komentar'])->where(['id' => $wisataId])->get()->first();
        return view('admin-views.detail-wisata', compact('wisata'));
    }

    function tambah_komentar_wisata(Request $request)
    {
        $dataKomentar = $request->except("_token");
        $dataKomentar['user_id'] = session("id");

        $resultInsertKomentar = $this->wisataService->tambah_komentar($dataKomentar);
        if ($resultInsertKomentar) {
            return back()->with("message", "Komentar ditambahkan!");
        }
        return back()->with("error-message", "Gagal tambah komentar!");
    }

    function like($wisataId)
    {
        $userId = session('id');

        $dataLike['user_id'] = $userId;
        $dataLike['wisata_id'] = $wisataId;
        $like = LikeModel::where(['user_id' => $userId, "wisata_id" => $wisataId])->get()->first();

        if ($like) {
            LikeModel::destroy($like->id);
            DB::update("UPDATE wisata SET jumlah_like = jumlah_like - 1 WHERE id = $wisataId");

            return back();
        }
        $result  = LikeModel::create($dataLike);
        DB::update("UPDATE wisata SET jumlah_like = jumlah_like + 1 WHERE id = $wisataId");

        if ($result) {
            return back();
        }

        return back()->with("error-message", "Gagal like");
    }

    function detail_wisata($id)
    {
        $wisata = WisataModel::with(['foto_wisata', 'komentar' => function ($query) {
            return $query->with(['user']);
        }, "like"])->where(['id' => $id])->get()->first();
        $myLike = LikeModel::where(['user_id' => session("id"), "wisata_id" => $wisata->id])->get()->first();
        // return response()->json($wisata);
        return view('landing-pages.detail-pariwisata', compact('wisata', 'myLike'));
    }
}

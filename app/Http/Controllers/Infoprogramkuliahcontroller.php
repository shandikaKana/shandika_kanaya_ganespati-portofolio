<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Infoprogramkuliah;

class Infoprogramkuliahcontroller extends Controller
{
    public function create()
    {
        $jenjangList = ['D1', 'D2', 'D3', 'D4', 'S1', 'S2', 'S3'];

        $jurusanList = [
            'Teknologi Informasi & Komputer' => [
                'Teknik Informatika / Ilmu Komputer',
                'Sistem Informasi',
                'Teknologi Informasi',
                'Rekayasa Perangkat Lunak (RPL)',
                'Sains Data (Data Science)',
                'Keamanan Siber (Cyber Security)',
                'Kecerdasan Buatan (Artificial Intelligence)',
                'Sistem Komputer / Teknik Komputer',
                'Sistem Informasi Akuntansi',
                'Teknologi Rekayasa Multimedia',
                'Animasi & Desain Game',
            ],
            'Teknik & Rekayasa' => [
                'Teknik Sipil',
                'Teknik Mesin',
                'Teknik Elektro',
                'Teknik Industri',
                'Teknik Kimia',
                'Arsitektur',
                'Perencanaan Wilayah dan Kota (Planologi)',
                'Teknik Lingkungan',
                'Teknik Pertambangan',
                'Teknik Perminyakan',
                'Teknik Geologi',
                'Teknik Geodesi dan Geomatika',
                'Teknik Metalurgi dan Material',
                'Teknik Perkapalan',
                'Teknik Dirgantara / Penerbangan',
                'Teknik Nuklir',
                'Teknik Biomedis',
                'Teknik Fisika',
                'Teknik Robotika dan Mekatronika',
                'Teknik Logistik',
                'Teknik Kelautan',
            ],
            'Ekonomi & Bisnis' => [
                'Manajemen',
                'Akuntansi',
                'Ekonomi Pembangunan',
                'Ilmu Ekonomi',
                'Ekonomi Syariah / Islam',
                'Keuangan dan Perbankan',
                'Perbankan Syariah',
                'Kewirausahaan (Entrepreneurship)',
                'Bisnis Digital',
                'Manajemen Pemasaran',
                'Manajemen Keuangan',
                'Manajemen Sumber Daya Manusia (MSDM)',
                'Perpajakan',
                'Bisnis Internasional',
            ],
            'Kesehatan & Kedokteran' => [
                'Pendidikan Dokter (Kedokteran Umum)',
                'Kedokteran Gigi',
                'Kedokteran Hewan',
                'Farmasi',
                'Ilmu Keperawatan',
                'Kebidanan',
                'Kesehatan Masyarakat',
                'Ilmu Gizi',
                'Fisioterapi',
                'Analis Kesehatan / Teknologi Laboratorium Medik',
                'Radiologi',
                'Rekam Medis dan Informasi Kesehatan',
                'Keselamatan dan Kesehatan Kerja (K3)',
                'Psikologi',
            ],
            'Sosial, Politik & Hukum' => [
                'Ilmu Hukum',
                'Ilmu Komunikasi',
                'Hubungan Internasional',
                'Ilmu Politik',
                'Ilmu Pemerintahan',
                'Administrasi Publik / Negara',
                'Administrasi Bisnis / Niaga',
                'Sosiologi',
                'Antropologi Sosial',
                'Kriminologi',
                'Ilmu Kesejahteraan Sosial',
                'Jurnalistik',
                'Hubungan Masyarakat (Public Relations)',
                'Periklanan (Advertising)',
                'Manajemen Komunikasi / Penyiaran (Broadcasting)',
                'Ilmu Perpustakaan dan Informasi',
            ],
            'MIPA (Matematika & Ilmu Pengetahuan Alam)' => [
                'Matematika',
                'Fisika',
                'Kimia',
                'Biologi',
                'Statistika',
                'Aktuaria',
                'Astronomi',
                'Geografi',
                'Geofisika',
                'Meteorologi dan Klimatologi',
                'Bioteknologi',
            ],
            'Pertanian, Peternakan & Kelautan' => [
                'Agroteknologi / Agroekoteknologi',
                'Agribisnis',
                'Ilmu Tanah',
                'Proteksi Tanaman',
                'Teknologi Pangan',
                'Teknologi Industri Pertanian',
                'Kehutanan',
                'Peternakan',
                'Ilmu Kelautan',
                'Manajemen Sumberdaya Perairan',
                'Budidaya Perairan (Akuakultur)',
                'Teknologi Hasil Perikanan',
            ],
            'Sastra, Bahasa & Budaya' => [
                'Sastra Indonesia',
                'Sastra Inggris',
                'Sastra Jepang',
                'Sastra Korea',
                'Sastra Mandarin',
                'Sastra Arab',
                'Sastra Prancis',
                'Sastra Jerman',
                'Sastra Rusia',
                'Sastra Daerah (Jawa / Sunda / Bali)',
                'Ilmu Sejarah',
                'Arkeologi',
                'Ilmu Filsafat',
            ],
            'Pendidikan & Keguruan' => [
                'Pendidikan Guru Sekolah Dasar (PGSD)',
                'Pendidikan Guru PAUD (PGPAUD)',
                'Pendidikan Bahasa Inggris',
                'Pendidikan Bahasa dan Sastra Indonesia',
                'Pendidikan Matematika',
                'Pendidikan Biologi',
                'Pendidikan Fisika',
                'Pendidikan Kimia',
                'Pendidikan Sejarah',
                'Pendidikan Geografi',
                'Pendidikan Ekonomi',
                'Pendidikan Jasmani, Kesehatan, dan Rekreasi (PJKR)',
                'Bimbingan dan Konseling (BK)',
                'Teknologi Pendidikan',
                'Pendidikan Luar Biasa (PLB)',
            ],
            'Seni, Desain & Pariwisata' => [
                'Desain Komunikasi Visual (DKV)',
                'Desain Interior',
                'Desain Produk',
                'Seni Rupa Murni',
                'Seni Musik',
                'Seni Tari',
                'Seni Teater / Drama',
                'Film dan Televisi',
                'Fotografi',
                'Tata Boga / Seni Kuliner',
                'Tata Busana / Fashion Design',
                'Pariwisata',
                'Perhotelan',
                'Usaha Perjalanan Wisata',
            ],
            'Agama & Teologi' => [
                'Pendidikan Agama Islam (PAI)',
                'Hukum Keluarga Islam (Ahwal Syakhshiyyah)',
                'Komunikasi dan Penyiaran Islam',
                'Manajemen Dakwah',
                'Ilmu Al-Qur\'an dan Tafsir',
                'Teologi Kristen',
                'Teologi Katolik',
                'Pendidikan Agama Hindu',
                'Pendidikan Agama Buddha',
            ],
        ];

        $riwayatProgram = Infoprogramkuliah::latest()->get();

        return view('dashboard.dashboardadmins.tambahinfoprogramkuliah', compact(
            'jenjangList',
            'jurusanList',
            'riwayatProgram'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenjang' => 'required|in:D1,D2,D3,D4,S1,S2,S3',
            'jurusan' => 'required|string|max:150',
        ], [
            'jenjang.required' => 'Silakan pilih jenjang pendidikan terlebih dahulu.',
            'jenjang.in' => 'Pilihan jenjang tidak valid.',
            'jurusan.required' => 'Silakan pilih jurusan perkuliahan terlebih dahulu.',
        ]);

        Infoprogramkuliah::create($validated);

        return redirect()
            ->route('admin.infoprogramkuliah.create')
            ->with('success', 'Info program kuliah berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        $program = Infoprogramkuliah::findOrFail($id);
        $program->delete();

        return redirect()
            ->route('admin.infoprogramkuliah.create')
            ->with('success', 'Data program kuliah berhasil dihapus.');
    }
}

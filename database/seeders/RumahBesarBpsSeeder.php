<?php

namespace Database\Seeders;

use App\Models\AppCategory;
use App\Models\Application;
use Illuminate\Database\Seeder;

class RumahBesarBpsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Categories
        $catInternal = AppCategory::updateOrCreate(
            ['slug' => 'layanan-internal'],
            [
                'name' => 'Layanan Internal',
                'description' => 'Aplikasi dan sistem kerja internal pegawai BPS Kabupaten Kolaka Utara',
                'badge_color' => 'blue',
                'order' => 1,
            ]
        );

        $catExternal = AppCategory::updateOrCreate(
            ['slug' => 'layanan-eksternal'],
            [
                'name' => 'Layanan Eksternal',
                'description' => 'Layanan publik statistik, OPD, dan stakeholder daerah',
                'badge_color' => 'orange',
                'order' => 2,
            ]
        );

        // 2. Applications
        $apps = [
            // ==========================================
            // KELOMPOK 1: PELAYANAN STATISTIK TERPADU (PST)
            // ==========================================
            [
                'name' => 'SIUL',
                'slug' => 'siul',
                'full_name' => 'Sistem Layanan Pengaduan BPS Kabupaten Kolaka Utara (SIUL)',
                'pj' => 'Tim Pengaduan & PST',
                'category_id' => $catExternal->id,
                'type' => 'external',
                'sub_group' => 'pst',
                'link' => 'https://s.bps.go.id/siul7408',
                'guide_link' => 'https://s.bps.go.id/siul7408',
                'status' => 'active',
                'badge_color' => '#dc2626', // Red
                'icon_style' => 'megaphone_feedback',
                'icon_image' => 'images/apps/siul.png',
                'latar_belakang' => 'Kanal terpadu pengaduan masyarakat dan pengguna layanan statistik guna meningkatkan akuntabilitas, transparansi, serta kualitas pelayanan di BPS Kabupaten Kolaka Utara.',
                'proses_bisnis' => "1. Masyarakat menyampaikan kritik, saran, atau pengaduan secara daring.\n2. Tim pengelola menelaah dan meneruskan laporan ke unit kerja terkait.\n3. Tindak lanjut dan notifikasi penyelesaian kepada pelapor.",
                'order' => 1,
            ],
            [
                'name' => 'LAKU',
                'slug' => 'laku',
                'full_name' => 'Layanan BPS Kabupaten Kolaka Utara (SIPEKA - Sistem Integrasi Pelayanan Kolaka Utara)',
                'pj' => 'Shelly',
                'category_id' => $catExternal->id,
                'type' => 'external',
                'sub_group' => 'pst',
                'link' => 'https://laku.web.bps.go.id/',
                'guide_link' => 'https://laku.web.bps.go.id/',
                'status' => 'active',
                'badge_color' => '#059669', // Emerald
                'icon_style' => 'service_portal',
                'icon_image' => 'images/apps/laku.png',
                'latar_belakang' => 'Portal Pelayanan Publik Prima BPS Kabupaten Kolaka Utara. Menyediakan konsultasi statistik online, perpustakaan digital, rekomendasi statistik, pengaduan, hingga fasilitas pengusulan perubahan data DTSEN untuk Program Indonesia Pintar (PIP) dan bansos agar tepat sasaran.',
                'proses_bisnis' => "1. Integrasi konsultasi online dan permintaan data publik.\n2. Fasilitas usulan perbaikan data DTSEN.\n3. Transparansi standar pelayanan, maklumat, serta indeks kepuasan konsumen (IKK).",
                'order' => 2,
            ],
            [
                'name' => 'PST',
                'slug' => 'pst',
                'full_name' => 'Pelayanan Statistik Terpadu BPS (PST Online)',
                'pj' => 'Tim PST',
                'category_id' => $catExternal->id,
                'type' => 'external',
                'sub_group' => 'pst',
                'link' => 'https://pst.bps.go.id/',
                'guide_link' => 'https://pst.bps.go.id/',
                'status' => 'active',
                'badge_color' => '#0284c7', // Sky Blue
                'icon_style' => 'pst_service',
                'icon_image' => null,
                'latar_belakang' => 'Menyediakan layanan yang ada di BPS: konsultasi statistik daring, permohonan data mikro, peta digital, dan pelayanan statistik resmi secara terintegrasi.',
                'proses_bisnis' => "1. Pengguna membuka portal pst.bps.go.id.\n2. Memilih jenis layanan yang dibutuhkan: Konsultasi Data, Permohonan Data Mikro, atau Publikasi.\n3. Petugas PST menelaah dan memberikan respon serta dokumen resmi BPS.",
                'order' => 3,
            ],
            [
                'name' => 'Perpustakaan Online BPS',
                'slug' => 'perpustakaan-online',
                'full_name' => 'Perpustakaan Online BPS (Digital Library BPS)',
                'pj' => 'Tim Diseminasi & PST',
                'category_id' => $catExternal->id,
                'type' => 'external',
                'sub_group' => 'pst',
                'link' => 'https://perpustakaan.bps.go.id/digilib/',
                'guide_link' => 'https://perpustakaan.bps.go.id/digilib/',
                'status' => 'active',
                'badge_color' => '#0d9488', // Teal
                'icon_style' => 'library_digital',
                'icon_image' => null,
                'latar_belakang' => 'Layanan perpustakaan online BPS. Di sini tersedia seluruh publikasi, buku analisis, dan dokumen sensus/survei yang resmi dirilis oleh BPS untuk diunduh dan dibaca bebas oleh masyarakat.',
                'proses_bisnis' => "1. Kunjungi perpustakaan.bps.go.id/digilib.\n2. Masukkan kata kunci publikasi atau topik statistik yang diinginkan.\n3. Baca langsung secara online atau unduh naskah publikasi PDF lengkap.",
                'order' => 4,
            ],
            [
                'name' => 'Silastik',
                'slug' => 'silastik',
                'full_name' => 'Sistem Informasi Layanan Statistik (Silastik BPS)',
                'pj' => 'Tim PST',
                'category_id' => $catExternal->id,
                'type' => 'external',
                'sub_group' => 'pst',
                'link' => 'https://silastik.bps.go.id/',
                'guide_link' => 'https://silastik.bps.go.id/',
                'status' => 'active',
                'badge_color' => '#2563eb', // Blue
                'icon_style' => 'consultation_chat',
                'icon_image' => null,
                'latar_belakang' => 'Website portal resmi untuk konsultasi statistik online BPS, memudahkan masyarakat, mahasiswa, akademisi, dan OPD berdiskusi langsung mengenai konsep, definisi, dan metodologi data statistik.',
                'proses_bisnis' => "1. Masuk ke laman silastik.bps.go.id.\n2. Daftarkan tiket konsultasi statistik.\n3. Lakukan sesi konsultasi secara online dengan tim pembina dan fungsional statistik BPS.",
                'order' => 5,
            ],
            [
                'name' => 'Romantik',
                'slug' => 'romantik',
                'full_name' => 'Rekomendasi Kegiatan Statistik BPS (Romantik Online)',
                'pj' => 'Tim Pembina Data',
                'category_id' => $catExternal->id,
                'type' => 'external',
                'sub_group' => 'pst',
                'link' => 'https://romantik.web.bps.go.id/',
                'guide_link' => 'https://romantik.web.bps.go.id/',
                'status' => 'active',
                'badge_color' => '#7c3aed', // Purple
                'icon_style' => 'recommendation_stamp',
                'icon_image' => null,
                'latar_belakang' => 'Layanan pengajuan dan penerbitan Surat Rekomendasi Kegiatan Statistik (Romantik) bagi OPD/Kementerian/Lembaga sesuai amanat Satu Data Indonesia guna mencegah duplikasi kegiatan statistik.',
                'proses_bisnis' => "1. Produsen Data (OPD) menginput rancangan survei/kompilasi produk administrasi di romantik.web.bps.go.id.\n2. BPS selaku Pembina Data memeriksa metodologi, kuesioner, dan variabel.\n3. Penerbitan Surat Rekomendasi Kegiatan Statistik resmi.",
                'order' => 6,
            ],

            // ==========================================
            // KELOMPOK 2: PEMBINAAN STATISTIK SEKTORAL
            // ==========================================
            [
                'name' => 'SAMATURU',
                'slug' => 'samaturu',
                'full_name' => 'Sistem Teknologi Pengumpulan Data Kabupaten Kolaka Utara (Samaturu)',
                'pj' => 'Tim IPDS',
                'category_id' => $catExternal->id,
                'type' => 'external',
                'sub_group' => 'sektoral',
                'link' => 'https://samaturu.net/',
                'guide_link' => null,
                'status' => 'template_development',
                'badge_color' => '#0284c7', // Sky Blue
                'icon_style' => 'data_globe',
                'icon_image' => 'images/apps/samaturu.png',
                'latar_belakang' => 'Undang-undang Satu Data Indonesia mengamanahkan setiap Organisasi Pemerintah Daerah Kabupaten untuk menghasilkan data statistik sektoral. Portal samaturu.net hadir sebagai wadah terpadu untuk menyatukan data sektoral dari seluruh OPD di Kabupaten Kolaka Utara, sehingga menghindari duplikasi data dan memastikan konsistensi informasi pemerintah.',
                'proses_bisnis' => "1. Perencanaan Data: Penyusunan Daftar Data bersama Walidata.\n2. Pengumpulan dan Penginputan Data oleh OPD ke samaturu.net.\n3. Pemeriksaan dan Validasi Data oleh Dinas Kominfo.\n4. Penyebarluasan dan Publikasi Data terbuka di portal.\n5. Pemanfaatan dan Evaluasi Data oleh Bappeda, OPD, dan masyarakat.",
                'order' => 7,
            ],
            [
                'name' => 'Desa Madani',
                'slug' => 'desa-madani',
                'full_name' => 'Desa Madani Data - Portal Pembinaan Statistik Sektoral Desa Cantik Kolaka Utara',
                'pj' => 'Tim Desa Cantik',
                'category_id' => $catExternal->id,
                'type' => 'external',
                'sub_group' => 'sektoral',
                'link' => 'https://kolutkab.bps.go.id',
                'guide_link' => 'https://kolutkab.bps.go.id',
                'status' => 'active',
                'badge_color' => '#059669', // Emerald Green
                'icon_style' => 'village_statistics',
                'icon_image' => null,
                'latar_belakang' => 'Program pembinaan statistik sektoral tingkat desa/kelurahan (Desa Cantik) untuk mewujudkan desa mandiri yang sadar dan cakap dalam memanfaatkan data statistik bagi pembangunan wilayah.',
                'proses_bisnis' => "1. Pembinaan aparatur desa dalam pengumpulan dan penyusunan monografi desa.\n2. Standardisasi data dan verifikasi metadata statistik desa.\n3. Publikasi dan pemanfaatan data desa terpadu.",
                'order' => 8,
            ],

            // ==========================================
            // KELOMPOK 3: LAYANAN MITRA STATISTIK
            // ==========================================
            [
                'name' => 'SIMPLE',
                'slug' => 'simple',
                'full_name' => 'Sistem Informasi Manajemen Pendataan Lapangan Secara Elektronik',
                'pj' => 'Tim IPDS',
                'category_id' => $catExternal->id,
                'type' => 'external',
                'sub_group' => 'mitra',
                'link' => '#',
                'guide_link' => null,
                'status' => 'template_development',
                'badge_color' => '#0284c7', // Sky Blue
                'icon_style' => 'simple_service',
                'icon_image' => null,
                'latar_belakang' => 'Sistem Informasi Manajemen Pendataan Lapangan Secara Elektronik (SIMPLE) untuk mempermudah monitoring, pendataan dan manajemen tugas petugas survei/sensus secara terintegrasi dan real-time.',
                'proses_bisnis' => 'Tahap pengembangan template dan penyiapan infrastruktur server/hosting.',
                'order' => 9,
            ],
            [
                'name' => 'SOBAT BPS',
                'slug' => 'sobat',
                'full_name' => 'Sistem Seleksi dan Manajemen Mitra Statistik BPS (SOBAT BPS)',
                'pj' => 'Tim Mitra Statistik',
                'category_id' => $catExternal->id,
                'type' => 'external',
                'sub_group' => 'mitra',
                'link' => 'https://mitra.bps.go.id/beranda',
                'guide_link' => 'https://mitra.bps.go.id/beranda',
                'status' => 'active',
                'badge_color' => '#ea580c', // Orange
                'icon_style' => 'partner_network',
                'icon_image' => null,
                'latar_belakang' => 'Portal resmi penerimaan, seleksi administrasi, registrasi akun, dan penugasan mitra lapangan kegiatan sensus dan survei BPS se-Indonesia.',
                'proses_bisnis' => "1. Calon mitra mengakses portal mitra.bps.go.id/beranda.\n2. Melakukan registrasi, melengkapi profil, dan memilih seleksi survei yang dibuka.\n3. BPS melakukan kurasi dan mengumumkan mitra yang lolos penugasan lapangan.",
                'order' => 10,
            ],

            // ==========================================
            // KELOMPOK 4: LAYANAN INTERNAL PEGAWAI BPS
            // ==========================================
            [
                'name' => 'SITRALIS',
                'slug' => 'sitralis',
                'full_name' => 'Sistem Informasi Kepegawaian, Administrasi dan Link Kegiatan Statistik (SITRALIS)',
                'pj' => 'Tim IPDS',
                'category_id' => $catInternal->id,
                'type' => 'internal',
                'sub_group' => null,
                'link' => 'https://bpskolut.gitbook.io/sitralis/inovasi',
                'guide_link' => 'https://bpskolut.gitbook.io/sitralis/inovasi',
                'status' => 'active',
                'badge_color' => '#4f46e5', // Indigo
                'icon_style' => 'administration',
                'icon_image' => 'images/apps/sitralis.png',
                'latar_belakang' => 'Optimalisasi integrasi layanan kepegawaian dan administrasi internal di lingkungan BPS Kabupaten Kolaka Utara. SITRALIS hadir sebagai single portal untuk mengorganisasi seluruh link dan dokumentasi kegiatan statistik agar mudah diakses serta mempermudah monitoring KJK, kenaikan pangkat, dan kenaikan gaji berkala.',
                'proses_bisnis' => "1. Pengelolaan Dokumen Kepegawaian & monitoring berkala.\n2. Manajemen Tautan kegiatan statistik per tim (Sosial, Ekonomi, Produksi, Neraca, IPDS).\n3. Akses terpusat bagi seluruh pegawai.",
                'order' => 11,
            ],
            [
                'name' => 'SIMONSKU',
                'slug' => 'simonsku',
                'full_name' => 'Sistem Monitoring Survei Kolaka Utara',
                'pj' => 'Galang',
                'category_id' => $catInternal->id,
                'type' => 'internal',
                'sub_group' => null,
                'link' => 'https://latsar-galang.gitbook.io/dashboard-simons-ku',
                'guide_link' => 'https://latsar-galang.gitbook.io/dashboard-simons-ku',
                'status' => 'active',
                'badge_color' => '#0891b2', // Cyan
                'icon_style' => 'monitoring',
                'icon_image' => 'images/apps/simonsku.png',
                'latar_belakang' => 'Platform berbasis web untuk menghimpun, mengintegrasikan, serta memantau seluruh jadwal, sampel responden, beban kerja, dan penugasan petugas survei secara terpusat agar mencegah tumpang tindih jadwal dan duplikasi kunjungan responden.',
                'proses_bisnis' => "1. Koordinasi dengan tim fungsional (Distribusi, Produksi, Sosial, Nerwilis).\n2. Kompilasi database jadwal dan sampel.\n3. Integrasi kalender survei terpadu dan dashboard monitoring progres harian.",
                'order' => 12,
            ],
            [
                'name' => 'SITARA',
                'slug' => 'sitara',
                'full_name' => 'Dashboard SAKIP: Sistem Akuntabilitas Kinerja BPS Kabupaten Kolaka Utara (SITARA)',
                'pj' => 'Devira',
                'category_id' => $catInternal->id,
                'type' => 'internal',
                'sub_group' => null,
                'link' => 'https://www.sitara-kolut.site/',
                'guide_link' => 'https://drive.google.com/file/d/14vOwVREk1CNgq8ox0yeuNOvDmivDFXlQ/view?usp=drive_link',
                'status' => 'active',
                'badge_color' => '#ea580c', // Orange
                'icon_style' => 'sakip_performance',
                'icon_image' => 'images/apps/sitara.png',
                'latar_belakang' => 'Dashboard pemantauan Akuntabilitas Kinerja (SAKIP) BPS Kabupaten Kolaka Utara untuk mencegah keterlambatan pelaporan capaian kinerja triwulanan dan mengintegrasikan seluruh data perencanaan, evaluasi, serta bukti dukung capaian kinerja IKU.',
                'proses_bisnis' => "1. Menu data akuntabilitas, dokumen PK, Renstra, dan Laporan Kinerja.\n2. Direktori penanggung jawab IKU.\n3. Monitoring triwulanan bukti dukung capaian kinerja dan tindak lanjut rekomendasi.",
                'order' => 13,
            ],
            [
                'name' => 'INTAN RAKU',
                'slug' => 'intan-raku',
                'full_name' => 'Integrasi Kegiatan Neraca BPS Kabupaten Kolaka Utara (INTAN-RAKU)',
                'pj' => 'Winda',
                'category_id' => $catInternal->id,
                'type' => 'internal',
                'sub_group' => null,
                'link' => 'https://www.intan-raku.site/',
                'guide_link' => null,
                'status' => 'active',
                'badge_color' => '#7c3aed', // Purple
                'icon_style' => 'economy_pdrb',
                'icon_image' => 'images/apps/intan-raku.png',
                'latar_belakang' => 'Wadah terintegrasi untuk menyimpan dan mengelola data dasar penghitungan Produk Domestik Regional Bruto (PDRB) Kolaka Utara. Sistem ini dilengkapi generate fenomena otomatis untuk mendukung analisis PDRB triwulanan yang berhasil meraih Juara 1 se-Sulawesi Tenggara.',
                'proses_bisnis' => "1. Penginputan data dasar survei/sensus oleh penanggung jawab kegiatan.\n2. Verifikasi, monitoring, dan konfirmasi anomali data oleh tim Nerwilis.\n3. Analisis fenomena ekonomi dan kalkulasi angka PDRB terstruktur.",
                'order' => 14,
            ],
            [
                'name' => 'LKE SUSENAS',
                'slug' => 'lke-susenas',
                'full_name' => 'Dashboard Monitoring Pendataan Susenas BPS Kabupaten Kolaka Utara',
                'pj' => 'Asma',
                'category_id' => $catInternal->id,
                'type' => 'internal',
                'sub_group' => null,
                'link' => 'http://s.bps.go.id/7408_DashboardPendataanSusenas0326',
                'guide_link' => null,
                'status' => 'active',
                'badge_color' => '#e11d48', // Rose
                'icon_style' => 'survey_checklist',
                'icon_image' => null,
                'latar_belakang' => 'Sistem monitoring progres pencacahan dan pemeriksaan dokumen Susenas secara real-time untuk memitigasi risiko keterlambatan lapangan serta memantau kualitas rekapitulasi jumlah komoditas rumah tangga.',
                'proses_bisnis' => "1. Pendataan di lapangan oleh petugas.\n2. Pelaporan bertahap melalui form monitoring dan rekapitulasi jumlah komoditas.\n3. Penyajian pivot table dashboard progres pemeriksaan dan penerimaan dokumen.",
                'order' => 15,
            ],
            [
                'name' => 'SEKAR',
                'slug' => 'sekar',
                'full_name' => 'Sensus Ekonomi Kolaka Utara Akurat dan Reliabel (SEKAR)',
                'pj' => 'Ninis',
                'category_id' => $catInternal->id,
                'type' => 'internal',
                'sub_group' => null,
                'link' => 'http://s.bps.go.id/7408_DashboardPendataanSE2026',
                'guide_link' => null,
                'status' => 'active',
                'badge_color' => '#16a34a', // Green
                'icon_style' => 'census_economy',
                'icon_image' => null,
                'latar_belakang' => 'Dashboard pemantauan Sensus Ekonomi yang mengintegrasikan data FASIH-SM (prelist awal + assignment baru), memetakan capaian harian per petugas dan per SLS, serta memantau status draft dan open secara akurat.',
                'proses_bisnis' => "1. Pengambilan data rekap status FASIH-SM (draft, open, submitted, approved).\n2. Perhitungan rasio capaian riil per wilayah/petugas.\n3. Visualisasi dashboard dan penentuan langkah percepatan pendataan lapangan.",
                'order' => 16,
            ],
            [
                'name' => 'Si Peta - SPJ',
                'slug' => 'si-peta-spj',
                'full_name' => 'Sistem Alur & Monitoring Pembayaran SPJ Keuangan BPS',
                'pj' => 'Hidayatullah',
                'category_id' => $catInternal->id,
                'type' => 'internal',
                'sub_group' => null,
                'link' => '#',
                'guide_link' => null,
                'status' => 'active',
                'badge_color' => '#d97706', // Amber
                'icon_style' => 'finance_card',
                'icon_image' => null,
                'latar_belakang' => 'Alat bantu bendahara dan tim pengelola keuangan dalam memonitoring alur pertanggungjawaban SPJ (GUP/LS/TUP) untuk memaksimalkan realisasi GUP dan mendongkrak nilai Indikator Kinerja Pelaksanaan Anggaran (IKPA).',
                'proses_bisnis' => "1. Pencatatan pengajuan SPJ kegiatan.\n2. Analisis metode pembayaran (GUP vs LS/TUP).\n3. Monitoring saldo dan mitigasi batas waktu pertanggungjawaban anggaran.",
                'order' => 17,
            ],
            [
                'name' => 'Quality Gates',
                'slug' => 'quality-gates',
                'full_name' => 'Mekanisme Penjaminan Kualitas Proses Statistik (Quality Gates BPS)',
                'pj' => 'Tim Penjamin Kualitas',
                'category_id' => $catInternal->id,
                'type' => 'internal',
                'sub_group' => null,
                'link' => '#',
                'guide_link' => null,
                'status' => 'active',
                'badge_color' => '#2563eb', // Blue
                'icon_style' => 'quality_shield',
                'icon_image' => null,
                'latar_belakang' => 'Penerapan strategi manajemen risiko dan titik kendali penjaminan kualitas pada setiap tahapan sensus dan survei untuk memastikan data yang diproduksi memenuhi enam dimensi kualitas statistik resmi.',
                'proses_bisnis' => "1. Pengendalian risiko pada setiap gate tahapan statistik.\n2. Verifikasi kesesuaian prosedur lapangan dan pengolahan.\n3. Dokumentasi pemenuhan standar kualitas sebelum rilis data.",
                'order' => 18,
            ],
        ];

        // Clean and update applications
        // First delete old 'simpel' if exists so 'simple' replaces it cleanly
        Application::where('slug', 'simpel')->delete();

        foreach ($apps as $appData) {
            Application::updateOrCreate(
                ['slug' => $appData['slug']],
                $appData
            );
        }
    }
}

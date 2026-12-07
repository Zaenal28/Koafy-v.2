<?php

namespace Database\Seeders;

use App\Models\DataBarang;
use App\Models\User;
use App\Models\VarianShadeBarang;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // =====================================================================
        // 1. SEED AKUN ADMIN (GMAIL & PASSWORD JWT)
        // Data Customer, Alamat Customer, dan Transaksi DIKOSONGKAN untuk
        // pengujian alur: Registrasi -> Login -> Isi Alamat -> Pilih Barang -> Checkout
        // =====================================================================
        User::updateOrCreate(
            ['email' => 'admin.koafy@gmail.com'],
            [
                'name' => 'Admin Koafy Official',
                'no_telpon' => '081809607187',
                'role' => 'admin',
                'password' => Hash::make('password123'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Super Admin Koafy',
                'no_telpon' => '081809607187',
                'role' => 'admin',
                'password' => Hash::make('admin123'),
            ]
        );

        // =====================================================================
        // 2. SEED KATALOG DATA BARANG & VARIAN SHADE (Agar User Bisa Memilih Barang)
        // =====================================================================
        if (DataBarang::count() === 0) {
            $products = [
                [
                    'sku' => 'KFY-LIP-001',
                    'status' => 'active',
                    'nama_barang' => 'Koafy Crystal Butterbalm Tint Duo',
                    'kategori_produk' => 'Makeup',
                    'harga_normal' => 190000,
                    'harga_promo' => 156510,
                    'stok' => 48,
                    'tanggal_masuk' => '15-08-2026',
                    'tanggal_expired' => '15-08-2029',
                    'deskripsi_barang' => 'Lip butterbalm mewah dengan hasil akhir glossy sebening kristal yang melembapkan bibir kering seharian.',
                    'kandungan_ingredients' => 'Shea Butter, Jojoba Seed Oil, Squalane, Vitamin E, Hyaluronic Filling Spheres, Peptides.',
                    'manfaat_utama' => 'Melembapkan bibir 24 jam, menyamarkan garis bibir, memberikan warna natural berkilau tanpa rasa lengket.',
                    'cara_pakai' => 'Oleskan merata pada bibir bersih. Tambahkan layer kedua untuk efek plump glossy yang lebih intens.',
                    'rekomendasi_tipe_kulit' => 'Semua Jenis Kulit & Bibir Kering / Sensitif',
                    'gambar_produk_1' => '/images/product-butterbalm-duo.jpg',
                    'gambar_produk_2' => '/images/product-velvet-lip.jpg',
                    'gambar_produk_3' => '/images/product-multibalm-trio.jpg',
                    'gambar_produk_4' => '/images/product-pink-cream.jpg',
                    'shades' => [
                        ['nama_shade' => '01 Rosewood Dew', 'kode_warna' => '#C95B73', 'gambar_produk' => '/images/product-butterbalm-duo.jpg'],
                        ['nama_shade' => '02 Mauve Petal', 'kode_warna' => '#A64D69', 'gambar_produk' => '/images/product-velvet-lip.jpg'],
                        ['nama_shade' => '03 Peach Nectar', 'kode_warna' => '#E57C73', 'gambar_produk' => '/images/product-multibalm-trio.jpg'],
                    ],
                ],
                [
                    'sku' => 'KFY-SKN-002',
                    'status' => 'active',
                    'nama_barang' => 'HSK Secret Pink Radiance Barrier Cream 50ml',
                    'kategori_produk' => 'Skincare',
                    'harga_normal' => 235000,
                    'harga_promo' => 185000,
                    'stok' => 35,
                    'tanggal_masuk' => '01-09-2026',
                    'tanggal_expired' => '01-09-2029',
                    'deskripsi_barang' => 'Krim pelembap pencerah wajah dengan tekstur water-gel ringan yang memperkuat skin barrier di iklim tropis.',
                    'kandungan_ingredients' => '5X Ceramide, Niacinamide 5%, French Rose Water, Centella Asiatica, Panthenol.',
                    'manfaat_utama' => 'Mencerahkan kulit kusam, mengunci kelembapan hingga 72 jam, meredakan kemerahan dan iritasi ringan.',
                    'cara_pakai' => 'Ambil secukupnya dan ratakan ke seluruh wajah serta leher pada pagi dan malam hari setelah serum.',
                    'rekomendasi_tipe_kulit' => 'Kulit Normal, Kering, Kombinasi & Kusam',
                    'gambar_produk_1' => '/images/product-pink-cream.jpg',
                    'gambar_produk_2' => '/images/product-butterbalm-duo.jpg',
                    'gambar_produk_3' => '/images/product-velvet-lip.jpg',
                    'gambar_produk_4' => '/images/product-multibalm-trio.jpg',
                    'shades' => [],
                ],
                [
                    'sku' => 'KFY-MKP-003',
                    'status' => 'active',
                    'nama_barang' => 'Koafy Velvet Lip & Cheek Multi Balm Trio',
                    'kategori_produk' => 'Makeup',
                    'harga_normal' => 255000,
                    'harga_promo' => 210000,
                    'stok' => 28,
                    'tanggal_masuk' => '10-10-2026',
                    'tanggal_expired' => '10-10-2029',
                    'deskripsi_barang' => 'Multi-balm praktis 3-in-1 untuk kelopak mata, pipi, dan bibir dengan hasil soft-focus velvet matte.',
                    'kandungan_ingredients' => 'Camellia Japonica Oil, Rosehip Oil, Micro-Velvet Powder, Tocopherol (Vitamin E).',
                    'manfaat_utama' => 'Pigmentasi tinggi yang mudah di-blend dengan jari, tahan keringat seharian, tidak menyumbat pori.',
                    'cara_pakai' => 'Tap perlahan menggunakan ujung jari atau kuas pada pipi dan bibir, lalu baurkan hingga menyatu alami.',
                    'rekomendasi_tipe_kulit' => 'Semua Jenis Kulit (Termasuk Berminyak & Acne-Prone)',
                    'gambar_produk_1' => '/images/product-multibalm-trio.jpg',
                    'gambar_produk_2' => '/images/product-velvet-lip.jpg',
                    'gambar_produk_3' => '/images/product-butterbalm-duo.jpg',
                    'gambar_produk_4' => '/images/product-pink-cream.jpg',
                    'shades' => [
                        ['nama_shade' => '01 Berry Flush', 'kode_warna' => '#B83B5E', 'gambar_produk' => '/images/product-multibalm-trio.jpg'],
                        ['nama_shade' => '02 Coral Breeze', 'kode_warna' => '#EA7362', 'gambar_produk' => '/images/product-velvet-lip.jpg'],
                    ],
                ],
                [
                    'sku' => 'KFY-MKP-004',
                    'status' => 'active',
                    'nama_barang' => 'Koafy Velvet Lip & Precision Brush Set',
                    'kategori_produk' => 'Makeup',
                    'harga_normal' => 215000,
                    'harga_promo' => 175000,
                    'stok' => 42,
                    'tanggal_masuk' => '20-10-2026',
                    'tanggal_expired' => '20-10-2029',
                    'deskripsi_barang' => 'Paket lip cream velvet lembut dilengkapi lip brush presisi untuk gradasi ombre ala MUA profesional.',
                    'kandungan_ingredients' => 'Argan Oil, Macadamia Oil, Velvet Silicone Elastomer, Hyaluronic Acid.',
                    'manfaat_utama' => 'Transfer-proof, ringan seperti tidak memakai lipstik, menutup warna bibir gelap dalam 1x pulasan.',
                    'cara_pakai' => 'Aplikasikan di bagian tengah bibir lalu ratakan ke tepi menggunakan precision lip brush.',
                    'rekomendasi_tipe_kulit' => 'Semua Jenis Kulit',
                    'gambar_produk_1' => '/images/product-velvet-lip.jpg',
                    'gambar_produk_2' => '/images/product-butterbalm-duo.jpg',
                    'gambar_produk_3' => '/images/product-multibalm-trio.jpg',
                    'gambar_produk_4' => '/images/product-pink-cream.jpg',
                    'shades' => [
                        ['nama_shade' => '01 Rosewood Matte', 'kode_warna' => '#A8425B', 'gambar_produk' => '/images/product-velvet-lip.jpg'],
                        ['nama_shade' => '02 Terracotta Chic', 'kode_warna' => '#B85442', 'gambar_produk' => '/images/product-butterbalm-duo.jpg'],
                    ],
                ],
            ];

            foreach ($products as $pData) {
                $shades = $pData['shades'] ?? [];
                unset($pData['shades']);
                $barang = DataBarang::create($pData);

                foreach ($shades as $sh) {
                    VarianShadeBarang::create([
                        'id_barang' => $barang->id,
                        'nama_shade' => $sh['nama_shade'],
                        'kode_warna' => $sh['kode_warna'],
                        'gambar_produk' => $sh['gambar_produk'],
                    ]);
                }
            }
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Pelanggan;
use App\Models\Produk;
use App\Models\User;
use App\Services\CheckoutService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // --- Akun uji (satu per role) ---
        User::factory()->admin()->create([
            'name' => 'Marchel Ardhiansyah',
            'username' => 'Marchel',
            'email' => 'admin@tokolokal.test',
            'password' => 'Ardhiansyah737',
        ]);

        $akunPelanggan = User::factory()->create([
            'name' => 'Pelanggan Uji',
            'username' => 'pelanggan',
            'email' => 'pelanggan@tokolokal.test',
        ]);
        Pelanggan::factory()->create(['user_id' => $akunPelanggan->id]);

        // --- 9 pelanggan tambahan (total 10 pelanggan) ---
        Pelanggan::factory()->count(9)->create();

        // --- 6 kategori dan 24 produk UMKM asli Indonesia ---
        $katalog = [
            'Makanan Ringan' => [
                'deskripsi' => 'Camilan tradisional dan keripik olahan pelaku UMKM lokal.',
                'produk' => [
                    ['Keripik Singkong Balado 200g', 'Keripik singkong renyah dengan bumbu balado cabai merah asli tanpa pengawet.', 15000, 45],
                    ['Basreng Pedas Daun Jeruk 250g', 'Bakso goreng krispi dengan taburan cabai bubuk dan irisan daun jeruk segar.', 18000, 60],
                    ['Kue Bangkit Santan Kampung 300g', 'Kue kering tradisional berbahan tepung tapioka dan santan kelapa pilihan yang lumer di mulut.', 28000, 30],
                    ['Keripik Tempe Sagu Renyah 180g', 'Tempe kedelai lokal diiris tipis dan digoreng dengan tepung sagu berbumbu bawang ketumbar.', 16000, 50],
                ],
            ],
            'Minuman' => [
                'deskripsi' => 'Minuman seduh, kopi nusantara, dan jamu kemasan UMKM.',
                'produk' => [
                    ['Kopi Arabika Gayo Bubuk 200g', 'Biji kopi arabika dataran tinggi Aceh Gayo sangrai medium dengan aroma cokelat dan rempah.', 55000, 28],
                    ['Jahe Merah Gula Aren Instan 250g', 'Minuman serbuk jahe merah hangat dipadukan dengan gula aren murni, praktis diseduh air panas.', 32000, 40],
                    ['Teh Hijau Melati Pekalongan 100g', 'Daun teh hijau pilihan dengan wangi bunga melati alami, cocok dinikmati pagi atau sore hari.', 22000, 35],
                    ['Wedang Uwuh Komplit (Isi 10 Sachet)', 'Racikan rempah kayu secang, jahe, cengkeh, kapulaga, dan gula batu khas Yogyakarta.', 30000, 42],
                ],
            ],
            'Kerajinan Tangan' => [
                'deskripsi' => 'Produk anyaman, batik, dan kriya buatan pengrajin lokal.',
                'produk' => [
                    ['Tas Anyaman Pandan Natural', 'Tas selempang dari daun pandan kering yang dianyam rapi oleh pengrajin Tasikmalaya.', 85000, 18],
                    ['Tempat Tisu Bambu Ukir', 'Wadah tisu meja berbahan bambu apus finishing vernis halus dengan motif anyam klasik.', 45000, 25],
                    ['Dompet Kartu Kulit Sapi Asli', 'Dompet slim isi 6 slot kartu dari kulit sapi pull-up dengan jahitan tangan yang kuat.', 95000, 20],
                    ['Tatakan Gelas Kayu Jati (Set 4 Pcs)', 'Tatakan gelas bulat berbahan kayu jati perhutani tahan panas dan dilapisi minyak alami.', 38000, 32],
                ],
            ],
            'Fashion' => [
                'deskripsi' => 'Pakaian, kain batik, dan aksesori sandang karya UMKM.',
                'produk' => [
                    ['Kemeja Batik Cap Motif Parang', 'Kemeja lengan pendek katun primisima adem dengan motif batik cap parang klasik.', 145000, 22],
                    ['Syal Tenun Ikat Troso Jepara', 'Syal tenun ATBM motif etnik Nusantara dengan rumbai rapi, nyaman dipakai harian.', 75000, 26],
                    ['Kaos Katun Combed Sablon Budaya', 'Kaos katun combed 24s warna hitam dengan sablon plastisol ilustrasi wayang modern.', 89000, 40],
                    ['Peci Rajut Halus Nusantara', 'Peci rajut benang katun elastis yang sejuk dan nyaman dipakai untuk ibadah maupun harian.', 25000, 55],
                ],
            ],
            'Pertanian' => [
                'deskripsi' => 'Hasil tani segar, beras lokal, madu, dan rempah petani.',
                'produk' => [
                    ['Madu Hutan Multiflora 350ml', 'Madu mentah murni hasil panen petani hutan lebah liar tanpa campuran pemanis tambahan.', 78000, 30],
                    ['Beras Merah Organik Cianjur 2kg', 'Beras merah pulen bebas pestisida kaya serat, cocok untuk menu makan sehat keluarga.', 42000, 50],
                    ['Gula Kelapa Semut Organik 500g', 'Pemanis alami berbentuk butiran halus dari nira kelapa pilihan dengan indeks glikemik rendah.', 26000, 48],
                    ['Lada Putih Bubuk Bangka 100g', 'Lada putih Muntok asli digiling halus dengan aroma pedas khas untuk masakan rumahan.', 24000, 36],
                ],
            ],
            'Kosmetik Alami' => [
                'deskripsi' => 'Perawatan kulit dan tubuh berbahan alami dari UMKM lokal.',
                'produk' => [
                    ['Sabun Mandi Serai & Minyak Kelapa 90g', 'Sabun batang handmade dari minyak kelapa murni dan minyak atsiri serai yang menyegarkan.', 20000, 50],
                    ['Lulur Bengkoang Rempah 150g', 'Lulur tradisional ekstrak bengkoang dan temu giring untuk membantu mengangkat sel kulit mati.', 27000, 38],
                    ['Minyak Kemiri Bakar Penumbuh Rambut 100ml', 'Minyak kemiri murni diproses tradisional untuk menutrisi akar rambut agar tampak lebih tebal.', 35000, 34],
                    ['Lip Balm Beeswax & Madu 10g', 'Pelembap bibir berbahan lilin lebah alami, minyak zaitun, dan madu untuk bibir kering.', 23000, 44],
                ],
            ],
        ];

        foreach ($katalog as $namaKategori => $data) {
            $kat = Kategori::create([
                'nama' => $namaKategori,
                'slug' => Str::slug($namaKategori),
                'deskripsi' => $data['deskripsi'],
            ]);

            foreach ($data['produk'] as [$namaProduk, $deskripsi, $harga, $stok]) {
                $slug = Str::slug($namaProduk);
                $fotoPath = null;
                $sumberFoto = database_path("seeders/produk_images/{$slug}.png");

                if (is_file($sumberFoto)) {
                    $fotoPath = "produk/{$slug}.png";
                    Storage::disk('public')->put($fotoPath, file_get_contents($sumberFoto));
                }

                Produk::create([
                    'kategori_id' => $kat->id,
                    'nama' => $namaProduk,
                    'slug' => $slug,
                    'deskripsi' => $deskripsi,
                    'harga' => $harga,
                    'stok' => $stok,
                    'foto' => $fotoPath,
                    'aktif' => true,
                ]);
            }
        }

        // --- 10 pesanan contoh (satu per pelanggan) lewat service checkout (stok & total dihitung server) ---
        $checkout = app(CheckoutService::class);
        foreach (Pelanggan::query()->inRandomOrder()->take(10)->get() as $pelanggan) {
            $items = Produk::query()->inRandomOrder()->take(rand(1, 3))->get()
                ->map(fn ($p) => ['produk_id' => $p->id, 'jumlah' => rand(1, 2)])
                ->all();

            $checkout->checkout($pelanggan, $items, $pelanggan->alamat ?? 'Jl. Puspitek Raya No. 10, Tangerang Selatan', null);
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\BusinessSetting;
use App\Models\Category;
use App\Models\Gallery;
use App\Models\JournalEntry;
use App\Models\JournalEntryLine;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductSubmission;
use App\Models\Snack;
use App\Models\Testimonial;
use App\Models\User;
use App\Models\WorkerTask;
use App\Models\WorkerTaskLog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Users
        $admin = User::create([
            'name' => 'Bu Endang (Admin)',
            'email' => 'admin@syhandmade.com',
            'phone' => '085866824857',
            'password' => Hash::make('AdminSY#2026!'),
            'role' => 'admin',
            'email_verified_at' => now(),
            'is_active' => true,
        ]);

        $worker1 = User::create([
            'name' => 'Dhanurendra Nareswara',
            'email' => 'dhanurendra@syhandmade.com',
            'phone' => '085866824857',
            'password' => Hash::make('WorkerSY#2026!'),
            'role' => 'worker',
            'email_verified_at' => now(),
            'is_active' => true,
        ]);

        $worker2 = User::create([
            'name' => 'Octaviana Yuliarta',
            'email' => 'octaviana@syhandmade.com',
            'phone' => '085866824857',
            'password' => Hash::make('WorkerSY#2026!'),
            'role' => 'worker',
            'email_verified_at' => now(),
            'is_active' => true,
        ]);

        // 2. Business Settings
        $settings = [
            'business_name' => 'SY Handmade & Snack Catering',
            'business_owner' => 'Bu Endang',
            'business_phone' => '085866824857',
            'business_email' => 'halo@syhandmade.com',
            'business_address' => 'Jl. Lamper Mijen No.334a, Lamper Tengah, Kec. Semarang Sel., Kota Semarang, Jawa Tengah 50248',
            'business_hours' => 'Menerima Pesanan 24 Jam',
            'order_rules_catering' => 'Maksimal Hari Order catering H-3',
            'order_rules_souvenir' => 'Maksimal Hari Order Souvenir dibicarakan lanjut oleh bu Endang',
            'pickup_instructions' => 'Pesanan diambil langsung di Rumah Produksi Bu Endang (SY Handmade), Jl. Lamper Mijen No.334a, Lamper Tengah, Kec. Semarang Sel., Kota Semarang. Menerima Pesanan 24 Jam. Ketentuan: Order catering maksimal H-3, order souvenir dibicarakan lebih lanjut bersama Bu Endang. Harap menunjukkan nomor pesanan atau bukti konfirmasi saat pengambilan.',
            'bank_name' => 'BCA',
            'bank_account_number' => '2520972989',
            'bank_account_holder' => 'Endang Sri Yuliastuti',
            'min_lead_time_days' => '3',
        ];

        foreach ($settings as $key => $val) {
            BusinessSetting::set($key, $val);
        }

        // 3. Categories
        $catRajut1 = Category::create([
            'name' => 'Boneka',
            'slug' => 'boneka',
            'type' => 'handmade',
            'description' => 'Koleksi aneka boneka rajut amigurumi lucu, empuk, dan unik karya tangan Bu Endang.'
        ]);

        $catRajut2 = Category::create([
            'name' => 'Souvenir Aksesoris & Gantungan Kunci',
            'slug' => 'souvenir-aksesoris-gantungan-kunci',
            'type' => 'handmade',
            'description' => 'Aneka buket bunga rajut, gantungan kunci rajut buah, cover tisu 3D, dan souvenir acara berkesan.'
        ]);

        $catRajut3 = Category::create([
            'name' => 'Tas & Dompet',
            'slug' => 'tas-dan-dompet',
            'type' => 'handmade',
            'description' => 'Tas selempang HP, clutch pouch, tote bag etnik chevron, dan dompet sekat rajutan berkualitas.'
        ]);

        $catSnack1 = Category::create([
            'name' => 'Gorengan Tradisional Gurih',
            'slug' => 'gorengan-tradisional-gurih',
            'type' => 'snack',
            'description' => 'Aneka cemilan gurih renyah: risoles rogout, pastel sayur telur, tahu bakso.'
        ]);

        $catSnack2 = Category::create([
            'name' => 'Kue Basah & Manis',
            'slug' => 'kue-basah-dan-manis',
            'type' => 'snack',
            'description' => 'Kue tradisional basah khas nusantara: lemper bakar, bolu kukus, dadar gulung pandan.'
        ]);

        $catSnack3 = Category::create([
            'name' => 'Pastry & Bakery Mini',
            'slug' => 'pastry-dan-bakery-mini',
            'type' => 'snack',
            'description' => 'Kue sus vla vanilla, pie buah mini, dan brownies potong lezat.'
        ]);

        // 4. Products (Handmade - Foto Asli Bu Endang Tanpa Harga / Made-to-Order)
        $realHandmades = [
            // Kategori: Boneka (catRajut1)
            [
                'category_id' => $catRajut1->id,
                'name' => 'Boneka Rajut Amigurumi Gajah Biru',
                'slug' => 'boneka-rajut-amigurumi-gajah-biru',
                'description' => 'Boneka gajah rajut amigurumi handmade dengan benang chenille wol empuk warna biru kombinasi baby blue. Jahitan rapat, tekstur sangat lembut, cocok untuk pajangan kamar, kado spesial, maupun mainan anak yang aman.',
                'estimated_price' => 0,
                'estimated_days' => 5,
                'is_available' => true,
                'is_active' => true,
                'photo_path' => 'uploads/products/boneka-gajah-biru.png',
                'variation_options' => [
                    'colors' => ['Biru Navy & Sky', 'Pink Pastel & Putih', 'Abu-Abu & Putih', 'Kuning Mustard'],
                    'sizes' => ['Tinggi ~22 cm (Standar)', 'Tinggi ~30 cm (Besar)'],
                ],
                'created_by' => $admin->id,
            ],
            [
                'category_id' => $catRajut1->id,
                'name' => 'Boneka Rajut Kura-Kura Amigurumi (Induk & Anak)',
                'slug' => 'boneka-rajut-kura-kura-amigurumi-induk-dan-anak',
                'description' => 'Sepasang boneka kura-kura rajut amigurumi yang terdiri dari kura-kura induk warna pink fuchsia cerah dengan motif cangkang garis putih, didampingi bayi kura-kura mini hijau tua. Sangat menggemaskan untuk hadiah anak atau koleksi meja kerja.',
                'estimated_price' => 0,
                'estimated_days' => 4,
                'is_available' => true,
                'is_active' => true,
                'photo_path' => 'uploads/products/boneka-kura-kura.png',
                'variation_options' => [
                    'colors' => ['Pink & Hijau (Original)', 'Biru Toska & Mint', 'Ungu Lilac & Putih'],
                    'sizes' => ['Induk ~18 cm + Anak ~6 cm'],
                ],
                'created_by' => $admin->id,
            ],
            [
                'category_id' => $catRajut1->id,
                'name' => 'Boneka Gurita Mini Rajut Amigurumi Gantungan',
                'slug' => 'boneka-gurita-mini-rajut-amigurumi-gantungan',
                'description' => 'Boneka rajut gurita mini dengan ekspresi lucu bermata hitam dan tentakel mungil bergelombang. Dibuat dari benang katun lembut berkualitas tinggi, dapat difungsikan sebagai boneka genggam pereda stres maupun gantungan kunci tas.',
                'estimated_price' => 0,
                'estimated_days' => 2,
                'is_available' => true,
                'is_active' => true,
                'photo_path' => 'uploads/products/boneka-gurita-merah.png',
                'variation_options' => [
                    'colors' => ['Merah Cerah', 'Baby Pink', 'Sky Blue', 'Kuning Lemon', 'Ungu Pastel'],
                    'sizes' => ['Mini (~8 cm)'],
                ],
                'created_by' => $admin->id,
            ],

            // Kategori: Souvenir Aksesoris & Gantungan Kunci (catRajut2)
            [
                'category_id' => $catRajut2->id,
                'name' => 'Buket Bunga Mawar Rajut Hadiah Wisuda & Souvenir',
                'slug' => 'buket-bunga-mawar-rajut-hadiah-wisuda-dan-souvenir',
                'description' => 'Buket bunga rajut tangan eksklusif berisi mawar merah mekar dengan aksen kelopak putih renda wol tebal dan pembungkus rajut merah muda berhias pita merah. Tahan selamanya tanpa layu, pilihan sempurna untuk wisuda, ulang tahun, dan anniversary.',
                'estimated_price' => 0,
                'estimated_days' => 4,
                'is_available' => true,
                'is_active' => true,
                'photo_path' => 'uploads/products/buket-mawar-merah.png',
                'variation_options' => [
                    'colors' => ['Merah & Pink (Klasik)', 'Biru Pastel & Putih', 'Ungu Lavender & Pink', 'Kuning Matahari & Putih'],
                    'sizes' => ['Buket Sedang (Isi 5 Mawar)', 'Buket Besar (Isi 9 Mawar)'],
                ],
                'created_by' => $admin->id,
            ],
            [
                'category_id' => $catRajut2->id,
                'name' => 'Gantungan Kunci Rajut Buah Strawberry Merah',
                'slug' => 'gantungan-kunci-rajut-buah-strawberry-merah',
                'description' => 'Gantungan kunci rajutan bentuk buah stroberi merah merona lengkap dengan kelopak daun hijau dan bunga putih mini di atasnya. Disertai ring gantungan kuat, sangat cocok untuk souvenir pernikahan, pesta, maupun gantungan kunci motor/tas.',
                'estimated_price' => 0,
                'estimated_days' => 2,
                'is_available' => true,
                'is_active' => true,
                'photo_path' => 'uploads/products/gantungan-strawberry.png',
                'variation_options' => [
                    'colors' => ['Merah Stroberi', 'Pink Pastel', 'Ungu Berry'],
                    'sizes' => ['Standar (~6 cm)'],
                ],
                'created_by' => $admin->id,
            ],
            [
                'category_id' => $catRajut2->id,
                'name' => 'Gantungan Kunci Rajut Buah Blueberry Ungu',
                'slug' => 'gantungan-kunci-rajut-buah-blueberry-ungu',
                'description' => 'Gantungan kunci rajut bentuk buah blueberry ungu tua imut dengan detail tekstur bundar dan daun hijau segar. Dilengkapi rantai gantungan kokoh untuk kunci rumah, dompet koin, atau zipper ransel Anda.',
                'estimated_price' => 0,
                'estimated_days' => 2,
                'is_available' => true,
                'is_active' => true,
                'photo_path' => 'uploads/products/gantungan-blueberry.png',
                'variation_options' => [
                    'colors' => ['Ungu Blueberry', 'Biru Dongker', 'Burgundy'],
                    'sizes' => ['Standar (~6 cm)'],
                ],
                'created_by' => $admin->id,
            ],
            [
                'category_id' => $catRajut2->id,
                'name' => 'Tanaman Hias Rajut Pohon Jeruk Mini Pot',
                'slug' => 'tanaman-hias-rajut-pohon-jeruk-mini-pot',
                'description' => 'Hiasan meja rajutan berupa pot bunga mini berisi pohon jeruk mungil berbuah lebat warna oranye cerah dengan daun hijau rimbun dan tanah rajut cokelat. Memberikan nuansa segar, estetik, dan ceria di meja tamu atau meja kantor tanpa perlu disiram.',
                'estimated_price' => 0,
                'estimated_days' => 3,
                'is_available' => true,
                'is_active' => true,
                'photo_path' => 'uploads/products/pohon-jeruk-pot.jpg',
                'variation_options' => [
                    'colors' => ['Pot Cokelat Buah Oranye', 'Pot Putih Buah Kuning Lemon', 'Pot Krem Buah Strawberry'],
                    'sizes' => ['Tinggi ~14 cm (Mini Pot)'],
                ],
                'created_by' => $admin->id,
            ],
            [
                'category_id' => $catRajut2->id,
                'name' => 'Cover Kotak Tisu Rajut Motif Buah & Sayur 3D',
                'slug' => 'cover-kotak-tisu-rajut-motif-buah-dan-sayur-3d',
                'description' => 'Sarung kotak tisu rajutan premium dengan dasar warna kuning cerah berhiaskan ornamen rajut 3D aneka buah dan sayur seperti wortel, labu, jeruk, dan terong. Menghadirkan keceriaan dan kehangatan khas buatan tangan di ruang tamu atau ruang makan keluarga.',
                'estimated_price' => 0,
                'estimated_days' => 4,
                'is_available' => true,
                'is_active' => true,
                'photo_path' => 'uploads/products/cover-tisu-buah-sayur.jpg',
                'variation_options' => [
                    'colors' => ['Kuning Cerah Variasi Buah Sayur', 'Krem Beige Variasi Bunga', 'Hijau Mint Variasi Tanaman'],
                    'sizes' => ['Standar Kotak Tisu Persegi Panjang (24x12x8 cm)'],
                ],
                'created_by' => $admin->id,
            ],
            [
                'category_id' => $catRajut2->id,
                'name' => 'Cover Kotak Tisu Rajut Bunga Mekar 3D Hijau',
                'slug' => 'cover-kotak-tisu-rajut-bunga-mekar-3d-hijau',
                'description' => 'Cover kotak tisu rajut manual bertekstur tebal warna hijau pastel dengan taburan bunga rajut aneka warna (oranye, kuning, merah muda) yang timbul menawan. Bagian lubang tisu rapi dan memudahkan pengambilan lembaran tisu.',
                'estimated_price' => 0,
                'estimated_days' => 4,
                'is_available' => true,
                'is_active' => true,
                'photo_path' => 'uploads/products/cover-tisu-bunga-hijau.jpg',
                'variation_options' => [
                    'colors' => ['Hijau Pastel Tabur Bunga', 'Biru Muda Tabur Bunga', 'Abu-Abu Tabur Bunga'],
                    'sizes' => ['Standar Kotak Tisu Persegi Panjang (24x12x8 cm)'],
                ],
                'created_by' => $admin->id,
            ],

            // Kategori: Tas & Dompet (catRajut3)
            [
                'category_id' => $catRajut3->id,
                'name' => 'Tas Selempang HP Rajut Cokelat Moka',
                'slug' => 'tas-selempang-hp-rajut-cokelat-moka',
                'description' => 'Tas rajut selempang vertikal khusus handphone dan barang esensial berbahan rajutan tebal warna cokelat moka bertekstur anyaman rapi. Dilengkapi tali panjang rajut senada dan kancing pengaman, praktis untuk jalan santai dan hangout.',
                'estimated_price' => 0,
                'estimated_days' => 3,
                'is_available' => true,
                'is_active' => true,
                'photo_path' => 'uploads/products/tas-hp-cokelat.jpg',
                'variation_options' => [
                    'colors' => ['Cokelat Moka', 'Hitam Elegan', 'Krem Sand', 'Sage Green'],
                    'sizes' => ['Ukuran HP Standar (11x18 cm)', 'Ukuran HP Besar Plus (13x20 cm)'],
                ],
                'created_by' => $admin->id,
            ],
            [
                'category_id' => $catRajut3->id,
                'name' => 'Dompet Panjang Rajut Zipper Kombinasi Etnik',
                'slug' => 'dompet-panjang-rajut-zipper-kombinasi-etnik',
                'description' => 'Dompet panjang rajut dengan kombinasi warna oranye terakota, cokelat, dan broken white bermotif zig-zag etnik. Dilengkapi resleting halus dan furing dalam berkapasitas luas untuk menyimpan uang kertas, kartu, dan dokumen penting.',
                'estimated_price' => 0,
                'estimated_days' => 4,
                'is_available' => true,
                'is_active' => true,
                'photo_path' => 'uploads/products/dompet-etnik-zipper.jpg',
                'variation_options' => [
                    'colors' => ['Terakota & Cokelat', 'Navy & Abu-Abu', 'Maroon & Khaki'],
                    'sizes' => ['Panjang (20x10 cm)'],
                ],
                'created_by' => $admin->id,
            ],
            [
                'category_id' => $catRajut3->id,
                'name' => 'Clutch Pouch Rajut Maroon Elegan dengan Tali Tangan',
                'slug' => 'clutch-pouch-rajut-maroon-elegan-dengan-tali-tangan',
                'description' => 'Clutch pesta atau dompet kosmetik rajut warna merah maroon mewah dengan rajutan anyaman padat, resleting emas berkualitas, dan handle tali pergelangan tangan rajut yang nyaman digenggam saat menghadiri undangan acara.',
                'estimated_price' => 0,
                'estimated_days' => 3,
                'is_available' => true,
                'is_active' => true,
                'photo_path' => 'uploads/products/clutch-maroon-pouch.jpg',
                'variation_options' => [
                    'colors' => ['Merah Maroon', 'Hitam Klasik', 'Navy Sapphire', 'Hijau Emerald'],
                    'sizes' => ['Medium (22x13 cm)'],
                ],
                'created_by' => $admin->id,
            ],
            [
                'category_id' => $catRajut3->id,
                'name' => 'Tas Dompet Rajut Ungu Tekstur Timbul Tali Selempang',
                'slug' => 'tas-dompet-rajut-ungu-tekstur-timbul-tali-selempang',
                'description' => 'Tas selempang multifungsi sekaligus dompet rajut berwarna ungu lilac anggun dengan motif jahitan timbul (textured stitch) yang berkarakter kuat. Dilengkapi tali rantai selempang rajut panjang dan penutup kancing magnetis.',
                'estimated_price' => 0,
                'estimated_days' => 4,
                'is_available' => true,
                'is_active' => true,
                'photo_path' => 'uploads/products/tas-dompet-ungu.jpg',
                'variation_options' => [
                    'colors' => ['Ungu Lilac', 'Dusty Rose', 'Sky Blue', 'Kuning Mustard'],
                    'sizes' => ['Dimensi 19x14 cm'],
                ],
                'created_by' => $admin->id,
            ],
            [
                'category_id' => $catRajut3->id,
                'name' => 'Dompet Kartu & Uang Rajut Emas Merah Bersekat',
                'slug' => 'dompet-kartu-dan-uang-rajut-emas-merah-bersekat',
                'description' => 'Dompet rajut tangan eksklusif motif lipat dengan kombinasi warna merah marun dan benang berkilau emas mewah. Bagian dalam memiliki sekat untuk menyimpan kartu debit/identitas dan uang tunai secara tertata rapi.',
                'estimated_price' => 0,
                'estimated_days' => 3,
                'is_available' => true,
                'is_active' => true,
                'photo_path' => 'uploads/products/dompet-sekat-emas-merah.jpg',
                'variation_options' => [
                    'colors' => ['Merah & Emas Etnik', 'Navy & Silver', 'Cokelat Klasik'],
                    'sizes' => ['Ukuran Lipat (13x10 cm)'],
                ],
                'created_by' => $admin->id,
            ],
            [
                'category_id' => $catRajut3->id,
                'name' => 'Tas Jinjing Rajut Motif Etnik Chevron Tali Kulit',
                'slug' => 'tas-jinjing-rajut-motif-etnik-chevron-tali-kulit',
                'description' => 'Tas jinjing rajut (tote bag) berdesain modern dengan pola chevron gelombang perpaduan warna navy, toska, putih, dan abu-abu. Anyaman sangat kuat, kokoh, berkapasitas besar, dan dilengkapi handle tali kulit sintetis yang nyaman di pundak.',
                'estimated_price' => 0,
                'estimated_days' => 7,
                'is_available' => true,
                'is_active' => true,
                'photo_path' => 'uploads/products/tas-tote-chevron.jpg',
                'variation_options' => [
                    'colors' => ['Chevron Biru Toska & Navy', 'Chevron Monokrom Hitam Putih', 'Chevron Earthtone Cokelat'],
                    'sizes' => ['Medium (32x26 cm)', 'Large (38x32 cm)'],
                ],
                'created_by' => $admin->id,
            ],
        ];

        $p1 = null;
        foreach ($realHandmades as $idx => $itemData) {
            $createdProd = Product::create($itemData);
            if ($idx === 0) {
                $p1 = $createdProd;
            }
        }

        // 5. Snacks (Snack Catering - Foto Asli Bu Endang)
        $realSnacks = [
            [
                'category_id' => $catSnack1->id,
                'name' => 'Risoles Rogout Ayam Sayur',
                'slug' => 'risoles-rogout-ayam-sayur',
                'description' => 'Risoles gurih bertekstur kulit lembut dengan balutan tepung panir emas renyah, berisi rogout ayam suwir lembut, potongan wortel, seledri, dan bumbu rempah gurih khas Bu Endang. Disajikan dengan cabe rawit hijau segar.',
                'estimated_price' => 0,
                'min_quantity' => 20,
                'is_available' => true,
                'is_active' => true,
                'photo_path' => 'uploads/snacks/risoles-rogout.jpg',
                'created_by' => $admin->id,
            ],
            [
                'category_id' => $catSnack2->id,
                'name' => 'Kue Ku Merah & Nagasari Tradisional',
                'slug' => 'kue-ku-merah-dan-nagasari-tradisional',
                'description' => 'Kombinasi kue basah tradisional klasik untuk hantaran dan perayaan: Kue Ku merah berbentuk kura-kura dengan kulit ketan kenyal isi pasta kacang hijau manis pandan, dipadu nagasari pisang berbungkus daun pisang yang harum legit.',
                'estimated_price' => 0,
                'min_quantity' => 20,
                'is_available' => true,
                'is_active' => true,
                'photo_path' => 'uploads/snacks/kue-ku-nagasari.jpg',
                'created_by' => $admin->id,
            ],
            [
                'category_id' => $catSnack1->id,
                'name' => 'Tahu Bakso Goreng Gurih',
                'slug' => 'tahu-bakso-goreng-gurih',
                'description' => 'Tahu pong goreng berkulit cokelat keemasan dengan isian adonan bakso daging sapi yang padat, gurih, dan kenyal berbumbu rempah alami. Sangat cocok untuk suguhan arisan, rapat, dan hajatan keluarga.',
                'estimated_price' => 0,
                'min_quantity' => 20,
                'is_available' => true,
                'is_active' => true,
                'photo_path' => 'uploads/snacks/tahu-bakso-goreng.jpg',
                'created_by' => $admin->id,
            ],
            [
                'category_id' => $catSnack1->id,
                'name' => 'Trio Camilan Kering (Rambak, Usus Krispi & Sumpia)',
                'slug' => 'trio-camilan-kering-rambak-usus-sumpia',
                'description' => 'Pilihan 3 macam camilan kering renyah gurih favorit: Kerupuk Rambak renyah mekar gurih, Keripik Usus ayam berbumbu renyah tanpa bau amis, dan Sumpia mini gulung isi abon udang gurih renyah tahan lama.',
                'estimated_price' => 0,
                'min_quantity' => 5,
                'is_available' => true,
                'is_active' => true,
                'photo_path' => 'uploads/snacks/trio-camilan-kering.jpg',
                'created_by' => $admin->id,
            ],
            [
                'category_id' => $catSnack3->id,
                'name' => 'Kue Balok Brownies Coklat Lumer',
                'slug' => 'kue-balok-brownies-coklat-lumer',
                'description' => 'Kue balok coklat khas dengan tekstur lembut empuk di bagian luar dan sensasi coklat leleh lumer di bagian tengahnya. Dikemas rapi dan higienis dalam wadah mika satuan yang elegan.',
                'estimated_price' => 0,
                'min_quantity' => 15,
                'is_available' => true,
                'is_active' => true,
                'photo_path' => 'uploads/snacks/kue-balok-lumer.jpg',
                'created_by' => $admin->id,
            ],
            [
                'category_id' => $catSnack2->id,
                'name' => 'Paket Aneka Kue Basah & Snack Box Acara',
                'slug' => 'paket-aneka-kue-basah-dan-snack-box-acara',
                'description' => 'Paket kombinasi snack box catering lengkap yang memadukan aneka macam kue basah dan gorengan pilihan (lemper bakar daun pisang, bolu kukus mekar warna-warni, kue balok lumer, dan pastel/risoles) untuk kebutuhan acara rapat, seminar, arisan, maupun syukuran.',
                'estimated_price' => 0,
                'min_quantity' => 20,
                'is_available' => true,
                'is_active' => true,
                'photo_path' => 'uploads/snacks/paket-snack-box.jpg',
                'created_by' => $admin->id,
            ],
            [
                'category_id' => $catSnack2->id,
                'name' => 'Katalog Menu Snack Box Bu Endang (SY Snack)',
                'slug' => 'katalog-menu-snack-box-bu-endang-sy-snack',
                'description' => 'Sajian katalog lengkap layanan snack box catering Bu Endang (SY Snack) dengan puluhan variasi menu kue basah tradisional, jajanan pasar higienis, dan snack gurih yang dapat disesuaikan dengan anggaran acara Anda.',
                'estimated_price' => 0,
                'min_quantity' => 20,
                'is_available' => true,
                'is_active' => true,
                'photo_path' => 'uploads/snacks/katalog-sy-snack.jpg',
                'created_by' => $admin->id,
            ],
            [
                'category_id' => $catSnack2->id,
                'name' => 'Jajanan Pasar Tradisional Premium',
                'slug' => 'jajanan-pasar-tradisional-premium',
                'description' => 'Koleksi jajanan pasar premium legendaris khas resep keluarga: Klepon pandan gula merah, Nagasari bunga pisang, Risol mayo keju, Onde-onde wijen kacang hijau, Lapis red velvet kukus, dan Kue Ku merah kenyal.',
                'estimated_price' => 0,
                'min_quantity' => 20,
                'is_available' => true,
                'is_active' => true,
                'photo_path' => 'uploads/snacks/jajanan-pasar-premium.jpg',
                'created_by' => $admin->id,
            ],
            [
                'category_id' => $catSnack3->id,
                'name' => 'Roti Pizza Mini Sosis Keju (Del Monte)',
                'slug' => 'roti-pizza-mini-sosis-keju-del-monte',
                'description' => 'Roti pizza mini empuk dan lembut dengan topping sosis sapi pilihan, taburan keju parut gurih, dan saus tomat Del Monte asli dalam sachet higienis. Pilihan snack modern favorit anak-anak maupun dewasa.',
                'estimated_price' => 0,
                'min_quantity' => 15,
                'is_available' => true,
                'is_active' => true,
                'photo_path' => 'uploads/snacks/pizza-mini-sosis.jpg',
                'created_by' => $admin->id,
            ],
            [
                'category_id' => $catSnack1->id,
                'name' => 'Pesanan Khusus Tahu Bakso Semarang (Catering 100 Pcs)',
                'slug' => 'pesanan-khusus-tahu-bakso-semarang-catering-100-pcs',
                'description' => 'Layanan paket pesanan partai besar tahu bakso khas Semarang (100 pcs atau lebih) yang diproduksi segar dadakan untuk hajatan pernikahan, selamatan, reuni, maupun acara kantor besar. Lengkap dengan cabe rawit hijau.',
                'estimated_price' => 0,
                'min_quantity' => 50,
                'is_available' => true,
                'is_active' => true,
                'photo_path' => 'uploads/snacks/pesanan-tahu-bakso-100.jpg',
                'created_by' => $admin->id,
            ],
            [
                'category_id' => $catSnack3->id,
                'name' => 'Paket Hampers Kue Kering Lebaran (Nastar & Kastengel)',
                'slug' => 'paket-hampers-kue-kering-lebaran-nastar-dan-kastengel',
                'description' => 'Paket bingkisan hampers hari raya eksklusif berisi toples nastar nanas lembut lumer dan toples kastengel keju edam renyah, dikemas dalam gift box dan tas hantaran tematik Idul Fitri yang cantik dan mewah.',
                'estimated_price' => 0,
                'min_quantity' => 2,
                'is_available' => true,
                'is_active' => true,
                'photo_path' => 'uploads/snacks/hampers-kue-kering.jpg',
                'created_by' => $admin->id,
            ],
            [
                'category_id' => $catSnack3->id,
                'name' => 'Kastengel Keju Edam & Nastar Toples Tabung',
                'slug' => 'kastengel-keju-edam-dan-nastar-toples-tabung',
                'description' => 'Kue kering toples tabung kedap udara dengan variasi Kastengel keju edam gurih renyah melimpah dan Nastar mentega lembut isi selai nanas murni. Cocok untuk suguhan meja tamu hari raya dan camilan istimewa keluarga.',
                'estimated_price' => 0,
                'min_quantity' => 2,
                'is_available' => true,
                'is_active' => true,
                'photo_path' => 'uploads/snacks/kastengel-nastar-toples.jpg',
                'created_by' => $admin->id,
            ],
            [
                'category_id' => $catSnack3->id,
                'name' => 'Nastar Keju Spesial Wisman (Happiness in a Box)',
                'slug' => 'nastar-keju-spesial-wisman-happiness-in-a-box',
                'description' => 'Nastar butter spesial beraroma wangi mentega harum dan lembut lumer di mulut, dengan isian selai nanas manis segar asli tanpa pemanis buatan, dihias parutan keju keemasan dalam toples cantik "Happiness in a Box".',
                'estimated_price' => 0,
                'min_quantity' => 2,
                'is_available' => true,
                'is_active' => true,
                'photo_path' => 'uploads/snacks/nastar-keju-spesial.jpg',
                'created_by' => $admin->id,
            ],
            [
                'category_id' => $catSnack2->id,
                'name' => 'Kue Klepon Pandan Kelapa Parut Gurih',
                'slug' => 'kue-klepon-pandan-kelapa-parut-gurih',
                'description' => 'Kue klepon tradisional khas Jawa berbahan tepung ketan wangi pandan alami yang kenyal lembut, berisi lelehan gula kelapa merah murni yang lumer pecah di mulut, diselimuti parutan kelapa muda kukus gurih.',
                'estimated_price' => 0,
                'min_quantity' => 20,
                'is_available' => true,
                'is_active' => true,
                'photo_path' => 'uploads/snacks/klepon-pandan.jpg',
                'created_by' => $admin->id,
            ],
            [
                'category_id' => $catSnack2->id,
                'name' => 'Dadar Gulung Pandan Unti Kelapa Manis',
                'slug' => 'dadar-gulung-pandan-unti-kelapa-manis',
                'description' => 'Dadar gulung kulit hijau pandan alami yang lembut berpori, berisi adonan unti kelapa parut masak gula merah manis legit dengan aroma daun pandan wangi. Dikemas per satuan dengan hiasan daun pandan yang rapi dan higienis.',
                'estimated_price' => 0,
                'min_quantity' => 20,
                'is_available' => true,
                'is_active' => true,
                'photo_path' => 'uploads/snacks/dadar-gulung-pandan.jpg',
                'created_by' => $admin->id,
            ],
        ];

        foreach ($realSnacks as $snackItem) {
            Snack::create($snackItem);
        }

        // 6. Chart of Accounts (COA)
        $accounts = [
            // Assets (1xxx)
            ['code' => '1001', 'name' => 'Kas Tunai Rumah Produksi', 'type' => 'asset', 'description' => 'Uang tunai kas kecil di tangan Bu Endang'],
            ['code' => '1002', 'name' => 'Bank BCA - Operasional', 'type' => 'asset', 'description' => 'Rekening BCA untuk transfer masuk dan pembayaran'],
            ['code' => '1003', 'name' => 'Persediaan Benang & Bahan Rajut', 'type' => 'asset', 'description' => 'Stok benang katun, rajut, aksesoris, dan resleting'],
            ['code' => '1004', 'name' => 'Persediaan Bahan Baku Snack', 'type' => 'asset', 'description' => 'Stok tepung, daging ayam, sayuran, telur, bumbu'],
            ['code' => '1005', 'name' => 'Peralatan Produksi & Dapur', 'type' => 'asset', 'description' => 'Wajan, mixer, kompor, jarum hakpen rajut, etalase'],

            // Liabilities (2xxx)
            ['code' => '2001', 'name' => 'Utang Usaha Pemasok Bahan', 'type' => 'liability', 'description' => 'Kewajiban pembayaran bahan baku yang belum lunas'],
            ['code' => '2002', 'name' => 'Uang Muka Pesanan Pelanggan', 'type' => 'liability', 'description' => 'DP pesanan sebelum barang diserahkan'],

            // Equity (3xxx)
            ['code' => '3001', 'name' => 'Modal Usaha Bu Endang', 'type' => 'equity', 'description' => 'Modal awal pendirian usaha SY Handmade'],
            ['code' => '3002', 'name' => 'Prive Bu Endang', 'type' => 'equity', 'description' => 'Penarikan modal untuk keperluan pribadi pemilik'],

            // Revenue (4xxx)
            ['code' => '4001', 'name' => 'Pendapatan Kerajinan Handmade', 'type' => 'revenue', 'description' => 'Penjualan tas, pakaian, pouch, dan rajutan'],
            ['code' => '4002', 'name' => 'Pendapatan Layanan Snack Catering', 'type' => 'revenue', 'description' => 'Penjualan aneka snack box arisan, rapat, dan hajatan'],

            // Expenses (5xxx)
            ['code' => '5001', 'name' => 'Biaya Benang & Bahan Rajut Terpakai', 'type' => 'expense', 'description' => 'Pemakaian benang dan aksesoris kerajinan'],
            ['code' => '5002', 'name' => 'Biaya Bahan Baku Snack & Kue', 'type' => 'expense', 'description' => 'Bahan pangan habis pakai untuk pesanan catering'],
            ['code' => '5003', 'name' => 'Biaya Kotak Kemasan & Plastik', 'type' => 'expense', 'description' => 'Dus snack box, kantong mika, tali rami, stiker logo'],
            ['code' => '5004', 'name' => 'Biaya Upah Pekerja Produksi', 'type' => 'expense', 'description' => 'Upah borongan pengerjaan rajut dan pembuatan kue'],
            ['code' => '5005', 'name' => 'Biaya Listrik, Gas & Operasional', 'type' => 'expense', 'description' => 'Gas elpiji dapur, listrik, kuota internet usaha'],
        ];

        foreach ($accounts as $acc) {
            Account::create($acc);
        }

        // 7. Testimonials
        Testimonial::create([
            'order_id' => null,
            'customer_name' => 'Ibu Ratna Hendrawan',
            'event_type' => 'Arisan Rutin Warga',
            'content' => 'Pesan 60 pcs risoles dan lemper bakar Bu Endang untuk arisan RT kemarin, semua ibu-ibu memuji rasanya! Lembut, gurih, dan isinya banyak. Sangat memuaskan!',
            'rating' => 5,
            'is_featured' => true,
            'is_approved' => true,
        ]);

        Testimonial::create([
            'order_id' => null,
            'customer_name' => 'Dian Sastrowardoyo (Semarang)',
            'event_type' => 'Kado Ulang Tahun Sahabat',
            'content' => 'Tote bag rajut bohemian dari SY Handmade rapi sekali rajutannya! Benangnya halus dan kuat. Sahabat saya senang sekali menerima kadonya. Terima kasih Bu Endang!',
            'rating' => 5,
            'is_featured' => true,
            'is_approved' => true,
        ]);

        Testimonial::create([
            'order_id' => null,
            'customer_name' => 'Bpk. Ahmad Fauzi',
            'event_type' => 'Rapat Koordinasi Kantor',
            'content' => 'Snack catering Bu Endang selalu jadi andalan kantor kami. Tepat waktu pas diambil, packing higienis dan rasanya khas buatan rumah yang otentik lezat.',
            'rating' => 5,
            'is_featured' => true,
            'is_approved' => true,
        ]);
    }
}

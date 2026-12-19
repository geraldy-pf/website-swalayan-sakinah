<?php

namespace App\Support;

class CatalogData
{
    public static function quickActions(): array
    {
        return [
            [
                'icon' => 'basket',
                'title' => 'Semua Produk',
                'subtitle' => 'Lengkap kebutuhan harian',
                'href' => route('products.index'),
            ],
            [
                'icon' => 'grid',
                'title' => 'Kategori Belanja',
                'subtitle' => 'Cari sesuai kebutuhan',
                'href' => route('home') . '#kategori',
            ],
            [
                'icon' => 'percent',
                'title' => 'Promo Hari Ini',
                'subtitle' => 'Inspirasi belanja hemat',
                'href' => route('promos.index'),
            ],
            [
                'icon' => 'phone',
                'title' => 'Hubungi Toko',
                'subtitle' => 'Kami siap membantu',
                'href' => route('home') . '#kontak',
            ],
        ];
    }

    public static function categories(): array
    {
        return [
            [
                'slug' => 'sembako',
                'title' => 'Sembako & Kebutuhan Dapur',
                'short_label' => 'Sembako',
                'subtitle' => 'Beras, minyak, gula & bumbu',
                'icon' => 'basket',
                'image' => 'images/prod-rice.jpg',
                'bg' => '#f5f2eb',
                'filter' => 'sembako',
            ],
            [
                'slug' => 'buah-sayur',
                'title' => 'Buah & Sayuran',
                'short_label' => 'Buah & Sayuran',
                'subtitle' => 'Segar untuk setiap hari',
                'icon' => 'leaf',
                'image' => 'images/cat-produce.svg',
                'bg' => '#1e2c1e',
                'filter' => 'buah-sayur',
            ],
            [
                'slug' => 'frozen-food',
                'title' => 'Frozen Food',
                'short_label' => 'Frozen Food',
                'subtitle' => 'Praktis, lezat & siap masak',
                'icon' => 'cube',
                'image' => 'images/prod-chicken.svg',
                'bg' => '#ebf0f2',
                'filter' => 'frozen-food',
            ],
            [
                'slug' => 'susu',
                'title' => 'Susu & Produk Olahan',
                'short_label' => 'Susu',
                'subtitle' => 'Pilihan bergizi untuk keluarga',
                'icon' => 'milk',
                'image' => 'images/prod-milk.jpg',
                'bg' => '#f2efe7',
                'filter' => 'susu',
            ],
            [
                'slug' => 'ibu-bayi',
                'title' => 'Ibu, Bayi & Anak',
                'short_label' => 'Ibu, Bayi & Anak',
                'subtitle' => 'Kebutuhan si kecil & keluarga',
                'icon' => 'heart',
                'image' => 'images/prod-honey.svg',
                'bg' => '#f3f2ee',
                'filter' => 'ibu-bayi',
            ],
            [
                'slug' => 'perawatan',
                'title' => 'Perawatan Diri',
                'short_label' => 'Perawatan Diri',
                'subtitle' => 'Rawat diri, lebih percaya diri',
                'icon' => 'heart',
                'image' => 'images/prod-tissue.jpg',
                'bg' => '#eef1e4',
                'filter' => 'perawatan',
            ],
            [
                'slug' => 'perlengkapan-rumah',
                'title' => 'Perlengkapan Rumah',
                'short_label' => 'Perlengkapan Rumah',
                'subtitle' => 'Rumah bersih, keluarga nyaman',
                'icon' => 'home',
                'image' => 'images/store-aisle.jpg',
                'bg' => '#ebeae6',
                'filter' => 'semua',
            ],
            [
                'slug' => 'makanan-camilan',
                'title' => 'Makanan & Camilan',
                'short_label' => 'Makanan & Camilan',
                'subtitle' => 'Teman santai & berbagi',
                'icon' => 'basket',
                'image' => 'images/healthy-bowl.jpg',
                'bg' => '#2b2c27',
                'filter' => 'semua',
            ],
        ];
    }

    public static function products(): array
    {
        return [
            [
                'id' => 1,
                'slug' => 'beras-premium',
                'sku' => 'SKN-0001',
                'name' => 'Beras Premium',
                'brand' => 'Pilihan Keluarga',
                'brand_slug' => 'pilihan-keluarga',
                'unit' => '5 kg',
                'meta' => 'Pilihan Keluarga · 5 kg',
                'category' => 'sembako',
                'category_label' => 'Sembako',
                'category_title' => 'Sembako & Kebutuhan Dapur',
                'price' => 67900,
                'original_price' => 74900,
                'discount_badge' => 'Hemat 9%',
                'discount_percent' => 9,
                'badge_tone' => 'amber',
                'is_promo' => true,
                'image' => 'images/prod-rice.jpg',
                'description' => 'Pilihan kebutuhan sehari-hari untuk melengkapi belanja keluarga Anda. Pulen, bersih, dan cocok untuk sajian keluarga setiap hari.',
            ],
            [
                'id' => 2,
                'slug' => 'minyak-goreng',
                'sku' => 'SKN-0002',
                'name' => 'Minyak Goreng',
                'brand' => 'Dapur Sakinah',
                'brand_slug' => 'dapur-sakinah',
                'unit' => '1 liter',
                'meta' => 'Dapur Sakinah · 1 liter',
                'category' => 'sembako',
                'category_label' => 'Sembako',
                'category_title' => 'Sembako & Kebutuhan Dapur',
                'price' => 18900,
                'original_price' => 21900,
                'discount_badge' => 'Hemat 14%',
                'discount_percent' => 14,
                'badge_tone' => 'orange',
                'is_promo' => true,
                'image' => 'images/prod-oil.jpg',
                'description' => 'Minyak goreng jernih pilihan dapur keluarga, praktis untuk memasak dan menggoreng lebih renyah setiap hari.',
            ],
            [
                'id' => 3,
                'slug' => 'susu-uht-full-cream',
                'sku' => 'SKN-0003',
                'name' => 'Susu UHT Full Cream',
                'brand' => 'Daily Milk',
                'brand_slug' => 'daily-milk',
                'unit' => '1 liter',
                'meta' => 'Daily Milk · 1 liter',
                'category' => 'susu',
                'category_label' => 'Susu',
                'category_title' => 'Susu & Produk Olahan',
                'price' => 19500,
                'original_price' => 21900,
                'discount_badge' => 'Hemat 11%',
                'discount_percent' => 11,
                'badge_tone' => 'amber',
                'is_promo' => true,
                'image' => 'images/prod-milk.jpg',
                'description' => 'Susu UHT full cream bergizi dengan rasa gurih alami untuk sarapan maupun pelengkap resep keluarga.',
            ],
            [
                'id' => 4,
                'slug' => 'telur-ayam-pilihan',
                'sku' => 'SKN-0004',
                'name' => 'Telur Ayam Pilihan',
                'brand' => 'Segar Lokal',
                'brand_slug' => 'segar-lokal',
                'unit' => '6 butir',
                'meta' => 'Segar Lokal · 6 butir',
                'category' => 'sembako',
                'category_label' => 'Sembako',
                'category_title' => 'Sembako & Kebutuhan Dapur',
                'price' => 18000,
                'original_price' => null,
                'discount_badge' => null,
                'discount_percent' => 0,
                'badge_tone' => null,
                'is_promo' => false,
                'image' => 'images/prod-eggs.jpg',
                'description' => 'Telur ayam segar pilihan dari peternak lokal sekitar Wagir, bersih dan siap olah untuk menu harian.',
            ],
            [
                'id' => 5,
                'slug' => 'apel-merah-segar',
                'sku' => 'SKN-0005',
                'name' => 'Apel Merah Segar',
                'brand' => 'Kebun Pilihan',
                'brand_slug' => 'kebun-pilihan',
                'unit' => '1 kg',
                'meta' => 'Kebun Pilihan · 1 kg',
                'category' => 'buah-sayur',
                'category_label' => 'Buah & Sayuran',
                'category_title' => 'Buah & Sayuran',
                'price' => 32900,
                'original_price' => 38000,
                'discount_badge' => 'Hemat 13%',
                'discount_percent' => 13,
                'badge_tone' => 'orange',
                'is_promo' => true,
                'image' => 'images/prod-apples.svg',
                'description' => 'Buah apel merah renyah dan manis alami, pilihan segar untuk camilan sehat seluruh anggota keluarga.',
            ],
            [
                'id' => 6,
                'slug' => 'daging-ayam-potong',
                'sku' => 'SKN-0006',
                'name' => 'Daging Ayam Potong',
                'brand' => 'Segar Lokal',
                'brand_slug' => 'segar-lokal',
                'unit' => '500 gram',
                'meta' => 'Segar Lokal · 500 gram',
                'category' => 'frozen-food',
                'category_label' => 'Frozen Food',
                'category_title' => 'Frozen Food',
                'price' => 32500,
                'original_price' => null,
                'discount_badge' => null,
                'discount_percent' => 0,
                'badge_tone' => null,
                'is_promo' => false,
                'image' => 'images/prod-chicken.svg',
                'description' => 'Daging ayam potong segar dan halal, dikemas higienis untuk menjaga kualitas dan kesegarannya.',
            ],
            [
                'id' => 7,
                'slug' => 'sari-buah-jeruk',
                'sku' => 'SKN-0007',
                'name' => 'Sari Buah Jeruk',
                'brand' => 'Daily Fresh',
                'brand_slug' => 'daily-fresh',
                'unit' => '1 liter',
                'meta' => 'Daily Fresh · 1 liter',
                'category' => 'susu',
                'category_label' => 'Susu',
                'category_title' => 'Susu & Produk Olahan',
                'price' => 21900,
                'original_price' => 24900,
                'discount_badge' => 'Hemat 12%',
                'discount_percent' => 12,
                'badge_tone' => 'amber',
                'is_promo' => true,
                'image' => 'images/prod-juice.svg',
                'description' => 'Minuman sari buah jeruk segar kaya vitamin C untuk menemani waktu santai keluarga.',
            ],
            [
                'id' => 8,
                'slug' => 'tisu-wajah-lembut',
                'sku' => 'SKN-0008',
                'name' => 'Tisu Wajah Lembut',
                'brand' => 'Rumah Nyaman',
                'brand_slug' => 'rumah-nyaman',
                'unit' => '200 lembar',
                'meta' => 'Rumah Nyaman · 200 lembar',
                'category' => 'perawatan',
                'category_label' => 'Perawatan Diri',
                'category_title' => 'Perawatan Diri',
                'price' => 14500,
                'original_price' => null,
                'discount_badge' => null,
                'discount_percent' => 0,
                'badge_tone' => null,
                'is_promo' => false,
                'image' => 'images/prod-tissue.jpg',
                'description' => 'Tisu wajah lembut dua lapis yang kuat dan nyaman di kulit, praktis untuk rumah maupun kendaraan.',
            ],
            [
                'id' => 9,
                'slug' => 'stroberi-segar',
                'sku' => 'SKN-0009',
                'name' => 'Stroberi Segar',
                'brand' => 'Kebun Pilihan',
                'brand_slug' => 'kebun-pilihan',
                'unit' => '250 gram',
                'meta' => 'Kebun Pilihan · 250 gram',
                'category' => 'buah-sayur',
                'category_label' => 'Buah & Sayuran',
                'category_title' => 'Buah & Sayuran',
                'price' => 28000,
                'original_price' => null,
                'discount_badge' => null,
                'discount_percent' => 0,
                'badge_tone' => null,
                'is_promo' => false,
                'image' => 'images/prod-strawberry.svg',
                'description' => 'Stroberi segar pilihan dengan rasa manis asam yang pas untuk jus, salad buah, dan topping kue.',
            ],
            [
                'id' => 10,
                'slug' => 'gula-pasir-kristal',
                'sku' => 'SKN-0010',
                'name' => 'Gula Pasir Kristal',
                'brand' => 'Dapur Sakinah',
                'brand_slug' => 'dapur-sakinah',
                'unit' => '1 kg',
                'meta' => 'Dapur Sakinah · 1 kg',
                'category' => 'sembako',
                'category_label' => 'Sembako',
                'category_title' => 'Sembako & Kebutuhan Dapur',
                'price' => 16500,
                'original_price' => 18500,
                'discount_badge' => 'Hemat 11%',
                'discount_percent' => 11,
                'badge_tone' => 'amber',
                'is_promo' => true,
                'image' => 'images/prod-sugar.svg',
                'description' => 'Gula pasir kristal putih higienis dan manis alami untuk kebutuhan minuman dan masakan rumah tangga.',
            ],
            [
                'id' => 11,
                'slug' => 'keju-cheddar-blok',
                'sku' => 'SKN-0011',
                'name' => 'Keju Cheddar Blok',
                'brand' => 'Daily Milk',
                'brand_slug' => 'daily-milk',
                'unit' => '165 gram',
                'meta' => 'Daily Milk · 165 gram',
                'category' => 'susu',
                'category_label' => 'Susu',
                'category_title' => 'Susu & Produk Olahan',
                'price' => 22000,
                'original_price' => null,
                'discount_badge' => null,
                'discount_percent' => 0,
                'badge_tone' => null,
                'is_promo' => false,
                'image' => 'images/prod-cheese.svg',
                'description' => 'Keju cheddar blok gurih dan mudah diparut untuk roti panggang, kue, dan aneka camilan keluarga.',
            ],
            [
                'id' => 12,
                'slug' => 'nugget-ayam-renyah',
                'sku' => 'SKN-0012',
                'name' => 'Nugget Ayam Renyah',
                'brand' => 'Pilihan Keluarga',
                'brand_slug' => 'pilihan-keluarga',
                'unit' => '500 gram',
                'meta' => 'Pilihan Keluarga · 500 gram',
                'category' => 'frozen-food',
                'category_label' => 'Frozen Food',
                'category_title' => 'Frozen Food',
                'price' => 34900,
                'original_price' => 39900,
                'discount_badge' => 'Hemat 13%',
                'discount_percent' => 13,
                'badge_tone' => 'orange',
                'is_promo' => true,
                'image' => 'images/prod-nugget.svg',
                'description' => 'Nugget daging ayam pilihan berbalut tepung renyah, praktis digoreng kapan saja untuk lauk maupun bekal anak.',
            ],
            [
                'id' => 13,
                'slug' => 'madu-hutan-murni',
                'sku' => 'SKN-0013',
                'name' => 'Madu Hutan Murni',
                'brand' => 'Pilihan Keluarga',
                'brand_slug' => 'pilihan-keluarga',
                'unit' => '350 ml',
                'meta' => 'Pilihan Keluarga · 350 ml',
                'category' => 'sembako',
                'category_label' => 'Sembako',
                'category_title' => 'Sembako & Kebutuhan Dapur',
                'price' => 45000,
                'original_price' => 52000,
                'discount_badge' => 'Hemat 13%',
                'discount_percent' => 13,
                'badge_tone' => 'amber',
                'is_promo' => true,
                'image' => 'images/prod-honey.svg',
                'description' => 'Madu murni kemasan botol kaca higienis untuk menjaga daya tahan tubuh keluarga setiap hari.',
            ],
            [
                'id' => 14,
                'slug' => 'paket-sayur-sop-segar',
                'sku' => 'SKN-0014',
                'name' => 'Paket Sayur Sop Segar',
                'brand' => 'Kebun Pilihan',
                'brand_slug' => 'kebun-pilihan',
                'unit' => '500 gram',
                'meta' => 'Kebun Pilihan · 500 gram',
                'category' => 'buah-sayur',
                'category_label' => 'Buah & Sayuran',
                'category_title' => 'Buah & Sayuran',
                'price' => 15500,
                'original_price' => 18000,
                'discount_badge' => 'Hemat 14%',
                'discount_percent' => 14,
                'badge_tone' => 'orange',
                'is_promo' => true,
                'image' => 'images/cat-produce.svg',
                'description' => 'Paket sayuran segar lengkap berisi wortel, kentang, buncis, dan tomat siap masak untuk hidangan keluarga.',
            ],
            [
                'id' => 15,
                'slug' => 'salad-sayur-siap-saji',
                'sku' => 'SKN-0015',
                'name' => 'Salad Sayur Siap Saji',
                'brand' => 'Daily Fresh',
                'brand_slug' => 'daily-fresh',
                'unit' => '300 gram',
                'meta' => 'Daily Fresh · 300 gram',
                'category' => 'buah-sayur',
                'category_label' => 'Buah & Sayuran',
                'category_title' => 'Buah & Sayuran',
                'price' => 24500,
                'original_price' => null,
                'discount_badge' => null,
                'discount_percent' => 0,
                'badge_tone' => null,
                'is_promo' => false,
                'image' => 'images/healthy-bowl.jpg',
                'description' => 'Campuran selada segar, tomat ceri, alpukat, dan sayuran renyah yang praktis untuk menu sehat harian.',
            ],
            [
                'id' => 16,
                'slug' => 'beras-pandan-wangi',
                'sku' => 'SKN-0016',
                'name' => 'Beras Pandan Wangi',
                'brand' => 'Dapur Sakinah',
                'brand_slug' => 'dapur-sakinah',
                'unit' => '5 kg',
                'meta' => 'Dapur Sakinah · 5 kg',
                'category' => 'sembako',
                'category_label' => 'Sembako',
                'category_title' => 'Sembako & Kebutuhan Dapur',
                'price' => 72500,
                'original_price' => 79000,
                'discount_badge' => 'Hemat 8%',
                'discount_percent' => 8,
                'badge_tone' => 'amber',
                'is_promo' => true,
                'image' => 'images/prod-rice.jpg',
                'description' => 'Beras Pandan Wangi beraroma harum alami dan bertekstur pulen lembut untuk santapan spesial keluarga.',
            ],
            [
                'id' => 17,
                'slug' => 'minyak-goreng-kemasan-2l',
                'sku' => 'SKN-0017',
                'name' => 'Minyak Goreng Hemat 2L',
                'brand' => 'Dapur Sakinah',
                'brand_slug' => 'dapur-sakinah',
                'unit' => '2 liter',
                'meta' => 'Dapur Sakinah · 2 liter',
                'category' => 'sembako',
                'category_label' => 'Sembako',
                'category_title' => 'Sembako & Kebutuhan Dapur',
                'price' => 36900,
                'original_price' => 42000,
                'discount_badge' => 'Hemat 12%',
                'discount_percent' => 12,
                'badge_tone' => 'orange',
                'is_promo' => true,
                'image' => 'images/prod-oil.jpg',
                'description' => 'Kemasan hemat 2 liter minyak goreng jernih untuk stok memasak keluarga selama seminggu.',
            ],
            [
                'id' => 18,
                'slug' => 'telur-kampung-omega',
                'sku' => 'SKN-0018',
                'name' => 'Telur Kampung Omega',
                'brand' => 'Segar Lokal',
                'brand_slug' => 'segar-lokal',
                'unit' => '10 butir',
                'meta' => 'Segar Lokal · 10 butir',
                'category' => 'sembako',
                'category_label' => 'Sembako',
                'category_title' => 'Sembako & Kebutuhan Dapur',
                'price' => 29500,
                'original_price' => null,
                'discount_badge' => null,
                'discount_percent' => 0,
                'badge_tone' => null,
                'is_promo' => false,
                'image' => 'images/prod-eggs.jpg',
                'description' => 'Telur kaya nutrisi dengan kuning telur lebih pekat, cocok untuk anak-anak dan sarapan sehat.',
            ],
            [
                'id' => 19,
                'slug' => 'susu-segar-pasteurisasi',
                'sku' => 'SKN-0019',
                'name' => 'Susu Segar Pasteurisasi',
                'brand' => 'Daily Milk',
                'brand_slug' => 'daily-milk',
                'unit' => '950 ml',
                'meta' => 'Daily Milk · 950 ml',
                'category' => 'susu',
                'category_label' => 'Susu',
                'category_title' => 'Susu & Produk Olahan',
                'price' => 24000,
                'original_price' => 27500,
                'discount_badge' => 'Hemat 13%',
                'discount_percent' => 13,
                'badge_tone' => 'amber',
                'is_promo' => true,
                'image' => 'images/prod-milk.jpg',
                'description' => 'Susu sapi segar pasteurisasi dengan rasa murni dan kalsium tinggi untuk pertumbuhan keluarga.',
            ],
            [
                'id' => 20,
                'slug' => 'ayam-ungkep-beku',
                'sku' => 'SKN-0020',
                'name' => 'Ayam Ungkep Beku',
                'brand' => 'Segar Lokal',
                'brand_slug' => 'segar-lokal',
                'unit' => '700 gram',
                'meta' => 'Segar Lokal · 700 gram',
                'category' => 'frozen-food',
                'category_label' => 'Frozen Food',
                'category_title' => 'Frozen Food',
                'price' => 39500,
                'original_price' => 45000,
                'discount_badge' => 'Hemat 12%',
                'discount_percent' => 12,
                'badge_tone' => 'orange',
                'is_promo' => true,
                'image' => 'images/prod-chicken.svg',
                'description' => 'Ayam potong bumbu kuning siap goreng atau bakar, solusi praktis menu makan malam keluarga.',
            ],
            [
                'id' => 21,
                'slug' => 'tisu-dapur-serbaguna',
                'sku' => 'SKN-0021',
                'name' => 'Tisu Dapur Serbaguna',
                'brand' => 'Rumah Nyaman',
                'brand_slug' => 'rumah-nyaman',
                'unit' => '2 roll',
                'meta' => 'Rumah Nyaman · 2 roll',
                'category' => 'perawatan',
                'category_label' => 'Perawatan Diri',
                'category_title' => 'Perawatan Diri',
                'price' => 17500,
                'original_price' => null,
                'discount_badge' => null,
                'discount_percent' => 0,
                'badge_tone' => null,
                'is_promo' => false,
                'image' => 'images/prod-tissue.jpg',
                'description' => 'Tisu serbaguna berdaya serap tinggi untuk mengeringkan bahan makanan maupun menjaga kebersihan dapur.',
            ],
            [
                'id' => 22,
                'slug' => 'minuman-jeruk-murni',
                'sku' => 'SKN-0022',
                'name' => 'Minuman Jeruk Murni',
                'brand' => 'Daily Fresh',
                'brand_slug' => 'daily-fresh',
                'unit' => '500 ml',
                'meta' => 'Daily Fresh · 500 ml',
                'category' => 'susu',
                'category_label' => 'Susu',
                'category_title' => 'Susu & Produk Olahan',
                'price' => 13900,
                'original_price' => null,
                'discount_badge' => null,
                'discount_percent' => 0,
                'badge_tone' => null,
                'is_promo' => false,
                'image' => 'images/prod-juice.svg',
                'description' => 'Minuman jeruk peras tanpa pengawet tambahan, nikmat disajikan dingin.',
            ],
            [
                'id' => 23,
                'slug' => 'nugget-stik-keju',
                'sku' => 'SKN-0023',
                'name' => 'Nugget Stik Keju',
                'brand' => 'Pilihan Keluarga',
                'brand_slug' => 'pilihan-keluarga',
                'unit' => '450 gram',
                'meta' => 'Pilihan Keluarga · 450 gram',
                'category' => 'frozen-food',
                'category_label' => 'Frozen Food',
                'category_title' => 'Frozen Food',
                'price' => 36500,
                'original_price' => 41000,
                'discount_badge' => 'Hemat 11%',
                'discount_percent' => 11,
                'badge_tone' => 'amber',
                'is_promo' => true,
                'image' => 'images/prod-nugget.svg',
                'description' => 'Stik nugget ayam dengan isian keju lezat favorit si kecil, renyah di luar dan lembut di dalam.',
            ],
            [
                'id' => 24,
                'slug' => 'gula-pasir-hemat-2kg',
                'sku' => 'SKN-0024',
                'name' => 'Gula Pasir Keluarga',
                'brand' => 'Dapur Sakinah',
                'brand_slug' => 'dapur-sakinah',
                'unit' => '2 kg',
                'meta' => 'Dapur Sakinah · 2 kg',
                'category' => 'sembako',
                'category_label' => 'Sembako',
                'category_title' => 'Sembako & Kebutuhan Dapur',
                'price' => 31500,
                'original_price' => 35000,
                'discount_badge' => 'Hemat 10%',
                'discount_percent' => 10,
                'badge_tone' => 'amber',
                'is_promo' => true,
                'image' => 'images/prod-sugar.svg',
                'description' => 'Gula pasir putih kemasan keluarga 2 kg, lebih ekonomis untuk keperluan dapur dan usaha rumahan.',
            ],
        ];
    }

    public static function filterProducts(array $filters = []): array
    {
        $category = $filters['category'] ?? 'semua';
        $brand = $filters['brand'] ?? 'semua';
        $promoOnly = (bool) ($filters['promo'] ?? false);
        $query = strtolower(trim((string) ($filters['query'] ?? '')));
        $sort = $filters['sort'] ?? 'pilihan';

        $items = array_values(array_filter(self::products(), function (array $product) use ($category, $brand, $promoOnly, $query) {
            if ($category !== 'semua' && ($product['category'] ?? '') !== $category) {
                return false;
            }
            if ($brand !== 'semua' && ($product['brand_slug'] ?? '') !== $brand) {
                return false;
            }
            if ($promoOnly && empty($product['is_promo'])) {
                return false;
            }
            if ($query !== '') {
                $haystack = strtolower(
                    ($product['name'] ?? '') . ' ' .
                    ($product['meta'] ?? '') . ' ' .
                    ($product['category_label'] ?? '') . ' ' .
                    ($product['brand'] ?? '') . ' ' .
                    ($product['sku'] ?? '')
                );
                if (!str_contains($haystack, $query)) {
                    return false;
                }
            }

            return true;
        }));

        if ($sort === 'harga-terendah') {
            usort($items, fn (array $a, array $b) => ($a['price'] <=> $b['price']) ?: ($a['id'] <=> $b['id']));
        } elseif ($sort === 'harga-tertinggi') {
            usort($items, fn (array $a, array $b) => ($b['price'] <=> $a['price']) ?: ($a['id'] <=> $b['id']));
        } elseif ($sort === 'nama-az') {
            usort($items, fn (array $a, array $b) => strcmp(strtolower($a['name']), strtolower($b['name'])));
        } elseif ($sort === 'promo') {
            usort($items, fn (array $a, array $b) => (($b['discount_percent'] ?? 0) <=> ($a['discount_percent'] ?? 0)) ?: ($a['id'] <=> $b['id']));
        }

        return $items;
    }

    public static function findProductBySlug(string $slug): ?array
    {
        foreach (self::products() as $product) {
            if (($product['slug'] ?? '') === $slug) {
                return $product;
            }
        }

        return null;
    }

    public static function relatedProducts(array $product, int $limit = 4): array
    {
        $all = self::products();
        $sameCategory = [];
        $others = [];

        foreach ($all as $item) {
            if ($item['id'] === $product['id']) {
                continue;
            }
            if (($item['category'] ?? '') === ($product['category'] ?? '')) {
                $sameCategory[] = $item;
            } else {
                $others[] = $item;
            }
        }

        return array_slice(array_merge($sameCategory, $others), 0, $limit);
    }

    public static function filterCategories(): array
    {
        return [
            ['value' => 'semua', 'label' => 'Semua Kategori'],
            ['value' => 'sembako', 'label' => 'Sembako'],
            ['value' => 'buah-sayur', 'label' => 'Buah & Sayuran'],
            ['value' => 'frozen-food', 'label' => 'Frozen Food'],
            ['value' => 'susu', 'label' => 'Susu & Olahan'],
            ['value' => 'perawatan', 'label' => 'Perawatan Diri'],
        ];
    }

    public static function brands(): array
    {
        return [
            ['value' => 'semua', 'label' => 'Semua Merek'],
            ['value' => 'pilihan-keluarga', 'label' => 'Pilihan Keluarga'],
            ['value' => 'dapur-sakinah', 'label' => 'Dapur Sakinah'],
            ['value' => 'daily-milk', 'label' => 'Daily Milk'],
            ['value' => 'segar-lokal', 'label' => 'Segar Lokal'],
            ['value' => 'kebun-pilihan', 'label' => 'Kebun Pilihan'],
            ['value' => 'daily-fresh', 'label' => 'Daily Fresh'],
            ['value' => 'rumah-nyaman', 'label' => 'Rumah Nyaman'],
        ];
    }

    public static function sortOptions(): array
    {
        return [
            ['value' => 'pilihan', 'label' => 'Pilihan Sakinah'],
            ['value' => 'harga-terendah', 'label' => 'Harga Terendah'],
            ['value' => 'harga-tertinggi', 'label' => 'Harga Tertinggi'],
            ['value' => 'nama-az', 'label' => 'Nama A–Z'],
            ['value' => 'promo', 'label' => 'Diskon Terbesar'],
        ];
    }

    public static function promoCategories(): array
    {
        return [
            ['slug' => 'semua', 'label' => 'Semua Promo'],
            ['slug' => 'promo-mingguan', 'label' => 'Promo Mingguan'],
            ['slug' => 'promo-jsm', 'label' => 'Promo JSM'],
            ['slug' => 'promo-gajian', 'label' => 'Promo Gajian'],
            ['slug' => 'paket-hemat', 'label' => 'Paket Hemat'],
            ['slug' => 'tebus-murah', 'label' => 'Tebus Murah'],
            ['slug' => 'special-campaign', 'label' => 'Special Campaign'],
        ];
    }

    public static function promoSortOptions(): array
    {
        return [
            ['value' => 'segera-berakhir', 'label' => 'Segera Berakhir'],
            ['value' => 'terbaru', 'label' => 'Terbaru'],
            ['value' => 'nama-az', 'label' => 'Nama A–Z'],
        ];
    }

    public static function promos(): array
    {
        return [
            [
                'slug' => 'jumat-minggu-belanja-lebih-seru',
                'category_slug' => 'promo-jsm',
                'category_label' => 'Promo JSM',
                'tag' => 'PROMO JSM',
                'headline' => 'SEGARNYA AKHIR PEKAN!',
                'pill' => 'Hemat s/d 20%',
                'theme' => 'green',
                'image' => 'images/hero-produce.jpg',
                'meta' => 'Promo JSM · DATA CONTOH',
                'title' => 'Jumat–Minggu, Belanja Lebih Seru',
                'description' => 'Pilihan segar & kebutuhan keluarga dalam satu tempat.',
                'period' => '18 Des 2026 – 22 Des 2026',
                'status_label' => 'Aktif · Data Demo',
                'terms' => 'Data demonstrasi. Harga, periode, dan syarat bukan penawaran resmi toko. Konfirmasi informasi melalui kontak toko yang telah diverifikasi.',
                'end_order' => 1,
                'newest_order' => 2,
                'product_ids' => [1, 2, 4, 5],
            ],
            [
                'slug' => 'promo-mingguan-dapur-hemat',
                'category_slug' => 'promo-mingguan',
                'category_label' => 'Promo Mingguan',
                'tag' => 'PROMO MINGGUAN',
                'headline' => 'KEBUTUHAN DAPUR, HARGA BERSAHABAT.',
                'pill' => 'Hemat s/d 15%',
                'theme' => 'yellow',
                'image' => 'images/prod-rice.jpg',
                'meta' => 'Promo Mingguan · DATA CONTOH',
                'title' => 'Promo Mingguan: Dapur Hemat',
                'description' => 'Lengkapi kebutuhan dapur, lebih hemat untuk keluarga.',
                'period' => '16 Des 2026 – 26 Des 2026',
                'status_label' => 'Aktif · Data Demo',
                'terms' => 'Data demonstrasi. Harga, periode, dan syarat bukan penawaran resmi toko. Konfirmasi informasi melalui kontak toko yang telah diverifikasi.',
                'end_order' => 2,
                'newest_order' => 1,
                'product_ids' => [1, 2, 10, 4],
            ],
            [
                'slug' => 'paket-hemat-kebutuhan-keluarga',
                'category_slug' => 'paket-hemat',
                'category_label' => 'Paket Hemat',
                'tag' => 'PAKET HEMAT',
                'headline' => 'BELANJA HEMAT, KELUARGA HANGAT.',
                'pill' => 'Hemat Rp 10.000',
                'theme' => 'peach',
                'image' => 'images/prod-oil.jpg',
                'meta' => 'Paket Hemat · DATA CONTOH',
                'title' => 'Paket Hemat Kebutuhan Keluarga',
                'description' => 'Pilihan kebutuhan harian untuk keluarga tersayang.',
                'period' => '17 Des 2026 – 31 Des 2026',
                'status_label' => 'Aktif · Data Demo',
                'terms' => 'Data demonstrasi. Harga, periode, dan syarat bukan penawaran resmi toko. Konfirmasi informasi melalui kontak toko yang telah diverifikasi.',
                'end_order' => 3,
                'newest_order' => 3,
                'product_ids' => [2, 3, 5, 8],
            ],
        ];
    }

    public static function findPromoBySlug(string $slug): ?array
    {
        foreach (self::promos() as $promo) {
            if ($promo['slug'] === $slug) {
                return $promo;
            }
        }

        return null;
    }

    public static function productsForPromo(array $promo): array
    {
        $ids = $promo['product_ids'] ?? [];
        if (empty($ids)) {
            return [];
        }

        $indexed = [];
        foreach (self::products() as $product) {
            $indexed[$product['id']] = $product;
        }

        $result = [];
        foreach ($ids as $id) {
            if (isset($indexed[$id])) {
                $result[] = $indexed[$id];
            }
        }

        return $result;
    }
}

<?php
/**
 * Template Name: Detail Mitra
 *
 * Halaman detail per cabang/mitra Cleanique Mart.
 * Diakses via URL: /detail-mitra/?mitra=<outlet-id>
 *
 * @package CleaniqueMart
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$theme_uri = get_template_directory_uri();
$img_dir   = $theme_uri . '/assets/images/';

$dynamic_outlets = function_exists( 'cleaniquemart_get_all_outlets' ) ? cleaniquemart_get_all_outlets() : array();
if ( ! empty( $dynamic_outlets ) ) {
	$outlets = $dynamic_outlets;
} else {
$outlets = array(
	array(
		'id'         => 'tapos-depok',
		'name'       => 'Cleanique Mart Tapos Depok',
		'region'     => 'jabodetabek',
		'region_lbl' => 'Jabodetabek',
		'city'       => 'Kota Depok, Jawa Barat',
		'addr'       => 'Jl. Raya Tapos 17-A depan Perumahan Permata Cimanggis, Tapos, Kota Depok, Jawa Barat 16457',
		'landmark'   => 'Tepat di depan gerbang utama Perumahan Permata Cimanggis',
		'phone'      => '087885590088',
		'hours'      => 'Senin – Minggu: 08.00 – 20.00 WIB',
		'image'      => 'cleanique-mart-tapos-depok.webp',
		'maps_query' => 'Cleanique+Mart+Tapos+Depok',
		'status'     => 'Mitra Resmi Terverifikasi',
		'instagram'  => 'https://instagram.com/cleaniquemart_tapos',
		'tiktok'     => 'https://tiktok.com/@cleaniquemart.depok',
		'facebook'   => 'https://facebook.com/cleaniquemart.tapos',
		'services'   => array(
			'Depot Isi Ulang Sabun Curah (Deterjen Matic, Softener, Cuci Piring, Karbol Lantai, Pembersih Kaca)',
			'Koleksi Lengkap 30 Varian Bibit Parfum Laundry Grade A',
			'Penjualan Biang Sabun Konsentrat 5 Liter Hemat Pabrik',
			'Menerima Wadah & Jerigen Sendiri (Refill Station Ramah Lingkungan)',
			'Layanan Antar / Delivery Order & COD Area Tapos & Sekitarnya',
		),
		'facilities' => array(
			'Akses Jalan & Parkir Mobil / Motor Mudah',
			'Pembayaran QRIS (BCA/GoPay/OVO/ShopeePay) & Tunai',
			'Dispenser Higienis Standar PKRT Kemenkes RI',
			'Konsultasi Gratis Pemilihan Varian Parfum & Sabun Usaha',
		),
	),
	array(
		'id'         => 'jakarta-timur',
		'name'       => 'Cleanique Mart Jakarta Timur',
		'region'     => 'jabodetabek',
		'region_lbl' => 'Jabodetabek',
		'city'       => 'DKI Jakarta',
		'addr'       => 'Jl. Cipinang Kebembem I No. 24, RT.007/RW.7, Cipinang, Kec. Pulo Gadung, Kota Jakarta Timur, DKI Jakarta 13240',
		'landmark'   => 'Kawasan Cipinang Kebembem I, Pulo Gadung, Jakarta Timur',
		'phone'      => '087885590088',
		'hours'      => 'Senin – Minggu: 08.00 – 20.00 WIB',
		'image'      => 'cleanique-mart-jakarta-timur-thumbnail.webp',
		'maps_query' => 'Cleanique+Mart+Jakarta+Timur',
		'status'     => 'Mitra Resmi Terverifikasi',
		'services'   => array(
			'Isi Ulang Sabun Curah Laundry Komersial & Rumah Tangga',
			'30 Varian Parfum Laundry Tahan Lama Standar Hotel',
			'Paket Biang Konsentrat Cuci Piring & Deterjen Bikin Sendiri',
			'Refill Jerigen 5L & 20L untuk Usaha Laundry Kiloan',
			'Layanan Antar Express Area Pulo Gadung & Cipinang',
		),
		'facilities' => array(
			'Lokasi Strategis di Pusat Jakarta Timur',
			'Menerima Pembayaran QRIS & Transfer Bank',
			'Kran Dispenser Presisi & Higienis',
			'Konsultasi Formulasi Langsung Tim Ahli',
		),
	),
	array(
		'id'         => 'tajem-maguwoharjo',
		'name'       => 'Cleanique Mart Maguwoharjo',
		'region'     => 'jateng-diy',
		'region_lbl' => 'Jawa Tengah & DIY',
		'city'       => 'Sleman, D.I. Yogyakarta',
		'addr'       => 'Jl. Raya Tajem No. 6 RT/RW 02/30 Maguwoharjo, Kec. Depok, Kabupaten Sleman, D.I. Yogyakarta 55281',
		'landmark'   => 'Jalan Raya Tajem KM 1.5, Dekat Kampus Unriyo Maguwoharjo',
		'phone'      => '087885590088',
		'hours'      => 'Senin – Minggu: 08.00 – 20.00 WIB',
		'image'      => 'Mitra-Cleanique-Mart-Tajem.webp',
		'maps_query' => 'Cleanique+Mart+Tajem+Maguwoharjo',
		'status'     => 'Mitra Resmi Terverifikasi',
		'services'   => array(
			'Pusat Isi Ulang Sabun Curah Sleman & Jogja Timur',
			'Parfum Laundry 30 Varian Aroma (Waterbase & Solvent Grade A)',
			'Stok Biang Sabun 5L Siap Aduk untuk Laundry & Kos-kosan',
			'Harga Grosir untuk Pembelian Jerigen Usaha Laundry',
			'Layanan COD Maguwoharjo, Condongcatur & Seturan',
		),
		'facilities' => array(
			'Area Parkir Luas Pinggir Jalan Raya Tajem',
			'Pembayaran Cashless QRIS Semua Bank/E-Wallet',
			'Kran Higienis Cepat Standar Lab Pabrik',
			'Tersedia Sampel Tester Aroma Gratis',
		),
	),
	array(
		'id'         => 'boyolali',
		'name'       => 'Cleanique Mart Boyolali',
		'region'     => 'jateng-diy',
		'region_lbl' => 'Jawa Tengah & DIY',
		'city'       => 'Boyolali, Jawa Tengah',
		'addr'       => 'Jalan Jinten No. 10, Kel. Pulisen, Kec. Boyolali, Kabupaten Boyolali, Jawa Tengah 57316',
		'landmark'   => 'Pusat Kota Boyolali, Dekat Simpang Lima Boyolali',
		'phone'      => '087885590088',
		'hours'      => 'Senin – Minggu: 08.00 – 20.00 WIB',
		'image'      => 'Thumbnail-Mitra-Cleanique-Mart-Boyolali.webp',
		'maps_query' => 'Cleanique+Mart+Boyolali',
		'status'     => 'Mitra Resmi Terverifikasi',
		'services'   => array(
			'Depot Sabun Curah Resmi Terbesar di Boyolali',
			'Parfum Laundry Tahan Lama 30 Varian Favorit',
			'Biang Konsentrat Hemat Biaya Operasional Laundry',
			'Pengisian Galon & Botol Satuan Bebas Pilih Varian',
			'Pesan Antar Wilayah Boyolali Kota & Sekitarnya',
		),
		'facilities' => array(
			'Akses Mudah Kendaraan Roda 2 dan 4',
			'Sistem Pembayaran QRIS & Tunai',
			'Display Lengkap 8 Varian Sabun Curah & Parfum',
			'Layanan Cepat & Ramah',
		),
	),
	array(
		'id'         => 'demak',
		'name'       => 'Cleanique Mart Demak',
		'region'     => 'jateng-diy',
		'region_lbl' => 'Jawa Tengah & DIY',
		'city'       => 'Demak, Jawa Tengah',
		'addr'       => 'Batursari, Kec. Mranggen, Kabupaten Demak, Jawa Tengah 59567',
		'landmark'   => 'Kawasan Batursari Mranggen, Perbatasan Demak - Semarang Timur',
		'phone'      => '087885590088',
		'hours'      => 'Senin – Minggu: 08.00 – 20.00 WIB',
		'image'      => 'Mitra-Cleanique-Mart-Demak.webp',
		'maps_query' => 'Cleanique+Mart+Demak',
		'status'     => 'Mitra Resmi Terverifikasi',
		'services'   => array(
			'Depot Refill Sabun Laundry Matic & Busa Melimpah',
			'30 Aroma Parfum Pakaian Standar Hotel & Laundry Kiloan',
			'Biang Konsentrat Pembersih Lantai & Karbol Sereh',
			'Pengadaan Kebutuhan Sabun UMKM Kuliner & Laundry',
			'Layanan Antar Mranggen, Pucang Gading & Semarang Timur',
		),
		'facilities' => array(
			'Parkir Nyaman & Akses Strategis',
			'Pembayaran Lengkap QRIS & Tunai',
			'Peralatan Dispenser Modern & Higienis',
			'Bebas Bawa Botol Sendiri untuk Lebih Hemat',
		),
	),
	array(
		'id'         => 'temanggung-1',
		'name'       => 'Cleanique Mart Temanggung 1',
		'region'     => 'jateng-diy',
		'region_lbl' => 'Jawa Tengah & DIY',
		'city'       => 'Temanggung, Jawa Tengah',
		'addr'       => 'Jl. WR. Supratman No. 34, Dongkelan Utara, Jampiroso, Kec. Temanggung, Kabupaten Temanggung, Jawa Tengah 56212',
		'landmark'   => 'Dongkelan Utara, Jampiroso, Dekat Pusat Kota Temanggung',
		'phone'      => '087885590088',
		'hours'      => 'Senin – Minggu: 08.00 – 20.00 WIB',
		'image'      => 'Thumbnail-Mitra-Cleanique-Mart-Temanggung-1.webp',
		'maps_query' => 'Cleanique+Mart+Temanggung+1',
		'status'     => 'Mitra Resmi Terverifikasi',
		'services'   => array(
			'Depot Sabun Curah Terlengkap Temanggung Kota',
			'30 Varian Bibit Parfum Laundry Berkualitas',
			'Konsentrat Sabun Cuci Piring Ekstrak Jeruk Nipis',
			'Refill Jerigen & Botol Satuan Bebas Royalti',
			'Layanan Pesan Antar Wilayah Temanggung Kota',
		),
		'facilities' => array(
			'Akses Jalan Protokol WR Supratman',
			'Metode Pembayaran QRIS & Cash',
			'Display 8 Kontainer Sabun Siap Curah',
			'Pelayanan Cepat & Bergaransi Bersih',
		),
	),
	array(
		'id'         => 'temanggung-2',
		'name'       => 'Cleanique Mart Temanggung 2',
		'region'     => 'jateng-diy',
		'region_lbl' => 'Jawa Tengah & DIY',
		'city'       => 'Temanggung, Jawa Tengah',
		'addr'       => 'Jl. Megatan No. 4, Dusun Nglarangan RT.02/RW.04, Candi Mulyo, Kedu, Kabupaten Temanggung, Jawa Tengah 56252',
		'landmark'   => 'Dusun Nglarangan, Kawasan Candi Mulyo Kedu',
		'phone'      => '087885590088',
		'hours'      => 'Senin – Minggu: 08.00 – 20.00 WIB',
		'image'      => 'Thumbnail-Mitra-Cleanique-Mart-Temanggung-2.webp',
		'maps_query' => 'Cleanique+Mart+Temanggung+2',
		'status'     => 'Mitra Resmi Terverifikasi',
		'services'   => array(
			'Depot Sabun Curah Area Kedu & Parakan',
			'Pewangi Pakaian 30 Aroma Awet Berhari-hari',
			'Biang Deterjen Hemat Pengeluaran Rumah Tangga',
			'Menerima Isi Ulang Galon Air untuk Usaha',
			'Layanan Antar Sekitar Kedu & Candi Mulyo',
		),
		'facilities' => array(
			'Lokasi Asri & Parkir Leluasa',
			'Pembayaran QRIS & Tunai',
			'Kran Dispenser Steril & Bersih',
			'Stok Selalu Tersedia Setiap Hari',
		),
	),
	array(
		'id'         => 'karanganyar',
		'name'       => 'Cleanique Mart Karanganyar',
		'region'     => 'jateng-diy',
		'region_lbl' => 'Jawa Tengah & DIY',
		'city'       => 'Karanganyar, Jawa Tengah',
		'addr'       => 'Jl. Alternatif Matesih, Supan, Tegalgede, Kec. Karanganyar, Kabupaten Karanganyar, Jawa Tengah 57714',
		'landmark'   => 'Jalan Alternatif Menuju Matesih, Kawasan Supan Tegalgede',
		'phone'      => '087885590088',
		'hours'      => 'Senin – Minggu: 08.00 – 20.00 WIB',
		'image'      => 'Thumbnail-Mitra-Cleanique-Mart-Karanganyar.webp',
		'maps_query' => 'Cleanique+Mart+Karanganyar',
		'status'     => 'Mitra Resmi Terverifikasi',
		'services'   => array(
			'Depot Isi Ulang Sabun Curah Karanganyar & Solo Raya',
			'Parfum Laundry Grade A (30 Aroma Populer)',
			'Biang Deterjen Cair, Softener & Karbol Lantai Wangi',
			'Layanan Pembelian Partai Besar untuk Usaha Laundry',
			'Pesan Antar Area Karanganyar Kota & Tegalgede',
		),
		'facilities' => array(
			'Jalur Alternatif Nyaman & Parkir Luas',
			'Support QRIS Semua Bank & E-Wallet',
			'Dispenser Higienis Standar Kemenkes RI',
			'Tester Varian Parfum Lengkap di Meja Kasir',
		),
	),
	array(
		'id'         => 'malang',
		'name'       => 'Cleanique Mart Malang',
		'region'     => 'jatim',
		'region_lbl' => 'Jawa Timur',
		'city'       => 'Kota Malang, Jawa Timur',
		'addr'       => 'Jl. Mayjen Sungkono A11, Kel. Bumiayu, Kec. Kedungkandang, Kota Malang, Jawa Timur 65135',
		'landmark'   => 'Jl. Mayjen Sungkono Dekat GOR Ken Arok & Bumiayu',
		'phone'      => '087885590088',
		'hours'      => 'Senin – Minggu: 08.00 – 20.00 WIB',
		'image'      => 'Cleanique-Mart-Malang-Depan-Toko.webp',
		'maps_query' => 'Cleanique+Mart+Malang',
		'status'     => 'Mitra Resmi Terverifikasi',
		'services'   => array(
			'Pusat Pasokan Sabun Curah & Parfum Laundry Terbesar di Kota Malang',
			'30 Varian Aroma Parfum Pilihan Standar Pengusaha Laundry Malang',
			'Biang Konsentrat Ekonomis Ramah Mahasiswa & Kos-kosan',
			'Layanan Refill Galon & Jerigen Curah Partai',
			'Pesan Antar Kedungkandang, Sukun, Lowokwaru & Sekitarnya',
		),
		'facilities' => array(
			'Parkir Mobil & Motor Lapang Pinggir Jalan Utama',
			'Pembayaran Cashless QRIS & Tunai',
			'Outlet Modern Full Display 8 Kran Sabun',
			'Konsultasi Usaha Laundry Kiloan Gratis',
		),
	),
	array(
		'id'         => 'situbondo',
		'name'       => 'Cleanique Mart Situbondo',
		'region'     => 'jatim',
		'region_lbl' => 'Jawa Timur',
		'city'       => 'Situbondo, Jawa Timur',
		'addr'       => 'Jl. Cempaka II Gg. Nusa Indah No. 1, +/- 100 m Barat Pabrik Es, Ds. Sumberkolak, Kec. Panarukan, Situbondo 68351',
		'landmark'   => 'Kira-kira 100 meter Barat Pabrik Es Sumberkolak, Panarukan',
		'phone'      => '087885590088',
		'hours'      => 'Senin – Minggu: 08.00 – 20.00 WIB',
		'image'      => 'Cleanique-Mart-Situbondo-1.webp',
		'maps_query' => 'Cleanique+Mart+Situbondo',
		'status'     => 'Mitra Resmi Terverifikasi',
		'services'   => array(
			'Depot Refill Sabun Curah & Pewangi Panarukan Situbondo',
			'Parfum Laundry 30 Varian Grade A Standar Hotel',
			'Biang Pembersih Lantai Karbol & Sabun Cuci Piring',
			'Pengisian Jerigen 5L - 25L Lebih Hemat',
			'Layanan Antar Area Panarukan & Situbondo Kota',
		),
		'facilities' => array(
			'Akses Mudah Dekat Jalan Utama Pantura',
			'Pembayaran QRIS & Tunai',
			'Dispenser Higienis Bebas Debu & Kontaminasi',
			'Pelayanan Bersahabat & Ramah',
		),
	),
	array(
		'id'          => 'cleanique-mart-pacitan',
		'slug'        => 'cleanique-mart-pacitan',
		'name'        => 'Cleanique Mart Pacitan',
		'region'      => 'jatim',
		'region_lbl'  => 'Jawa Timur',
		'city'        => 'Pacitan, Jawa Timur',
		'addr'        => 'Ruko Bangunsari, Kecamatan Pacitan, Kabupaten Pacitan',
		'landmark'    => 'Kawasan Ruko Bangunsari, Kecamatan Pacitan',
		'phone'       => '087817304747',
		'hours'       => 'Senin – Minggu: 08.00 – 20.00 WIB',
		'image'       => 'Thumbnail-Mitra-Cleanique-Mart-Pacitan.webp',
		'maps_query'  => 'https://maps.app.goo.gl/yXYndH3PmewbNL1m6',
		'status'      => 'Mitra Resmi Terverifikasi',
		'shopee'      => 'Cleanique Wangi Pacitan',
		'shopee_name' => 'Cleanique Wangi Pacitan',
		'tiktok'      => 'https://www.tiktok.com/@cleaniquemartpacitan',
		'tiktok_shop' => 'cleaniquemartpacitan',
		'testimonial' => 'Selama menjalankan bisnis, banyak ilmu dan pembelajaran yang didapat. Alhamdulillah ada mimin konsultan yang siap membantu, bila bingung terkait product knowledge-nya. Namun, karena minimnya pengguna refil sabun secara offline, perlu usaha lebih untuk mengembangkannya. Semoga kedepannya, dari pihak CM bisa membantu memberikan ide/tips/ilmu buat mengembangkan usaha ini secara online/offline. Terima kasih dan sukses selalu🙏🏻',
		'video_embed' => '<blockquote class="tiktok-embed" cite="https://www.tiktok.com/@cahyo_caca5/video/7645185385487731976" data-video-id="7645185385487731976" style="max-width: 605px;min-width: 325px;" ><section><a target="_blank" title="@cahyo_caca5" href="https://www.tiktok.com/@cahyo_caca5?refer=embed">@cahyo_caca5</a></section></blockquote><script async src="https://www.tiktok.com/embed.js"></script>',
		'ig_post'     => 'https://www.instagram.com/p/DY3hZfJv82S/',
		'services'    => array(
			'Pusat Isi Ulang Sabun Curah & Kimia Laundry Pacitan',
			'30 Koleksi Varian Parfum Laundry Tahan Lama Grade A',
			'Biang Konsentrat Deterjen Matic, Softener & Karbol Wangi',
			'Layanan Pembelian Refill Jerigen 5L & Bawa Botol Sendiri',
			'Pemesanan Online via Shopee & TikTok Shop Resmi Cabang',
		),
		'facilities'  => array(
			'Lokasi Ruko Strategis & Parkir Luas Nyaman',
			'Metode Pembayaran QRIS Semua Bank/E-Wallet & Tunai',
			'Kran Dispenser Higienis Standar PKRT Kemenkes RI',
			'Pelayanan Ramah & Konsultasi Varian Parfum Gratis',
		),
	),
	array(
		'id'         => 'palembang',
		'name'       => 'Cleanique Mart Palembang',
		'region'     => 'sumatera',
		'region_lbl' => 'Sumatera',
		'city'       => 'Palembang, Sumatera Selatan',
		'addr'       => 'Jl. Pipa Reja No. 31C, Pipa Jaya, Kec. Kemuning, Kota Palembang, Sumatera Selatan 30128',
		'landmark'   => 'Jalan Pipa Reja, Kawasan Pipa Jaya Kemuning',
		'phone'      => '087885590088',
		'hours'      => 'Senin – Minggu: 08.00 – 20.00 WIB',
		'image'      => 'cleanique_mart_palembang.webp',
		'maps_query' => 'Cleanique+Mart+Palembang',
		'status'     => 'Mitra Resmi Terverifikasi',
		'services'   => array(
			'Depot Sabun Curah Pertama & Terlengkap di Kota Palembang',
			'30 Varian Parfum Laundry Aroma Mewah & Tahan Lama',
			'Biang Konsentrat Sabun Ekstrak Wangi Hemat Ongkir Pabrik',
			'Penyediaan Kebutuhan Sabun Usaha Kuliner & Hotel Melati',
			'Layanan Pengantaran Wilayah Kemuning, Sukarami & Sekitarnya',
		),
		'facilities' => array(
			'Lokasi Strategis di Pusat Kota Palembang',
			'Mendukung Pembayaran QRIS Semua Bank/Dompet Digital',
			'Instalasi Dispenser Curah Higienis Berizin PKRT',
			'Tester Lengkap Aroma Parfum Siap Coba',
		),
	),
	array(
		'id'         => 'jambi',
		'name'       => 'Cleanique Mart Jambi',
		'region'     => 'sumatera',
		'region_lbl' => 'Sumatera',
		'city'       => 'Kota Jambi, Jambi',
		'addr'       => 'Jl. Kutilang IV No. 29, RT.09, Kel. Tambak Sari, Kec. Jambi Selatan, Kota Jambi, Jambi 36131',
		'landmark'   => 'Jl. Kutilang IV, Kawasan Tambak Sari, Jambi Selatan',
		'phone'      => '087885590088',
		'hours'      => 'Senin – Minggu: 08.00 – 20.00 WIB',
		'image'      => 'Thumbnail-Mitra-Cleanique-Mart-Jambi.webp',
		'maps_query' => 'Cleanique+Mart+Jambi',
		'status'     => 'Mitra Resmi Terverifikasi',
		'services'   => array(
			'Pusat Refill Sabun Curah & Kimia Laundry Kota Jambi',
			'30 Pilihan Varian Parfum Laundry Berkualitas Pabrik',
			'Biang Sabun Konsentrat 5L Praktis Tinggal Tambah Air',
			'Layanan Pasokan Rutin untuk Pengusaha Laundry Kiloan',
			'Pesan Antar Wilayah Jambi Selatan & Kota Jambi',
		),
		'facilities' => array(
			'Akses Lingkungan Nyaman & Tempat Parkir',
			'Menerima Pembayaran QRIS & Transfer Bank',
			'Peralatan Curah Higienis & Amanah Takaran',
			'Konsultasi Usaha Sabun Tanpa Bagi Hasil',
		),
	),
);
}

// === Ambil outlet berdasarkan pretty rewrite var 'mitra' atau ?mitra= param ===
$mitra_slug_var = get_query_var( 'mitra' );

// Jika diakses via ?mitra=..., lakukan redirect 301 otomatis ke pretty URL /mitra/<slug>/
if ( empty( $mitra_slug_var ) && isset( $_GET['mitra'] ) && ! empty( $_GET['mitra'] ) ) {
	$redirect_slug = sanitize_key( $_GET['mitra'] );
	wp_safe_redirect( home_url( '/mitra/' . $redirect_slug . '/' ), 301 );
	exit;
}

$mitra_id = ! empty( $mitra_slug_var ) ? sanitize_key( $mitra_slug_var ) : ( isset( $_GET['mitra'] ) ? sanitize_key( $_GET['mitra'] ) : '' );

// Cari outlet (cocokkan id atau slug)
$outlet = null;
foreach ( $outlets as $o ) {
	if ( 
		$o['id'] === $mitra_id || 
		( isset( $o['slug'] ) && $o['slug'] === $mitra_id ) ||
		( $mitra_id === 'pacitan' && ( $o['id'] === 'cleanique-mart-pacitan' || ( isset( $o['slug'] ) && $o['slug'] === 'cleanique-mart-pacitan' ) ) )
	) {
		$outlet = $o;
		break;
	}
}

// Jika tidak ditemukan, redirect ke direktori mitra
if ( ! $outlet ) {
	wp_safe_redirect( home_url( '/mitra-cleanique-mart/' ) );
	exit;
}

$img_url       = ! empty( $outlet['image'] ) ? ( ( strpos( $outlet['image'], 'http' ) === 0 ) ? $outlet['image'] : $img_dir . $outlet['image'] ) : $img_dir . 'cleanique-mart-tapos-depok.webp';
$wa_msg        = 'Halo ' . $outlet['name'] . ', saya ingin bertanya mengenai stok sabun isi ulang curah dan deterjen laundry di outlet Anda.';
$wa_phone      = ! empty( $outlet['phone'] ) ? $outlet['phone'] : '087885590088';
$wa_url        = cleaniquemart_get_wa_url( $wa_msg, $wa_phone );
$maps_url      = ! empty( $outlet['maps_query'] ) ? ( filter_var( $outlet['maps_query'], FILTER_VALIDATE_URL ) ? $outlet['maps_query'] : 'https://www.google.com/maps/search/?api=1&query=' . urlencode( $outlet['maps_query'] ) ) : 'https://www.google.com/maps/search/?api=1&query=' . urlencode( $outlet['name'] . ' ' . $outlet['addr'] );
$back_url      = home_url( '/mitra-cleanique-mart/' );

$ig_url        = ! empty( $outlet['instagram'] ) ? $outlet['instagram'] : 'https://www.instagram.com/cleaniquemart_official';
$tiktok_url    = ! empty( $outlet['tiktok'] ) ? $outlet['tiktok'] : 'https://www.tiktok.com/@cleaniquemart.official';
$fb_url        = ! empty( $outlet['facebook'] ) ? $outlet['facebook'] : 'https://www.facebook.com/cleaniquemart.official';
$canonical_url = home_url( '/mitra/' . $outlet['id'] . '/' );
$share_title   = 'Pusat Isi Ulang Sabun Curah di ' . $outlet['city'] . ' - ' . $outlet['name'];
$share_wa_text = 'Tempat isi ulang sabun curah resmi berizin PKRT Kemenkes RI di ' . $outlet['city'] . ': ' . $outlet['name'] . ' ' . $canonical_url;

$shopee_meta      = ! empty( $outlet['shopee'] ) ? $outlet['shopee'] : '';
$shopee_name_meta = ! empty( $outlet['shopee_name'] ) ? $outlet['shopee_name'] : '';
$tiktok_shop_meta = ! empty( $outlet['tiktok_shop'] ) ? $outlet['tiktok_shop'] : '';
$testimonial_meta = ! empty( $outlet['testimonial'] ) ? $outlet['testimonial'] : '';
$video_embed_meta = ! empty( $outlet['video_embed'] ) ? $outlet['video_embed'] : '';
$ig_post_meta     = ! empty( $outlet['ig_post'] ) ? $outlet['ig_post'] : '';

$gallery_items = function_exists( 'cleaniquemart_get_outlet_gallery_items' ) ? cleaniquemart_get_outlet_gallery_items( $outlet, $img_dir ) : array();
?>

<!-- CUSTOM STYLING FOR STORE DETAIL (REDESIGN 2026) -->
<style>
:root {
	--cmd-primary: #0047A5;
	--cmd-primary-dark: #00367d;
	--cmd-primary-light: #e0edff;
	--cmd-emerald: #16a34a;
	--cmd-emerald-dark: #15803d;
	--cmd-emerald-light: #ecfdf5;
	--cmd-dark: #0f172a;
	--cmd-slate: #334155;
	--cmd-muted: #64748b;
	--cmd-border: #e2e8f0;
	--cmd-card-bg: #ffffff;
	--cmd-body-bg: #f8fafc;
	--cmd-radius: 16px;
}

/* Page base */
html, body {
	overflow-x: clip !important;
}

.cmd-page {
	background-color: var(--cmd-body-bg);
	color: var(--cmd-slate);
	font-family: var(--cm-font-body, 'Inter', -apple-system, BlinkMacSystemFont, sans-serif);
	line-height: 1.65;
	padding-bottom: 70px;
}

.cmd-container {
	max-width: 1180px;
	margin: 0 auto;
	padding: 0 20px;
}

/* Top Header & Breadcrumb */
.cmd-top-header {
	background: #ffffff;
	border-bottom: 1px solid var(--cmd-border);
	padding: 24px 0 28px;
}

.cmd-breadcrumbs {
	display: flex;
	align-items: center;
	gap: 8px;
	font-size: 13px;
	color: var(--cmd-muted);
	margin-bottom: 16px;
	flex-wrap: wrap;
}

.cmd-breadcrumbs a {
	color: var(--cmd-muted);
	text-decoration: none;
	transition: color 0.2s ease;
}

.cmd-breadcrumbs a:hover {
	color: var(--cmd-primary);
}

.cmd-breadcrumbs .cmd-sep {
	color: #cbd5e1;
	font-size: 11px;
}

.cmd-breadcrumbs .cmd-current {
	color: var(--cmd-dark);
	font-weight: 600;
}

/* Store Kicker */
.cmd-store-kicker {
	font-size: 13px;
	font-weight: 700;
	color: var(--cmd-primary);
	text-transform: uppercase;
	letter-spacing: 0.8px;
	margin-bottom: 8px;
}

/* Store Title & Quick Info */
.cmd-store-title {
	font-family: var(--cm-font-heading, 'Plus Jakarta Sans', 'Lexend', sans-serif);
	font-size: clamp(26px, 3.8vw, 38px);
	font-weight: 800;
	color: var(--cmd-dark);
	margin: 0 0 10px 0;
	line-height: 1.25;
}

.cmd-store-subtitle {
	font-size: 15px;
	color: var(--cmd-muted);
	margin: 0 0 20px 0;
	display: flex;
	align-items: center;
	gap: 8px;
	flex-wrap: wrap;
}

.cmd-store-subtitle svg {
	color: var(--cmd-primary);
	flex-shrink: 0;
}

/* Hero Action Strip */
.cmd-action-strip {
	display: flex;
	gap: 10px;
	flex-wrap: wrap;
	align-items: center;
}

.cmd-btn {
	display: inline-flex;
	align-items: center;
	justify-content: center;
	gap: 8px;
	font-size: 13.5px;
	font-weight: 700;
	padding: 10px 18px;
	border-radius: 10px;
	text-decoration: none;
	cursor: pointer;
	transition: all 0.2s ease;
	border: 1px solid transparent;
	white-space: nowrap;
}

.cmd-btn:hover {
	transform: translateY(-1px);
}

.cmd-btn--primary-wa {
	background: #22c55e;
	background: linear-gradient(135deg, #25D366 0%, #16a34a 100%);
	color: #ffffff !important;
	box-shadow: 0 4px 14px rgba(37, 211, 102, 0.35);
}

.cmd-btn--primary-wa:hover {
	box-shadow: 0 6px 18px rgba(37, 211, 102, 0.45);
	color: #ffffff;
}

.cmd-btn--outline-maps {
	background: #ffffff;
	color: var(--cmd-dark);
	border-color: #cbd5e1;
}

.cmd-btn--outline-maps:hover {
	border-color: var(--cmd-primary);
	color: var(--cmd-primary);
	background: #f0f7ff;
}

.cmd-btn--ghost {
	background: #f1f5f9;
	color: var(--cmd-slate);
	border-color: #e2e8f0;
}

.cmd-btn--ghost:hover {
	background: #e2e8f0;
	color: var(--cmd-dark);
}

/* Bento Mosaic Storefront Gallery (Fixed Ratio, Zero Gaps) */
.cmd-mosaic-section {
	padding: 24px 0 0;
}

.cmd-mosaic-grid {
	display: grid;
	grid-template-columns: 1.35fr 1fr;
	gap: 12px;
	border-radius: var(--cmd-radius);
	overflow: hidden;
	background: #0f172a;
	height: 420px;
	box-shadow: 0 8px 24px rgba(0, 0, 0, 0.06);
}

.cmd-mosaic-left {
	position: relative;
	height: 100%;
	width: 100%;
	overflow: hidden;
	background: #0f172a;
}

.cmd-mosaic-left a,
.cmd-mosaic-tile a {
	display: block;
	width: 100%;
	height: 100%;
	text-decoration: none;
	position: relative;
	overflow: hidden;
}

.cmd-mosaic-left img,
.cmd-mosaic-tile img {
	width: 100%;
	height: 100%;
	object-fit: cover;
	display: block;
	transition: transform 0.4s ease;
}

.cmd-mosaic-left:hover img,
.cmd-mosaic-tile:hover img {
	transform: scale(1.03);
}

.cmd-mosaic-right {
	display: grid;
	grid-template-rows: 1fr 1fr;
	gap: 12px;
	height: 100%;
	overflow: hidden;
}

.cmd-mosaic-subgrid {
	display: grid;
	grid-template-columns: 1fr 1fr;
	gap: 12px;
	height: 100%;
	overflow: hidden;
}

.cmd-mosaic-tile {
	position: relative;
	height: 100%;
	width: 100%;
	overflow: hidden;
	background: #0f172a;
}

.cmd-mosaic-more-overlay {
	position: absolute;
	inset: 0;
	background: rgba(15, 23, 42, 0.65);
	backdrop-filter: blur(3px);
	-webkit-backdrop-filter: blur(3px);
	color: #ffffff;
	display: flex;
	flex-direction: column;
	align-items: center;
	justify-content: center;
	gap: 4px;
	text-align: center;
	padding: 12px;
	transition: background 0.2s ease;
}

.cmd-mosaic-tile:hover .cmd-mosaic-more-overlay {
	background: rgba(15, 23, 42, 0.8);
}

.cmd-mosaic-more-overlay span {
	font-size: 13.5px;
	font-weight: 800;
	letter-spacing: 0.2px;
}

.cmd-mosaic-more-overlay small {
	font-size: 11px;
	color: #cbd5e1;
	font-weight: 600;
}

/* Subtle badge for Tile 4 when gallery <= 4 photos */
.cmd-mosaic-badge-all {
	position: absolute;
	bottom: 10px;
	right: 10px;
	background: rgba(15, 23, 42, 0.82);
	backdrop-filter: blur(6px);
	-webkit-backdrop-filter: blur(6px);
	color: #ffffff;
	font-size: 11.5px;
	font-weight: 700;
	padding: 6px 12px;
	border-radius: 999px;
	display: inline-flex;
	align-items: center;
	gap: 6px;
	border: 1px solid rgba(255, 255, 255, 0.25);
	transition: all 0.2s ease;
	pointer-events: none;
	box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
}

.cmd-mosaic-tile:hover .cmd-mosaic-badge-all {
	background: rgba(0, 71, 165, 0.9);
	border-color: rgba(255, 255, 255, 0.4);
	transform: translateY(-2px);
}

/* Layout & Sections */
.cmd-body-section {
	padding: 36px 0 20px;
}

.cmd-section {
	padding: 28px 0 32px;
	border-top: 1px solid var(--cmd-border);
}

.cmd-layout-grid {
	display: grid;
	grid-template-columns: minmax(0, 1fr) 380px;
	gap: 36px;
	align-items: start;
}

/* Clean Editorial Headings (NO icons) */
.cmd-section-title {
	font-family: var(--cm-font-heading, 'Plus Jakarta Sans', 'Lexend', sans-serif);
	font-size: 22px;
	font-weight: 800;
	color: var(--cmd-dark);
	margin: 0 0 8px 0;
	letter-spacing: -0.2px;
}

.cmd-section-subtitle {
	font-size: 14.5px;
	color: var(--cmd-muted);
	margin: 0 0 24px 0;
	line-height: 1.5;
}

/* About Block (No Card Wrapper) */
.cmd-about-text {
	font-size: 15px;
	color: #334155;
	line-height: 1.8;
	display: flex;
	flex-direction: column;
	gap: 14px;
}

.cmd-features-split {
	margin-top: 24px;
	padding-top: 20px;
	border-top: 1px solid var(--cmd-border);
	display: grid;
	grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
	gap: 24px;
}

.cmd-feature-heading {
	font-size: 13.5px;
	font-weight: 800;
	color: var(--cmd-dark);
	text-transform: uppercase;
	letter-spacing: 0.5px;
	margin: 0 0 12px 0;
}

.cmd-checklist {
	list-style: none;
	margin: 0;
	padding: 0;
	display: flex;
	flex-direction: column;
	gap: 10px;
}

.cmd-checklist li {
	font-size: 14px;
	color: #334155;
	display: flex;
	align-items: flex-start;
	gap: 10px;
	line-height: 1.5;
}

.cmd-check-icon {
	width: 18px;
	height: 18px;
	color: var(--cmd-emerald);
	flex-shrink: 0;
	margin-top: 2px;
}

/* Clean Products Section (No Card Wrapper, No Badges) */
.cmd-products-grid {
	display: grid;
	grid-template-columns: repeat(3, 1fr);
	gap: 18px;
}

.cmd-product-item {
	background: #ffffff;
	border: 1px solid var(--cmd-border);
	border-radius: 14px;
	padding: 20px;
	display: flex;
	flex-direction: column;
	gap: 8px;
	transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
}

.cmd-product-item:hover {
	border-color: var(--cmd-primary);
	box-shadow: 0 6px 20px rgba(0, 71, 165, 0.08);
	transform: translateY(-2px);
}

.cmd-product-name {
	font-family: var(--cm-font-heading, 'Plus Jakarta Sans', 'Lexend', sans-serif);
	font-size: 15px;
	font-weight: 800;
	color: var(--cmd-dark);
	margin: 0;
}

.cmd-product-desc {
	font-size: 13px;
	color: var(--cmd-muted);
	line-height: 1.55;
	margin: 0;
}

/* Location Section (No Card Wrapper) */
.cmd-location-split-grid {
	display: grid;
	grid-template-columns: 1fr 1.25fr;
	gap: 28px;
	align-items: stretch;
}

.cmd-location-info-pane {
	display: flex;
	flex-direction: column;
	justify-content: space-between;
}

.cmd-loc-detail-box {
	display: flex;
	flex-direction: column;
	gap: 14px;
	margin-bottom: 24px;
}

.cmd-loc-row {
	display: flex;
	align-items: flex-start;
	gap: 10px;
}

.cmd-loc-row-icon {
	color: var(--cmd-primary);
	flex-shrink: 0;
	margin-top: 2px;
}

.cmd-loc-label {
	font-size: 11.5px;
	font-weight: 700;
	text-transform: uppercase;
	color: var(--cmd-muted);
	letter-spacing: 0.3px;
	margin-bottom: 2px;
}

.cmd-loc-text {
	font-size: 14px;
	color: #334155;
	line-height: 1.5;
}

.cmd-location-btns {
	display: flex;
	gap: 10px;
	flex-wrap: wrap;
}

.cmd-location-map-pane {
	border-radius: 14px;
	overflow: hidden;
	border: 1px solid var(--cmd-border);
	background: #f1f5f9;
	min-height: 380px;
	line-height: 0;
}

.cmd-location-map-pane iframe {
	width: 100% !important;
	height: 100% !important;
	min-height: 380px !important;
	border: 0 !important;
	display: block !important;
}

/* Video Liputan Section */
.cmd-video-grid {
	display: grid;
	grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
	gap: 18px;
	align-items: start;
}

.cmd-video-card {
	background: #ffffff;
	border: 1px solid var(--cmd-border);
	border-radius: 14px;
	padding: 18px;
	display: flex;
	flex-direction: column;
	align-items: center;
	overflow: hidden;
}

.cmd-video-label {
	font-size: 13.5px;
	font-weight: 700;
	margin-bottom: 12px;
	display: flex;
	align-items: center;
	gap: 7px;
	width: 100%;
}

.cmd-video-frame-wrap {
	width: 100%;
	max-width: 360px;
	display: flex;
	justify-content: center;
	min-height: 520px;
}

/* Testimonial */
.cmd-testimonial-card {
	background: #ffffff;
	border: 1px solid var(--cmd-border);
	border-radius: var(--cmd-radius);
	padding: 28px;
	position: relative;
	overflow: hidden;
}

.cmd-quote-watermark {
	position: absolute;
	top: -15px;
	right: 20px;
	font-size: 100px;
	color: rgba(0, 71, 165, 0.04);
	font-family: Georgia, serif;
	line-height: 1;
	pointer-events: none;
}

.cmd-stars {
	color: #f59e0b;
	font-size: 16px;
	letter-spacing: 2px;
	margin-bottom: 10px;
}

.cmd-quote-text {
	font-size: 15px;
	line-height: 1.8;
	color: #1e293b;
	font-style: italic;
	margin: 0 0 16px 0;
	position: relative;
	z-index: 1;
}

.cmd-author-row {
	display: flex;
	align-items: center;
	gap: 12px;
	padding-top: 14px;
	border-top: 1px solid #f1f5f9;
}

.cmd-author-avatar {
	width: 40px;
	height: 40px;
	border-radius: 50%;
	background: var(--cmd-primary);
	color: #ffffff;
	display: flex;
	align-items: center;
	justify-content: center;
	font-weight: 800;
	font-size: 16px;
	flex-shrink: 0;
}

/* Sticky Sidebar & Unified Card */
.cmd-sidebar-sticky {
	position: -webkit-sticky;
	position: sticky;
	top: 90px;
}

.cmd-side-card {
	background: #ffffff;
	border: 1px solid var(--cmd-border);
	border-radius: 16px;
	padding: 24px;
	box-shadow: 0 4px 16px rgba(0, 0, 0, 0.03);
	display: flex;
	flex-direction: column;
	gap: 20px;
}

.cmd-side-heading {
	font-family: var(--cm-font-heading, 'Plus Jakarta Sans', 'Lexend', sans-serif);
	font-size: 14px;
	font-weight: 800;
	color: var(--cmd-dark);
	text-transform: uppercase;
	letter-spacing: 0.6px;
	margin: 0;
}

.cmd-side-info-list {
	display: flex;
	flex-direction: column;
	gap: 14px;
}

.cmd-side-info-item {
	display: flex;
	align-items: flex-start;
	gap: 10px;
}

.cmd-side-info-icon {
	color: var(--cmd-primary);
	flex-shrink: 0;
	margin-top: 2px;
}

.cmd-side-info-label {
	font-size: 11px;
	font-weight: 700;
	text-transform: uppercase;
	color: var(--cmd-muted);
	letter-spacing: 0.3px;
	margin-bottom: 2px;
}

.cmd-side-info-val {
	font-size: 13.5px;
	font-weight: 700;
	color: var(--cmd-dark);
	line-height: 1.4;
}

.cmd-side-actions {
	margin-top: 18px;
	display: flex;
	flex-direction: column;
	gap: 9px;
}

/* Marketplace Buttons in Sidebar */
.cmd-market-links {
	display: flex;
	flex-direction: column;
	gap: 10px;
}

.cmd-market-btn {
	display: flex;
	align-items: center;
	justify-content: center;
	gap: 9px;
	padding: 11px 16px;
	border-radius: 10px;
	font-size: 13.5px;
	font-weight: 700;
	text-decoration: none;
	transition: all 0.2s ease;
}

.cmd-market-btn:hover {
	transform: translateY(-1px);
}

.cmd-market-btn--shopee {
	background: linear-gradient(135deg, #ff5722 0%, #ee4d2d 100%);
	color: #ffffff !important;
	box-shadow: 0 4px 12px rgba(238, 77, 45, 0.25);
}

.cmd-market-btn--tiktok {
	background: #0f172a;
	color: #ffffff !important;
	box-shadow: 0 4px 12px rgba(15, 23, 42, 0.2);
}

/* Social & Share Grids */
.cmd-social-grid {
	display: grid;
	grid-template-columns: repeat(3, 1fr);
	gap: 8px;
}

.cmd-social-pill {
	display: flex;
	align-items: center;
	justify-content: center;
	gap: 6px;
	padding: 9px 8px;
	border-radius: 9px;
	font-size: 12px;
	font-weight: 700;
	text-decoration: none;
	transition: all 0.2s ease;
}

.cmd-social-pill--ig {
	background: #fdf2f8;
	border: 1px solid #fbcfe8;
	color: #db2777;
}

.cmd-social-pill--ig:hover {
	background: #db2777;
	color: #ffffff;
}

.cmd-social-pill--tt {
	background: #f8fafc;
	border: 1px solid #cbd5e1;
	color: #0f172a;
}

.cmd-social-pill--tt:hover {
	background: #0f172a;
	color: #ffffff;
}

.cmd-social-pill--fb {
	background: #eff6ff;
	border: 1px solid #bfdbfe;
	color: #1877f2;
}

.cmd-social-pill--fb:hover {
	background: #1877f2;
	color: #ffffff;
}

.cmd-share-grid {
	display: grid;
	grid-template-columns: repeat(4, 1fr);
	gap: 8px;
}

.cmd-share-icon-btn {
	display: flex;
	align-items: center;
	justify-content: center;
	height: 40px;
	border-radius: 9px;
	background: #f8fafc;
	border: 1px solid #e2e8f0;
	color: var(--cmd-slate);
	text-decoration: none;
	cursor: pointer;
	transition: all 0.2s ease;
}

.cmd-share-icon-btn:hover {
	border-color: var(--cmd-primary);
	color: var(--cmd-primary);
	background: #eff6ff;
	transform: translateY(-1px);
}

.cmd-btn-back {
	display: flex;
	align-items: center;
	justify-content: center;
	gap: 8px;
	background: #f8fafc;
	color: #475569;
	border: 1.5px solid #e2e8f0;
	padding: 12px 16px;
	border-radius: 12px;
	font-size: 13.5px;
	font-weight: 700;
	text-decoration: none;
	text-align: center;
	transition: all 0.2s ease;
}

.cmd-btn-back:hover {
	border-color: var(--cmd-primary);
	color: var(--cmd-primary);
	background: #f0f7ff;
}

/* Reassurance Footer Banner */
.cmd-footer-cta {
	background: linear-gradient(135deg, #0d1b2a 0%, #1e293b 100%);
	color: #ffffff;
	border-radius: var(--cmd-radius);
	padding: 44px 32px;
	text-align: center;
	margin-top: 40px;
	box-shadow: 0 10px 30px rgba(15, 23, 42, 0.15);
	position: relative;
	overflow: hidden;
}

.cmd-footer-cta h3 {
	font-family: var(--cm-font-heading, 'Plus Jakarta Sans', 'Lexend', sans-serif);
	font-size: clamp(20px, 3vw, 26px);
	font-weight: 800;
	color: #ffffff;
	margin: 0 0 10px 0;
}

.cmd-footer-cta p {
	font-size: 14.5px;
	color: #cbd5e1;
	max-width: 680px;
	margin: 0 auto 24px;
	line-height: 1.65;
}

.cmd-footer-cta-btns {
	display: flex;
	justify-content: center;
	gap: 12px;
	flex-wrap: wrap;
}

/* Toast */
#cmd-toast {
	position: fixed;
	bottom: 24px;
	left: 50%;
	transform: translateX(-50%) translateY(20px);
	background: #0f172a;
	color: #ffffff;
	padding: 11px 22px;
	border-radius: 999px;
	font-size: 13.5px;
	font-weight: 700;
	opacity: 0;
	transition: all 0.28s ease;
	z-index: 99999;
	white-space: nowrap;
	pointer-events: none;
	display: inline-flex;
	align-items: center;
	gap: 8px;
	box-shadow: 0 10px 25px rgba(0, 0, 0, 0.35);
}

#cmd-toast.show {
	opacity: 1;
	transform: translateX(-50%) translateY(0);
}

/* Responsive Breakpoints */
@media (max-width: 960px) {
	.cmd-layout-grid {
		grid-template-columns: 1fr;
		gap: 24px;
	}

	.cmd-sidebar-sticky {
		position: static;
	}

	.cmd-mosaic-grid {
		grid-template-columns: 1fr;
		height: auto;
		gap: 10px;
	}

	.cmd-mosaic-left {
		height: 300px;
	}

	.cmd-mosaic-right {
		height: 150px;
		grid-template-rows: 1fr;
		grid-template-columns: repeat(3, 1fr);
		gap: 10px;
	}

	.cmd-mosaic-subgrid {
		display: contents;
	}

	.cmd-mosaic-tile {
		height: 150px;
	}

	.cmd-products-grid {
		grid-template-columns: repeat(2, 1fr);
	}

	.cmd-products-grid--full {
		grid-template-columns: repeat(2, 1fr);
	}

	.cmd-location-split-grid {
		grid-template-columns: 1fr;
	}

	.cmd-location-map-pane {
		border-left: none;
		border-top: 1px solid var(--cmd-border);
		min-height: 320px;
	}
}

@media (max-width: 640px) {
	.cmd-top-header {
		padding: 18px 0 22px;
	}

	.cmd-mosaic-grid {
		height: auto;
		gap: 8px;
	}

	.cmd-mosaic-left {
		height: 220px;
	}

	.cmd-mosaic-right {
		height: 100px;
		grid-template-columns: repeat(3, 1fr);
		grid-template-rows: 1fr;
		gap: 8px;
	}

	.cmd-mosaic-tile {
		height: 100px;
	}

	.cmd-products-grid {
		grid-template-columns: 1fr;
	}

	.cmd-products-grid--full {
		grid-template-columns: 1fr;
	}

	.cmd-location-info-pane {
		padding: 22px 18px;
	}

	.cmd-location-btns {
		flex-direction: column;
	}

	.cmd-location-btns .cmd-btn {
		width: 100%;
		justify-content: center;
	}

	.cmd-action-strip {
		width: 100%;
	}

	.cmd-action-strip .cmd-btn {
		flex: 1 1 100%;
	}

	.cmd-footer-cta {
		padding: 32px 18px;
	}
}
</style>

<main id="main-content" class="cmd-page">

	<!-- TOP HEADER / STORE IDENTITY -->
	<header class="cmd-top-header">
		<div class="cmd-container">

			<!-- Breadcrumb Navigation -->
			<nav class="cmd-breadcrumbs" aria-label="Breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Beranda</a>
				<span class="cmd-sep">›</span>
				<a href="<?php echo esc_url( $back_url ); ?>">Mitra Cleanique Mart</a>
				<span class="cmd-sep">›</span>
				<span class="cmd-current"><?php echo esc_html( $outlet['name'] ); ?></span>
			</nav>

			<!-- Store Identity Kicker (Clean Typography, No Clutter Badges) -->
			<div class="cmd-store-kicker">Mitra Resmi Cleanique Mart &bull; <?php echo esc_html( $outlet['region_lbl'] ); ?></div>

			<!-- Store Name -->
			<h1 class="cmd-store-title"><?php echo esc_html( $outlet['name'] ); ?></h1>

			<!-- Store Location & Operating Summary -->
			<div class="cmd-store-subtitle">
				<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
				<span><?php echo esc_html( $outlet['city'] ); ?></span>
				<?php if ( ! empty( $outlet['hours'] ) ) : ?>
					<span>&bull;</span>
					<span><?php echo esc_html( $outlet['hours'] ); ?></span>
				<?php endif; ?>
			</div>

			<!-- Quick Primary Action Buttons -->
			<div class="cmd-action-strip">
				<a href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener noreferrer" class="cmd-btn cmd-btn--primary-wa">
					<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 2C6.477 2 2 6.477 2 12c0 1.89.525 3.66 1.438 5.168L2 22l4.978-1.304A9.96 9.96 0 0 0 12 22c5.523 0 10-4.477 10-10S17.523 2 12 2zm0 18a7.96 7.96 0 0 1-4.076-1.113l-.292-.174-3.038.796.812-2.965-.19-.305A7.96 7.96 0 0 1 4 12c0-4.411 3.589-8 8-8s8 3.589 8 8-3.589 8-8 8z"/></svg>
					<span>Chat WhatsApp Gerai</span>
				</a>

				<a href="<?php echo esc_url( $maps_url ); ?>" target="_blank" rel="noopener noreferrer" class="cmd-btn cmd-btn--outline-maps">
					<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="3 11 22 2 13 21 11 13 3 11"></polygon></svg>
					<span>Petunjuk Arah Maps</span>
				</a>

				<button type="button" onclick="cmdCopyAddress()" class="cmd-btn cmd-btn--ghost" id="cmd-btn-copy-address" title="Salin Alamat Lengkap Gerai">
					<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>
					<span>Salin Alamat</span>
				</button>

				<button type="button" onclick="cmdShareOutlet()" class="cmd-btn cmd-btn--ghost" title="Bagikan Info Gerai">
					<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="18" cy="5" r="3"></circle><circle cx="6" cy="12" r="3"></circle><circle cx="18" cy="19" r="3"></circle><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"></line><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"></line></svg>
					<span>Bagikan</span>
				</button>
			</div>

		</div>
	</header>

	<!-- STOREFRONT MOSAIC GALLERY (BENTO RETAIL STYLE - NO CLUTTER TAGS) -->
	<?php
	$photo_main = ! empty( $gallery_items[0] ) ? $gallery_items[0] : array( 'url' => $img_url, 'title' => $outlet['name'], 'desc' => 'Foto Gerai Resmi Cleanique Mart' );
	$photo_2    = isset( $gallery_items[1] ) ? $gallery_items[1] : null;
	$photo_3    = isset( $gallery_items[2] ) ? $gallery_items[2] : null;
	$photo_4    = isset( $gallery_items[3] ) ? $gallery_items[3] : null;
	$total_photos = count( $gallery_items );
	?>
	<section class="cmd-mosaic-section">
		<div class="cmd-container">
			<div class="cmd-mosaic-grid cm-gallery-grid" data-gallery="mitra-gallery" id="cmd-outlet-gallery">
				
				<!-- Foto Utama Besar (Left) -->
				<div class="cmd-mosaic-left">
					<a href="<?php echo esc_url( $photo_main['url'] ); ?>" class="cm-lightbox-trigger" data-title="<?php echo esc_attr( $photo_main['title'] ); ?>" data-desc="<?php echo esc_attr( isset( $photo_main['desc'] ) ? $photo_main['desc'] : '' ); ?>" title="Lihat Foto: <?php echo esc_attr( $photo_main['title'] ); ?>">
						<img src="<?php echo esc_url( $photo_main['url'] ); ?>" alt="<?php echo esc_attr( $photo_main['title'] ); ?>" loading="eager">
					</a>
				</div>

				<!-- Secondary Tiles (Right) -->
				<div class="cmd-mosaic-right">
					<?php if ( $photo_2 ) : ?>
					<div class="cmd-mosaic-tile">
						<a href="<?php echo esc_url( $photo_2['url'] ); ?>" class="cm-lightbox-trigger" data-title="<?php echo esc_attr( $photo_2['title'] ); ?>" data-desc="<?php echo esc_attr( isset( $photo_2['desc'] ) ? $photo_2['desc'] : '' ); ?>" title="<?php echo esc_attr( $photo_2['title'] ); ?>">
							<img src="<?php echo esc_url( $photo_2['url'] ); ?>" alt="<?php echo esc_attr( $photo_2['title'] ); ?>" loading="lazy">
						</a>
					</div>
					<?php endif; ?>

					<div class="cmd-mosaic-subgrid">
						<?php if ( $photo_3 ) : ?>
						<div class="cmd-mosaic-tile">
							<a href="<?php echo esc_url( $photo_3['url'] ); ?>" class="cm-lightbox-trigger" data-title="<?php echo esc_attr( $photo_3['title'] ); ?>" data-desc="<?php echo esc_attr( isset( $photo_3['desc'] ) ? $photo_3['desc'] : '' ); ?>" title="<?php echo esc_attr( $photo_3['title'] ); ?>">
								<img src="<?php echo esc_url( $photo_3['url'] ); ?>" alt="<?php echo esc_attr( $photo_3['title'] ); ?>" loading="lazy">
							</a>
						</div>
						<?php endif; ?>

						<?php if ( $photo_4 ) : ?>
						<div class="cmd-mosaic-tile">
							<a href="<?php echo esc_url( $photo_4['url'] ); ?>" class="cm-lightbox-trigger" data-title="<?php echo esc_attr( $photo_4['title'] ); ?>" data-desc="<?php echo esc_attr( isset( $photo_4['desc'] ) ? $photo_4['desc'] : '' ); ?>" title="<?php echo esc_attr( $photo_4['title'] ); ?>">
								<img src="<?php echo esc_url( $photo_4['url'] ); ?>" alt="<?php echo esc_attr( $photo_4['title'] ); ?>" loading="lazy">
								
								<?php if ( $total_photos > 4 ) : ?>
								<div class="cmd-mosaic-more-overlay">
									<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
									<span>+<?php echo ( $total_photos - 3 ); ?> Foto Lainnya</span>
									<small>Lihat Semua (<?php echo $total_photos; ?> Foto)</small>
								</div>
								<?php else : ?>
								<div class="cmd-mosaic-badge-all">
									<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
									<span>Lihat Semua Foto (<?php echo $total_photos; ?>)</span>
								</div>
								<?php endif; ?>
							</a>
						</div>
						<?php endif; ?>
					</div>
				</div>

				<!-- Hidden triggers for remaining gallery photos so carousel navigates through all of them -->
				<?php if ( $total_photos > 4 ) : ?>
				<div class="cmd-hidden-gallery-items" style="display:none;" aria-hidden="true">
					<?php for ( $i = 4; $i < $total_photos; $i++ ) : 
						$p = $gallery_items[$i];
					?>
						<a href="<?php echo esc_url( $p['url'] ); ?>" class="cm-lightbox-trigger" data-title="<?php echo esc_attr( $p['title'] ); ?>" data-desc="<?php echo esc_attr( isset( $p['desc'] ) ? $p['desc'] : '' ); ?>" title="<?php echo esc_attr( $p['title'] ); ?>"></a>
					<?php endfor; ?>
				</div>
				<?php endif; ?>

			</div>
		</div>
	</section>

	<!-- MAIN CONTENT (2 COLUMNS) -->
	<section class="cmd-body-section">
		<div class="cmd-container">
			<div class="cmd-layout-grid">

				<!-- KOLOM KIRI (KONTEN & LAYANAN GERAI - NO CARD BOX) -->
				<div class="cmd-main-col">

					<!-- Tentang Gerai & Layanan Lengkap -->
					<div class="cmd-about-block">
						<h2 class="cmd-section-title">Tentang Gerai Cleanique Mart <?php echo esc_html( $outlet['city'] ); ?></h2>

						<div class="cmd-about-text">
							<p style="margin: 0;">
								Gerai resmi <strong><?php echo esc_html( $outlet['name'] ); ?></strong> merupakan stasiun pengisian ulang (<em>refill station</em>) sabun curah ramah lingkungan dan penyedia kebutuhan kimia laundry berstandar pabrik langsung. Kami melayani kebutuhan harian rumah tangga, pengusaha laundry kiloan, kos-kosan, hingga instansi di wilayah <strong><?php echo esc_html( $outlet['city'] ); ?></strong> dan sekitarnya.
							</p>
							<p style="margin: 0;">
								Seluruh formulasi produk Cleanique Mart diproduksi dengan izin edar resmi <strong>PKRT Kemenkes RI</strong> dengan daya bersih tinggi, lembut di tangan, aman untuk mesin cuci, serta ramah lingkungan. Pelanggan bebas membawa wadah botol atau jerigen sendiri untuk berhemat hingga 50% sekaligus memangkas sampah plastik sekali pakai.
							</p>

							<?php if ( ! empty( $outlet['content'] ) ) : ?>
							<div style="margin-top: 6px; padding-top: 14px; border-top: 1px dashed var(--cmd-border);">
								<?php echo wp_kses_post( wpautop( $outlet['content'] ) ); ?>
							</div>
							<?php endif; ?>
						</div>

						<!-- Layanan & Fasilitas Gerai -->
						<?php 
						$services_list   = ! empty( $outlet['services'] ) && is_array( $outlet['services'] ) ? $outlet['services'] : array();
						$facilities_list = ! empty( $outlet['facilities'] ) && is_array( $outlet['facilities'] ) ? $outlet['facilities'] : array();
						if ( ! empty( $services_list ) || ! empty( $facilities_list ) ) :
						?>
						<div class="cmd-features-split">
							
							<?php if ( ! empty( $services_list ) ) : ?>
							<div>
								<div class="cmd-feature-heading">Layanan Gerai</div>
								<ul class="cmd-checklist">
									<?php foreach ( $services_list as $svc ) : ?>
										<li>
											<svg class="cmd-check-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
											<span><?php echo esc_html( $svc ); ?></span>
										</li>
									<?php endforeach; ?>
								</ul>
							</div>
							<?php endif; ?>

							<?php if ( ! empty( $facilities_list ) ) : ?>
							<div>
								<div class="cmd-feature-heading">Fasilitas &amp; Kemudahan</div>
								<ul class="cmd-checklist">
									<?php foreach ( $facilities_list as $fac ) : ?>
										<li>
											<svg class="cmd-check-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
											<span><?php echo esc_html( $fac ); ?></span>
										</li>
									<?php endforeach; ?>
								</ul>
							</div>
							<?php endif; ?>

						</div>
						<?php endif; ?>
					</div>
				</div><!-- /.cmd-main-col -->

				<!-- KOLOM KANAN (SIDEBAR ACTION & VISITING HUB - UNIFIED CARD) -->
				<aside class="cmd-sidebar-sticky">

					<div class="cmd-side-card">
						<!-- Informasi Kunjungan Gerai -->
						<div>
							<div class="cmd-side-heading" style="margin-bottom: 14px;">Informasi Kunjungan</div>
							<div class="cmd-side-info-list">
								<!-- Jam Buka -->
								<div class="cmd-side-info-item">
									<svg class="cmd-side-info-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
									<div>
										<div class="cmd-side-info-label">Jam Operasional</div>
										<div class="cmd-side-info-val"><?php echo esc_html( $outlet['hours'] ); ?></div>
									</div>
								</div>

								<!-- Telepon / WhatsApp -->
								<div class="cmd-side-info-item">
									<svg class="cmd-side-info-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 13a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.62 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 9.91a16 16 0 0 0 6.56 6.56l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
									<div>
										<div class="cmd-side-info-label">WhatsApp / Telepon</div>
										<div class="cmd-side-info-val"><?php echo esc_html( $outlet['phone'] ); ?></div>
									</div>
								</div>

								<!-- Alamat Lengkap -->
								<div class="cmd-side-info-item">
									<svg class="cmd-side-info-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
									<div>
										<div class="cmd-side-info-label">Alamat Lengkap</div>
										<div class="cmd-side-info-val" style="font-size: 13px; font-weight: 500;"><?php echo esc_html( $outlet['addr'] ); ?></div>
										<?php if ( ! empty( $outlet['landmark'] ) ) : ?>
											<div style="font-size: 12px; color: var(--cmd-muted); margin-top: 3px;">
												<em>Patokan: <?php echo esc_html( $outlet['landmark'] ); ?></em>
											</div>
										<?php endif; ?>
									</div>
								</div>
							</div>

							<!-- Action Buttons in Sidebar -->
							<div class="cmd-side-actions">
								<a href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener noreferrer" class="cmd-btn cmd-btn--primary-wa" style="width: 100%; box-sizing: border-box; padding: 12px 18px; font-size: 14px;">
									<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 2C6.477 2 2 6.477 2 12c0 1.89.525 3.66 1.438 5.168L2 22l4.978-1.304A9.96 9.96 0 0 0 12 22c5.523 0 10-4.477 10-10S17.523 2 12 2zm0 18a7.96 7.96 0 0 1-4.076-1.113l-.292-.174-3.038.796.812-2.965-.19-.305A7.96 7.96 0 0 1 4 12c0-4.411 3.589-8 8-8s8 3.589 8 8-3.589 8-8 8z"/></svg>
									<span>Chat WhatsApp Sekarang</span>
								</a>

								<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px;">
									<a href="<?php echo esc_url( $maps_url ); ?>" target="_blank" rel="noopener noreferrer" class="cmd-btn cmd-btn--outline-maps" style="padding: 9px 12px; font-size: 13px;">
										<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="3 11 22 2 13 21 11 13 3 11"></polygon></svg>
										<span>Rute Maps</span>
									</a>

									<button type="button" onclick="cmdCopyAddress()" class="cmd-btn cmd-btn--ghost" style="padding: 9px 12px; font-size: 13px;">
										<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>
										<span>Salin Alamat</span>
									</button>
								</div>
							</div>
						</div>

						<!-- PEMESANAN ONLINE / MARKETPLACE (JIKA ADA) -->
						<?php if ( ! empty( $shopee_meta ) || ! empty( $tiktok_shop_meta ) ) : ?>
						<div style="padding-top: 18px; border-top: 1px solid var(--cmd-border);">
							<div class="cmd-side-heading" style="margin-bottom: 12px;">Beli Online di Marketplace</div>
							<div class="cmd-market-links">
								<?php if ( ! empty( $shopee_meta ) ) : 
									$shopee_side_link = ( strpos( $shopee_meta, 'http' ) === 0 ) ? $shopee_meta : ( 'https://shopee.co.id/search?keyword=' . urlencode( $shopee_meta ) );
									$shopee_side_lbl  = ! empty( $shopee_name_meta ) ? $shopee_name_meta : ( ( strpos( $shopee_meta, 'http' ) === 0 ) ? 'Shopee Store' : $shopee_meta );
								?>
								<a href="<?php echo esc_url( $shopee_side_link ); ?>" target="_blank" rel="noopener noreferrer" class="cmd-market-btn cmd-market-btn--shopee">
									<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M19.9 8.2l-2.4-5.3c-.3-.7-1-1.1-1.8-1.1H8.3c-.8 0-1.5.4-1.8 1.1L4.1 8.2c-.7 1.5-.1 3.2 1.3 4v6.8c0 1.1.9 2 2 2h9.2c1.1 0 2-.9 2-2v-6.8c1.4-.8 2-2.5 1.3-4zm-11.6-4h7.4l1.6 3.6c.1.3 0 .7-.3.9-.3.2-.7.2-1 0L14.2 6.5l-.8 1.6c-.3.5-.9.9-1.5.9s-1.2-.4-1.5-.9L9.6 6.5 7.8 8.7c-.3.2-.7.2-1 0-.3-.2-.4-.6-.3-.9l1.8-3.6zM17 19.5H7v-6.2c.6.4 1.3.7 2 .7.9 0 1.8-.4 2.4-1.1.6.7 1.5 1.1 2.4 1.1.7 0 1.4-.3 2-.7v6.2z"/></svg>
									<span>Shopee: <?php echo esc_html( $shopee_side_lbl ); ?></span>
								</a>
								<?php endif; ?>

								<?php if ( ! empty( $tiktok_shop_meta ) || ! empty( $outlet['tiktok'] ) ) : 
									$tt_side_handle = ! empty( $tiktok_shop_meta ) ? $tiktok_shop_meta : basename( parse_url( $outlet['tiktok'], PHP_URL_PATH ) );
									$tt_side_link   = ( strpos( $tt_side_handle, 'http' ) === 0 ) ? $tt_side_handle : ( 'https://www.tiktok.com/@' . ltrim( $tt_side_handle, '@' ) );
								?>
								<a href="<?php echo esc_url( $tt_side_link ); ?>" target="_blank" rel="noopener noreferrer" class="cmd-market-btn cmd-market-btn--tiktok">
									<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64c.298-.002.595.042.88.13V9.4a6.33 6.33 0 0 0-1-.08A6.34 6.34 0 0 0 3 15.66a6.34 6.34 0 0 0 10.86 4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-2.04-.52 4.79 4.79 0 0 1-1-.87l1.04-.79c.92.83 2.1 1.3 3.32 1.33v-3.4c-.12-.02-.24-.03-.36-.04z"/></svg>
									<span>TikTok: @<?php echo esc_html( ltrim( $tt_side_handle, '@' ) ); ?></span>
								</a>
								<?php endif; ?>
							</div>
						</div>
						<?php endif; ?>

						<!-- MEDIA SOSIAL RESMI GERAI -->
						<div style="padding-top: 18px; border-top: 1px solid var(--cmd-border);">
							<div class="cmd-side-heading" style="margin-bottom: 12px;">Sosmed Resmi Gerai</div>
							<div class="cmd-social-grid">
								<a href="<?php echo esc_url( $ig_url ); ?>" target="_blank" rel="noopener noreferrer" class="cmd-social-pill cmd-social-pill--ig" title="Instagram Resmi">
									<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
									<span>IG</span>
								</a>
								<a href="<?php echo esc_url( $tiktok_url ); ?>" target="_blank" rel="noopener noreferrer" class="cmd-social-pill cmd-social-pill--tt" title="TikTok Resmi">
									<svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64c.298-.002.595.042.88.13V9.4a6.33 6.33 0 0 0-1-.08A6.34 6.34 0 0 0 3 15.66a6.34 6.34 0 0 0 10.86 4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-2.04-.52 4.79 4.79 0 0 1-1-.87l1.04-.79c.92.83 2.1 1.3 3.32 1.33v-3.4c-.12-.02-.24-.03-.36-.04z"/></svg>
									<span>TikTok</span>
								</a>
								<a href="<?php echo esc_url( $fb_url ); ?>" target="_blank" rel="noopener noreferrer" class="cmd-social-pill cmd-social-pill--fb" title="Facebook Resmi">
									<svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
									<span>FB</span>
								</a>
							</div>
						</div>

						<!-- BAGIKAN GERAI INI -->
						<div style="padding-top: 18px; border-top: 1px solid var(--cmd-border);">
							<div class="cmd-side-heading" style="margin-bottom: 12px;">Bagikan Halaman Ini</div>
							<div class="cmd-share-grid">
								<!-- WhatsApp -->
								<a href="https://api.whatsapp.com/send?text=<?php echo urlencode( $share_wa_text ); ?>" target="_blank" rel="noopener noreferrer" class="cmd-share-icon-btn" title="Bagikan ke WhatsApp" style="color: #16a34a;">
									<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 2C6.477 2 2 6.477 2 12c0 1.89.525 3.66 1.438 5.168L2 22l4.978-1.304A9.96 9.96 0 0 0 12 22c5.523 0 10-4.477 10-10S17.523 2 12 2zm0 18a7.96 7.96 0 0 1-4.076-1.113l-.292-.174-3.038.796.812-2.965-.19-.305A7.96 7.96 0 0 1 4 12c0-4.411 3.589-8 8-8s8 3.589 8 8-3.589 8-8 8z"/></svg>
								</a>
								<!-- Facebook -->
								<a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode( $canonical_url ); ?>" target="_blank" rel="noopener noreferrer" class="cmd-share-icon-btn" title="Bagikan ke Facebook" style="color: #1877f2;">
									<svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
								</a>
								<!-- X / Twitter -->
								<a href="https://twitter.com/intent/tweet?text=<?php echo urlencode( $share_title ); ?>&url=<?php echo urlencode( $canonical_url ); ?>" target="_blank" rel="noopener noreferrer" class="cmd-share-icon-btn" title="Bagikan ke X">
									<svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
								</a>
								<!-- Copy Link -->
								<button type="button" onclick="cmdCopyLink()" class="cmd-share-icon-btn" title="Salin Tautan">
									<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path></svg>
								</button>
							</div>
						</div>
					</div>

					<!-- KEMBALI KE DIREKTORI MITRA -->
					<a href="<?php echo esc_url( $back_url ); ?>" class="cmd-btn-back">
						<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"></polyline></svg>
						<span>Lihat Semua Mitra Lainnya</span>
					</a>

				</aside><!-- /.cmd-sidebar-sticky -->

			</div><!-- /.cmd-layout-grid -->
		</div><!-- /.cmd-container -->
	</section><!-- /.cmd-body-section -->

	<!-- SECTION 2: KATALOG PRODUK SIAP ISI ULANG (CLEAN SECTION - NO CARD WRAPPER, NO BADGES) -->
	<section class="cmd-section cmd-section-products">
		<div class="cmd-container">
			<div style="display: flex; justify-content: space-between; align-items: flex-end; gap: 20px; flex-wrap: wrap; margin-bottom: 24px;">
				<div>
					<h2 class="cmd-section-title">Produk Siap Isi Ulang di Gerai Ini</h2>
					<p class="cmd-section-subtitle" style="margin-bottom: 0;">
						Tersedia dalam kemasan eceran per liter, botol jerigen 5L, atau bebas bawa wadah sendiri dari rumah:
					</p>
				</div>
				<a href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener noreferrer" class="cmd-btn cmd-btn--primary-wa" style="padding: 10px 18px; font-size: 13.5px;">
					<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 2C6.477 2 2 6.477 2 12c0 1.89.525 3.66 1.438 5.168L2 22l4.978-1.304A9.96 9.96 0 0 0 12 22c5.523 0 10-4.477 10-10S17.523 2 12 2zm0 18a7.96 7.96 0 0 1-4.076-1.113l-.292-.174-3.038.796.812-2.965-.19-.305A7.96 7.96 0 0 1 4 12c0-4.411 3.589-8 8-8s8 3.589 8 8-3.589 8-8 8z"/></svg>
					<span>Tanya Stok Produk</span>
				</a>
			</div>

			<div class="cmd-products-grid">
				<div class="cmd-product-item">
					<div class="cmd-product-name">Deterjen Matic Cair</div>
					<p class="cmd-product-desc">Rendah busa, menjaga mesin cuci awet, daya bersih ekstra cepat rontokkan noda membandel.</p>
				</div>
				<div class="cmd-product-item">
					<div class="cmd-product-name">Softener Pelembut Pakaian</div>
					<p class="cmd-product-desc">Serat kain lembut halus, wangi tahan lama, serta membuat pakaian mudah disetrika licin.</p>
				</div>
				<div class="cmd-product-item">
					<div class="cmd-product-name">Cuci Piring Jeruk Nipis</div>
					<p class="cmd-product-desc">Formula kental angkat lemak membandel seketika, busa melimpah, dan kesat higienis.</p>
				</div>
				<div class="cmd-product-item">
					<div class="cmd-product-name">Karbol Sereh &amp; Wangi</div>
					<p class="cmd-product-desc">Disinfektan lantai alami, basmi kuman &amp; bakteri, usir serangga dengan aroma herbal segar.</p>
				</div>
				<div class="cmd-product-item">
					<div class="cmd-product-name">Hand Soap Lembut</div>
					<p class="cmd-product-desc">Sabun cuci tangan lembut busa melimpah, wangi buah segar, cocok untuk rumah tangga &amp; resto.</p>
				</div>
				<div class="cmd-product-item">
					<div class="cmd-product-name">Parfum Laundry Grade A</div>
					<p class="cmd-product-desc">Bibit parfum wangi awet (Sakura, Ocean Fresh, Snappy, Akasia, Lily, Molto Blue, dll.).</p>
				</div>
			</div>
		</div>
	</section>

	<!-- SECTION 3: VIDEO LIPUTAN (JIKA ADA) -->
	<?php if ( ! empty( $video_embed_meta ) || ! empty( $ig_post_meta ) ) : ?>
	<section class="cmd-section cmd-section-video">
		<div class="cmd-container">
			<h2 class="cmd-section-title">Video Liputan &amp; Suasana Gerai <?php echo esc_html( $outlet['city'] ); ?></h2>
			<p class="cmd-section-subtitle">Review nyata pelanggan dan dokumentasi langsung stasiun pengisian ulang sabun:</p>

			<div class="cmd-video-grid">
				<?php if ( ! empty( $video_embed_meta ) ) : ?>
				<div class="cmd-video-card">
					<div class="cmd-video-label">
						<svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64c.298-.002.595.042.88.13V9.4a6.33 6.33 0 0 0-1-.08A6.34 6.34 0 0 0 3 15.66a6.34 6.34 0 0 0 10.86 4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-2.04-.52 4.79 4.79 0 0 1-1-.87l1.04-.79c.92.83 2.1 1.3 3.32 1.33v-3.4c-.12-.02-.24-.03-.36-.04z"/></svg>
						<span>Liputan TikTok Gerai</span>
					</div>
					<div class="cmd-video-frame-wrap">
						<?php echo $video_embed_meta; ?>
					</div>
				</div>
				<?php endif; ?>

				<?php if ( ! empty( $ig_post_meta ) ) : 
					$clean_ig_url = strtok( $ig_post_meta, '?' );
					if ( substr( $clean_ig_url, -1 ) !== '/' ) {
						$clean_ig_url .= '/';
					}
				?>
				<div class="cmd-video-card">
					<div class="cmd-video-label" style="color: #db2777;">
						<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
						<span>Postingan Video Instagram</span>
					</div>
					<div class="cmd-video-frame-wrap">
						<blockquote class="instagram-media" data-instgrm-permalink="<?php echo esc_url( $clean_ig_url ); ?>" data-instgrm-version="14" style="background:#FFF; border:0; border-radius:12px; box-shadow:0 0 1px 0 rgba(0,0,0,0.5),0 1px 10px 0 rgba(0,0,0,0.15); margin: 1px; max-width:360px; min-width:280px; padding:0; width:99.375%;">
							<div style="padding:16px;">
								<a href="<?php echo esc_url( $clean_ig_url ); ?>" style="color:#000; font-family:Arial,sans-serif; font-size:14px; text-decoration:none;" target="_blank">Lihat video liputan di Instagram &rarr;</a>
							</div>
						</blockquote>
						<script async src="//www.instagram.com/embed.js"></script>
					</div>
				</div>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<!-- SECTION 4: PETA LOKASI & PETUNJUK ARAH (NO CARD WRAPPER, NO TAG BADGES) -->
	<section class="cmd-section cmd-section-location">
		<div class="cmd-container">
			<h2 class="cmd-section-title">Peta Lokasi &amp; Petunjuk Arah</h2>
			<p class="cmd-section-subtitle">Kunjungi langsung depot sabun Cleanique Mart untuk pengisian hemat &amp; cepat:</p>

			<div class="cmd-location-split-grid">
				
				<!-- Sisi Kiri: Informasi Alamat & Akses -->
				<div class="cmd-location-info-pane">
					<div class="cmd-loc-detail-box">
						<div class="cmd-loc-row">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" class="cmd-loc-row-icon"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
							<div>
								<div class="cmd-loc-label">Alamat Lengkap:</div>
								<div class="cmd-loc-text"><?php echo esc_html( $outlet['addr'] ); ?></div>
							</div>
						</div>

						<?php if ( ! empty( $outlet['landmark'] ) ) : ?>
						<div class="cmd-loc-row">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" class="cmd-loc-row-icon"><circle cx="12" cy="12" r="10"></circle><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"></polygon></svg>
							<div>
								<div class="cmd-loc-label">Patokan / Akses Mudah:</div>
								<div class="cmd-loc-text" style="color: #0369a1; font-weight: 700;"><?php echo esc_html( $outlet['landmark'] ); ?></div>
							</div>
						</div>
						<?php endif; ?>

						<div class="cmd-loc-row">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" class="cmd-loc-row-icon"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
							<div>
								<div class="cmd-loc-label">Jam Operasional:</div>
								<div class="cmd-loc-text"><?php echo esc_html( $outlet['hours'] ); ?></div>
							</div>
						</div>
					</div>

					<div class="cmd-location-btns">
						<a href="<?php echo esc_url( $maps_url ); ?>" target="_blank" rel="noopener noreferrer" class="cmd-btn cmd-btn--outline-maps" style="padding: 12px 20px; font-size: 13.5px;">
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="3 11 22 2 13 21 11 13 3 11"></polygon></svg>
							<span>Buka Rute di Google Maps &rarr;</span>
						</a>
						<button type="button" onclick="cmdCopyAddress()" class="cmd-btn cmd-btn--ghost" style="padding: 12px 18px; font-size: 13.5px;">
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>
							<span>Salin Alamat</span>
						</button>
					</div>
				</div>

				<!-- Sisi Kanan: Embedded Responsive Map -->
				<div class="cmd-location-map-pane">
					<?php if ( ! empty( $outlet['maps_embed'] ) && strpos( $outlet['maps_embed'], '<iframe' ) !== false ) : ?>
						<?php echo preg_replace( '/<iframe/i', '<iframe style="width:100% !important; height:100% !important; min-height:380px !important; border:0 !important; display:block !important;"', $outlet['maps_embed'] ); ?>
					<?php else : 
						$embed_query = ! empty( $outlet['maps_query'] ) && ! filter_var( $outlet['maps_query'], FILTER_VALIDATE_URL ) ? $outlet['maps_query'] : ( ! empty( $outlet['addr'] ) ? ( $outlet['name'] . ' ' . $outlet['addr'] ) : $outlet['name'] );
					?>
						<iframe 
							src="https://maps.google.com/maps?q=<?php echo urlencode( $embed_query ); ?>&t=&z=15&ie=UTF8&iwloc=&output=embed" 
							width="100%" 
							height="100%" 
							style="min-height: 380px; width: 100%; border: 0; display: block;"
							allowfullscreen="" 
							loading="lazy" 
							referrerpolicy="no-referrer-when-downgrade">
						</iframe>
					<?php endif; ?>
				</div>

			</div>
		</div>
	</section>

	<!-- SECTION 5: TESTIMONI RESMI (JIKA ADA) -->
	<?php if ( ! empty( $testimonial_meta ) ) : ?>
	<section class="cmd-section-full cmd-section-testimonial">
		<div class="cmd-container">
			<div class="cmd-testimonial-card">
				<div class="cmd-quote-watermark">“</div>
				<div class="cmd-stars">★★★★★</div>
				<div class="cmd-quote-text">
					“<?php echo nl2br( esc_html( $testimonial_meta ) ); ?>”
				</div>
				<div class="cmd-author-row">
					<div class="cmd-author-avatar">
						<?php echo esc_html( strtoupper( substr( $outlet['city'], 0, 1 ) ) ); ?>
					</div>
					<div>
						<div style="font-weight: 800; font-size: 14.5px; color: var(--cmd-dark);"><?php echo esc_html( $outlet['name'] ); ?></div>
						<div style="font-size: 12.5px; color: var(--cmd-muted);">Mitra Resmi Cleanique Mart &bull; <?php echo esc_html( $outlet['city'] ); ?></div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<!-- SECTION 6: REASSURANCE CLOSING BANNER -->
	<section class="cmd-section-full cmd-section-footer-cta">
		<div class="cmd-container">
			<div class="cmd-footer-cta">
				<h3>Ingin Membuka Depot Sabun Cleanique Mart di Kota Anda?</h3>
				<p>
					Bergabunglah menjadi mitra resmi Cleanique Mart. Peluang bisnis kebutuhan pokok harian dengan margin tinggi, tanpa biaya royalti, dan didukung penuh pasokan bahan baku langsung berstandar Kemenkes RI.
				</p>
				<div class="cmd-footer-cta-btns">
					<a href="<?php echo esc_url( home_url( '/kemitraan-cleanique-mart/' ) ); ?>" class="cmd-btn" style="background: #ffffff; color: var(--cmd-dark); font-weight: 800; padding: 12px 24px;">
						Pelajari Paket Kemitraan &rarr;
					</a>
					<a href="<?php echo esc_url( cleaniquemart_get_wa_url( 'Halo Cleanique Mart, saya tertarik membuka cabang kemitraan depot sabun di kota saya.' ) ); ?>" target="_blank" rel="noopener noreferrer" class="cmd-btn cmd-btn--primary-wa" style="padding: 12px 24px;">
						<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 2C6.477 2 2 6.477 2 12c0 1.89.525 3.66 1.438 5.168L2 22l4.978-1.304A9.96 9.96 0 0 0 12 22c5.523 0 10-4.477 10-10S17.523 2 12 2zm0 18a7.96 7.96 0 0 1-4.076-1.113l-.292-.174-3.038.796.812-2.965-.19-.305A7.96 7.96 0 0 1 4 12c0-4.411 3.589-8 8-8s8 3.589 8 8-3.589 8-8 8z"/></svg>
						<span>Konsultasi via WhatsApp</span>
					</a>
				</div>
			</div>
		</div>
	</section>

</main>

<!-- Modern Toast Notification -->
<div id="cmd-toast" role="status" aria-live="polite">
	<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
	<span id="cmd-toast-msg">Teks berhasil disalin!</span>
</div>

<script>
function cmdShowToast(msg) {
	var toast = document.getElementById('cmd-toast');
	var msgEl = document.getElementById('cmd-toast-msg');
	if (msgEl && msg) {
		msgEl.textContent = msg;
	}
	toast.classList.add('show');
	setTimeout(function() {
		toast.classList.remove('show');
	}, 2600);
}

function cmdCopyAddress() {
	var addr = <?php echo wp_json_encode( $outlet['name'] . ' - ' . $outlet['addr'] ); ?>;
	if (navigator.clipboard && window.isSecureContext) {
		navigator.clipboard.writeText(addr).then(function() {
			cmdShowToast('Alamat gerai berhasil disalin ke clipboard!');
		}).catch(function() {
			cmdFallbackCopy(addr, 'Alamat gerai berhasil disalin!');
		});
	} else {
		cmdFallbackCopy(addr, 'Alamat gerai berhasil disalin!');
	}
}

function cmdCopyLink() {
	var url = <?php echo wp_json_encode( $canonical_url ); ?>;
	if (navigator.clipboard && window.isSecureContext) {
		navigator.clipboard.writeText(url).then(function() {
			cmdShowToast('Tautan gerai berhasil disalin!');
		}).catch(function() {
			cmdFallbackCopy(url, 'Tautan gerai berhasil disalin!');
		});
	} else {
		cmdFallbackCopy(url, 'Tautan gerai berhasil disalin!');
	}
}

function cmdFallbackCopy(text, successMsg) {
	var textarea = document.createElement('textarea');
	textarea.value = text;
	textarea.style.position = 'fixed';
	textarea.style.left = '-999999px';
	document.body.appendChild(textarea);
	textarea.focus();
	textarea.select();
	try {
		document.execCommand('copy');
		cmdShowToast(successMsg);
	} catch (err) {
		cmdShowToast('Silakan salin manual: ' + text);
	}
	document.body.removeChild(textarea);
}

function cmdShareOutlet() {
	var shareData = {
		title: <?php echo wp_json_encode( $outlet['name'] . ' - Cleanique Mart' ); ?>,
		text: <?php echo wp_json_encode( 'Pusat Isi Ulang Sabun Curah Resmi di ' . $outlet['city'] . ' - ' . $outlet['name'] ); ?>,
		url: <?php echo wp_json_encode( $canonical_url ); ?>
	};
	if (navigator.share) {
		navigator.share(shareData).catch(function() {});
	} else {
		cmdCopyLink();
	}
}
</script>

<?php
get_footer();


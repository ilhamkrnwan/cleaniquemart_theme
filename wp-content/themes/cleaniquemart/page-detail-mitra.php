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
		'name'       => 'Cleanique Mart Pacitan 1',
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
		'name'       => 'Cleanique Mart Pacitan 2',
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
	if ( $o['id'] === $mitra_id || ( isset( $o['slug'] ) && $o['slug'] === $mitra_id ) ) {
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

$gallery_items = function_exists( 'cleaniquemart_get_outlet_gallery_items' ) ? cleaniquemart_get_outlet_gallery_items( $outlet, $img_dir ) : array();
?>

<style>
.cm-outlet-gallery-item {
	transition: all 0.25s ease;
}
.cm-outlet-gallery-item:hover {
	transform: translateY(-3px);
	box-shadow: 0 10px 24px rgba(12, 0, 255, 0.14) !important;
	border-color: #0c00ff !important;
}
.cm-outlet-gallery-item img {
	transition: transform 0.4s ease;
}
.cm-outlet-gallery-item:hover img {
	transform: scale(1.05);
}
.cm-hero-main-photo img {
	transition: transform 0.4s ease;
}
.cm-hero-main-photo:hover img {
	transform: scale(1.02);
}
@media (max-width: 680px) {
	.cm-outlet-gallery-grid {
		grid-template-columns: 1fr !important;
		gap: 14px !important;
	}
	.cm-outlet-gallery-item {
		height: 220px !important;
	}
	.cm-detail-mitra-grid {
		grid-template-columns: 1fr !important;
	}
}
</style>

<main id="main-content" class="oxygen-main-content">

	<!-- Hero Section -->
	<section style="background:linear-gradient(135deg, #0c00ff 0%, #06007a 100%);padding:64px 20px 80px;position:relative;overflow:hidden;">
		<div style="position:absolute;inset:0;background:url('<?php echo esc_url( $img_url ); ?>') center/cover no-repeat;opacity:0.12;"></div>
		<div style="max-width:1160px;margin:0 auto;position:relative;z-index:2;">
			<!-- Breadcrumb -->
			<nav style="margin-bottom:24px;font-size:13px;color:rgba(255,255,255,0.7);display:flex;align-items:center;gap:6px;flex-wrap:wrap;">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="color:rgba(255,255,255,0.7);text-decoration:none;transition:color 0.2s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='rgba(255,255,255,0.7)'">Beranda</a>
				<span>›</span>
				<a href="<?php echo esc_url( $back_url ); ?>" style="color:rgba(255,255,255,0.7);text-decoration:none;transition:color 0.2s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='rgba(255,255,255,0.7)'">Mitra Cleanique Mart</a>
				<span>›</span>
				<span style="color:#ffffff;font-weight:600;"><?php echo esc_html( $outlet['name'] ); ?></span>
			</nav>

			<div style="display:flex;align-items:center;gap:10px;margin-bottom:16px;flex-wrap:wrap;">
				<span style="background:#0c00ff;color:#fff;padding:4px 14px;border-radius:999px;font-size:11.5px;font-weight:800;text-transform:uppercase;letter-spacing:0.8px;border:1px solid rgba(255,255,255,0.3);">
					<?php echo esc_html( $outlet['region_lbl'] ); ?>
				</span>
				<span style="background:rgba(22,163,74,0.9);color:#fff;padding:4px 14px;border-radius:999px;font-size:11.5px;font-weight:700;display:inline-flex;align-items:center;gap:5px;">
					<svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
					Mitra Resmi Terverifikasi
				</span>
				<span style="background:rgba(255,255,255,0.18);color:#fff;backdrop-filter:blur(4px);padding:4px 14px;border-radius:999px;font-size:11.5px;font-weight:600;border:1px solid rgba(255,255,255,0.25);">
					Izin PKRT Kemenkes RI
				</span>
			</div>

			<h1 style="font-family:'Lexend',sans-serif;font-size:clamp(26px,4vw,42px);font-weight:900;color:#ffffff;margin:0 0 12px 0;line-height:1.2;">
				<?php echo esc_html( $outlet['name'] ); ?>
			</h1>
			<p style="font-size:16px;color:#c7d2fe;margin:0 0 28px 0;display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
				<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
				<?php echo esc_html( $outlet['city'] ); ?>
			</p>

			<div style="display:flex;gap:12px;flex-wrap:wrap;">
				<a href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener noreferrer"
				   style="display:inline-flex;align-items:center;gap:8px;background:#25D366;color:#fff;padding:13px 26px;border-radius:999px;font-size:14px;font-weight:800;text-decoration:none;box-shadow:0 6px 20px rgba(37,211,102,0.4);">
					<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 2C6.477 2 2 6.477 2 12c0 1.89.525 3.66 1.438 5.168L2 22l4.978-1.304A9.96 9.96 0 0 0 12 22c5.523 0 10-4.477 10-10S17.523 2 12 2zm0 18a7.96 7.96 0 0 1-4.076-1.113l-.292-.174-3.038.796.812-2.965-.19-.305A7.96 7.96 0 0 1 4 12c0-4.411 3.589-8 8-8s8 3.589 8 8-3.589 8-8 8z"/></svg>
					Hubungi via WhatsApp
				</a>
				<a href="<?php echo esc_url( $maps_url ); ?>" target="_blank" rel="noopener noreferrer"
				   style="display:inline-flex;align-items:center;gap:8px;background:rgba(255,255,255,0.15);color:#fff;padding:13px 26px;border-radius:999px;font-size:14px;font-weight:700;text-decoration:none;border:1.5px solid rgba(255,255,255,0.4);backdrop-filter:blur(4px);">
					<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="3 11 22 2 13 21 11 13 3 11"></polygon></svg>
					Petunjuk Arah Maps
				</a>
			</div>
		</div>
	</section>

	<!-- Main Content -->
	<section style="background:#f8fafc;padding:56px 20px 80px;">
		<div style="max-width:1160px;margin:0 auto;">

			<!-- 2-Column Layout -->
			<div class="cm-detail-mitra-grid" style="display:grid;grid-template-columns:1fr 380px;gap:32px;align-items:start;">

				<!-- Kolom Kiri: Detail Lengkap -->
				<div style="display:flex;flex-direction:column;gap:24px;">

					<!-- Foto Outlet Utama -->
					<div style="background:#ffffff;border:1px solid #e2e8f0;border-radius:20px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,0.05);">
						<a href="<?php echo esc_url( $img_url ); ?>" 
						   class="cm-lightbox-trigger cm-hero-main-photo" 
						   data-title="<?php echo esc_attr( $outlet['name'] ); ?>" 
						   data-desc="Foto Gerai Resmi Cleanique Mart - <?php echo esc_attr( $outlet['city'] ); ?>"
						   title="<?php echo esc_attr( $outlet['name'] ); ?>"
						   style="position:relative;height:380px;overflow:hidden;background:#0f172a;display:block;text-decoration:none;">
							<img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $outlet['name'] ); ?>"
							     style="width:100%;height:100%;object-fit:cover;display:block;" loading="eager">
						</a>
					</div>

					<!-- Galeri Foto Outlet & Depot Sabun -->
					<?php if ( ! empty( $gallery_items ) ) : ?>
					<div class="cm-outlet-gallery-card" style="background:#ffffff;border:1px solid #e2e8f0;border-radius:20px;padding:28px;box-shadow:0 4px 20px rgba(0,0,0,0.04);">
						<div style="margin-bottom:20px;padding-bottom:14px;border-bottom:1px solid #f1f5f9;">
							<h2 style="font-family:'Lexend',sans-serif;font-size:18px;font-weight:800;color:#0f172a;margin:0;display:flex;align-items:center;gap:8px;">
								<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0c00ff" stroke-width="2.2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
								Galeri Foto Gerai &amp; Depot Sabun
							</h2>
						</div>

						<!-- Grid Foto 2x2 (Responsive) dengan Integrasi Lightbox Modal -->
						<div class="cm-gallery-grid cm-outlet-gallery-grid" style="display:grid;grid-template-columns:repeat(2, 1fr);gap:16px;">
							<?php foreach ( $gallery_items as $item ) : ?>
							<a href="<?php echo esc_url( $item['url'] ); ?>" 
							   class="cm-lightbox-trigger cm-outlet-gallery-item" 
							   data-title="<?php echo esc_attr( $item['title'] ); ?>" 
							   data-desc="<?php echo esc_attr( $item['desc'] ); ?>"
							   title="<?php echo esc_attr( $item['title'] ); ?>"
							   style="position:relative;display:block;height:210px;border-radius:14px;overflow:hidden;background:#0f172a;border:1px solid #e2e8f0;text-decoration:none;box-shadow:0 2px 10px rgba(0,0,0,0.05);">
								
								<img src="<?php echo esc_url( $item['url'] ); ?>" 
								     alt="<?php echo esc_attr( $item['title'] ); ?>" 
								     loading="lazy"
								     style="width:100%;height:100%;object-fit:cover;display:block;">

								<!-- Gradient Overlay & Clean Title Only -->
								<div style="position:absolute;bottom:0;left:0;right:0;padding:14px 16px;background:linear-gradient(to top, rgba(15,23,42,0.85) 0%, rgba(15,23,42,0.2) 65%, transparent 100%);color:#ffffff;pointer-events:none;">
									<div style="font-family:'Lexend',sans-serif;font-size:13.5px;font-weight:700;line-height:1.35;text-shadow:0 1px 3px rgba(0,0,0,0.6);">
										<?php echo esc_html( $item['title'] ); ?>
									</div>
								</div>
							</a>
							<?php endforeach; ?>
						</div>
					</div>
					<?php endif; ?>

					<!-- Artikel / Narasi Gerai -->
					<div style="background:#ffffff;border:1px solid #e2e8f0;border-radius:20px;padding:28px 32px;box-shadow:0 4px 20px rgba(0,0,0,0.04);">
						<h2 style="font-family:'Lexend',sans-serif;font-size:18px;font-weight:800;color:#0f172a;margin:0 0 16px 0;display:flex;align-items:center;gap:8px;padding-bottom:12px;border-bottom:1px solid #f1f5f9;">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#0c00ff" stroke-width="2.2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
							Tentang Gerai Cleanique Mart <?php echo esc_html( $outlet['city'] ); ?>
						</h2>

						<div style="font-size:14.5px;line-height:1.8;color:#475569;display:flex;flex-direction:column;gap:14px;">
							<p style="margin:0;">
								Gerai resmi <strong><?php echo esc_html( $outlet['name'] ); ?></strong> merupakan stasiun pengisian ulang (<em>refill station</em>) sabun curah dan penyedia kebutuhan chemical laundry berstandar pabrik langsung. Kami melayani kebutuhan harian rumah tangga, pemilik kos-kosan, hingga pelaku usaha laundry di wilayah <strong><?php echo esc_html( $outlet['city'] ); ?></strong> dan sekitarnya.
							</p>
							<p style="margin:0;">
								Dengan sistem isi ulang bawa wadah sendiri, Anda dapat menghemat pengeluaran sabun hingga 50% sekaligus membantu mengurangi sampah plastik sekali pakai. Seluruh produk kami telah memiliki izin edar resmi <strong>PKRT Kemenkes RI</strong> dengan formula berdaya bersih tinggi, ramah lingkungan, dan lembut di tangan.
							</p>
							<p style="margin:0;">
								Tersedia deterjen cair matic, softener pelembut pakaian, sabun cuci piring konsentrat, karbol wangi/sereh, hand soap, hingga lebih dari 30 koleksi varian parfum laundry tahan lama. Kami melayani pembelian eceran mulai 1 liter maupun pasokan jerigen partai besar untuk kebutuhan usaha.
							</p>
							<?php if ( ! empty( $outlet['content'] ) ) : ?>
							<div style="margin-top:6px;padding-top:12px;border-top:1px dashed #e2e8f0;">
								<?php echo wp_kses_post( wpautop( $outlet['content'] ) ); ?>
							</div>
							<?php endif; ?>
						</div>
					</div>

					<!-- Alamat & Lokasi -->
					<div style="background:#ffffff;border:1px solid #e2e8f0;border-radius:20px;padding:28px;box-shadow:0 4px 20px rgba(0,0,0,0.04);">
						<h2 style="font-family:'Lexend',sans-serif;font-size:18px;font-weight:800;color:#0f172a;margin:0 0 20px 0;display:flex;align-items:center;gap:8px;padding-bottom:14px;border-bottom:1px solid #f1f5f9;">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#0c00ff" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
							Lokasi &amp; Jam Operasional
						</h2>

						<div style="margin-bottom:16px;">
							<div style="font-size:12px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:8px;">Alamat Lengkap</div>
							<p style="font-size:14.5px;color:#1e293b;line-height:1.7;margin:0 0 10px 0;font-weight:500;">
								<?php echo esc_html( $outlet['addr'] ); ?>
							</p>
							<?php if ( ! empty( $outlet['landmark'] ) ) : ?>
							<div style="background:#eff6ff;border:1px solid #dbeafe;border-radius:10px;padding:10px 14px;font-size:13px;color:#334155;display:flex;align-items:flex-start;gap:8px;">
								<svg style="flex-shrink:0;margin-top:1px;color:#0c00ff;" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"></path><path d="M2 12h20"></path></svg>
								<span><strong>Patokan:</strong> <?php echo esc_html( $outlet['landmark'] ); ?></span>
							</div>
							<?php endif; ?>
						</div>

						<div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
							<div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:14px 16px;">
								<div style="font-size:11.5px;font-weight:700;color:#64748b;text-transform:uppercase;margin-bottom:6px;display:flex;align-items:center;gap:5px;">
									<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
									Jam Operasional
								</div>
								<div style="font-size:13.5px;font-weight:800;color:#0f172a;"><?php echo esc_html( $outlet['hours'] ); ?></div>
							</div>
							<div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:14px 16px;">
								<div style="font-size:11.5px;font-weight:700;color:#64748b;text-transform:uppercase;margin-bottom:6px;display:flex;align-items:center;gap:5px;">
									<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 13a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.62 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 9.91a16 16 0 0 0 6.56 6.56l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
									Nomor WA
								</div>
								<div style="font-size:13.5px;font-weight:800;color:#0f172a;"><?php echo esc_html( $outlet['phone'] ); ?></div>
							</div>
						</div>

						<div style="margin-top:16px;display:flex;gap:10px;">
							<button onclick="copyAddress()" id="btn-copy-addr"
							        style="display:inline-flex;align-items:center;gap:6px;background:#ffffff;border:1.5px solid #cbd5e1;padding:9px 16px;border-radius:10px;font-size:13px;font-weight:700;color:#334155;cursor:pointer;transition:all 0.2s;"
							        onmouseover="this.style.borderColor='#0c00ff';this.style.color='#0c00ff';"
							        onmouseout="this.style.borderColor='#cbd5e1';this.style.color='#334155';">
								<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>
								Salin Alamat
							</button>
							<a href="<?php echo esc_url( $maps_url ); ?>" target="_blank" rel="noopener noreferrer"
							   style="display:inline-flex;align-items:center;gap:6px;background:#0c00ff;color:#fff;padding:9px 16px;border-radius:10px;font-size:13px;font-weight:700;text-decoration:none;transition:background 0.2s;"
							   onmouseover="this.style.background='#0900cc'" onmouseout="this.style.background='#0c00ff'">
								<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="3 11 22 2 13 21 11 13 3 11"></polygon></svg>
								Buka Maps
							</a>
						</div>
					</div>

					<!-- Peta Lokasi Google Maps Embed -->
					<div style="background:#ffffff;border:1px solid #e2e8f0;border-radius:20px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,0.04);">
						<div style="padding:20px 24px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;">
							<h2 style="font-family:'Lexend',sans-serif;font-size:18px;font-weight:800;color:#0f172a;margin:0;display:flex;align-items:center;gap:8px;">
								<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#0c00ff" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
								Peta Lokasi Google Maps
							</h2>
							<a href="<?php echo esc_url( $maps_url ); ?>" target="_blank" rel="noopener noreferrer" style="font-size:13px;font-weight:700;color:#0c00ff;text-decoration:none;display:inline-flex;align-items:center;gap:4px;">
								Buka Aplikasi Peta &rarr;
							</a>
						</div>
						<div style="position:relative;width:100%;height:360px;background:#f8fafc;line-height:0;">
							<?php if ( ! empty( $outlet['maps_embed'] ) && strpos( $outlet['maps_embed'], '<iframe' ) !== false ) : ?>
								<div style="width:100%;height:100%;">
									<?php echo preg_replace( '/<iframe/i', '<iframe style="width:100% !important; height:100% !important; border:0 !important; display:block !important;"', $outlet['maps_embed'] ); ?>
								</div>
							<?php else : 
								$detail_embed_query = ! empty( $outlet['maps_query'] ) && ! filter_var( $outlet['maps_query'], FILTER_VALIDATE_URL ) ? $outlet['maps_query'] : ( ! empty( $outlet['addr'] ) ? ( $outlet['name'] . ' ' . $outlet['addr'] ) : $outlet['name'] );
							?>
								<iframe 
									src="https://maps.google.com/maps?q=<?php echo urlencode( $detail_embed_query ); ?>&t=&z=15&ie=UTF8&iwloc=&output=embed" 
									width="100%" 
									height="100%" 
									style="border:0;width:100%;height:100%;display:block;" 
									allowfullscreen="" 
									loading="lazy" 
									referrerpolicy="no-referrer-when-downgrade">
								</iframe>
							<?php endif; ?>
						</div>
					</div>


				</div><!-- Kolom Kiri -->

				<!-- Kolom Kanan: Sidebar Sticky -->
				<div class="cm-detail-mitra-sidebar" style="display:flex;flex-direction:column;gap:20px;position:-webkit-sticky;position:sticky;top:90px;align-self:flex-start;">

					<!-- CTA WhatsApp -->
					<div style="background:linear-gradient(135deg,#16a34a 0%,#15803d 100%);border-radius:20px;padding:26px;box-shadow:0 8px 24px rgba(22,163,74,0.3);color:#fff;text-align:center;">
						<div style="font-size:13px;font-weight:700;margin-bottom:8px;opacity:0.9;">Hubungi Langsung Outlet Ini</div>
						<h3 style="font-family:'Lexend',sans-serif;font-size:17px;font-weight:800;margin:0 0 14px 0;line-height:1.3;"><?php echo esc_html( $outlet['name'] ); ?></h3>
						<a href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener noreferrer"
						   style="display:flex;align-items:center;justify-content:center;gap:8px;background:#fff;color:#16a34a;padding:12px 20px;border-radius:999px;font-size:14px;font-weight:800;text-decoration:none;width:100%;box-sizing:border-box;box-shadow:0 4px 12px rgba(0,0,0,0.15);">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 2C6.477 2 2 6.477 2 12c0 1.89.525 3.66 1.438 5.168L2 22l4.978-1.304A9.96 9.96 0 0 0 12 22c5.523 0 10-4.477 10-10S17.523 2 12 2zm0 18a7.96 7.96 0 0 1-4.076-1.113l-.292-.174-3.038.796.812-2.965-.19-.305A7.96 7.96 0 0 1 4 12c0-4.411 3.589-8 8-8s8 3.589 8 8-3.589 8-8 8z"/></svg>
							Chat WA Sekarang
						</a>
					</div>

					<!-- Info Singkat -->
					<div style="background:#ffffff;border:1px solid #e2e8f0;border-radius:20px;padding:24px;box-shadow:0 4px 14px rgba(0,0,0,0.04);">
						<div style="font-size:13px;font-weight:800;color:#0f172a;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:16px;">Info Singkat Outlet</div>
						<div style="display:flex;flex-direction:column;gap:12px;">
							<div style="display:flex;align-items:flex-start;gap:10px;">
								<svg style="flex-shrink:0;color:#0c00ff;margin-top:1px;" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
								<div>
									<div style="font-size:11px;color:#64748b;font-weight:700;text-transform:uppercase;">Wilayah</div>
									<div style="font-size:13.5px;color:#0f172a;font-weight:700;"><?php echo esc_html( $outlet['city'] ); ?></div>
								</div>
							</div>
							<div style="display:flex;align-items:flex-start;gap:10px;">
								<svg style="flex-shrink:0;color:#0c00ff;margin-top:1px;" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
								<div>
									<div style="font-size:11px;color:#64748b;font-weight:700;text-transform:uppercase;">Jam Buka</div>
									<div style="font-size:13.5px;color:#0f172a;font-weight:700;"><?php echo esc_html( $outlet['hours'] ); ?></div>
								</div>
							</div>
							<div style="display:flex;align-items:flex-start;gap:10px;">
								<svg style="flex-shrink:0;color:#16a34a;margin-top:1px;" width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
								<div>
									<div style="font-size:11px;color:#64748b;font-weight:700;text-transform:uppercase;">Status</div>
									<div style="font-size:13.5px;color:#16a34a;font-weight:700;"><?php echo esc_html( $outlet['status'] ); ?></div>
								</div>
							</div>
						</div>
					</div>

					<!-- Media Sosial Gerai -->
					<div style="background:#ffffff;border:1px solid #e2e8f0;border-radius:20px;padding:22px;box-shadow:0 4px 14px rgba(0,0,0,0.04);">
						<div style="font-size:12px;font-weight:800;color:#0f172a;text-transform:uppercase;letter-spacing:0.6px;margin-bottom:12px;display:flex;align-items:center;gap:7px;">
							<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#0c00ff" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"></path><path d="M2 12h20"></path></svg>
							Media Sosial Gerai
						</div>
						<div style="display:flex;gap:8px;flex-wrap:wrap;">
							<a href="<?php echo esc_url( $ig_url ); ?>" target="_blank" rel="noopener noreferrer"
							   style="flex:1;min-width:90px;display:flex;align-items:center;justify-content:center;gap:6px;padding:9px 10px;border-radius:10px;background:#fdf2f8;border:1px solid #fbcfe8;color:#db2777;font-size:12.5px;font-weight:700;text-decoration:none;transition:all 0.2s;"
							   onmouseover="this.style.background='#db2777';this.style.color='#fff';"
							   onmouseout="this.style.background='#fdf2f8';this.style.color='#db2777';">
								<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
								<span>Instagram</span>
							</a>
							<a href="<?php echo esc_url( $tiktok_url ); ?>" target="_blank" rel="noopener noreferrer"
							   style="flex:1;min-width:85px;display:flex;align-items:center;justify-content:center;gap:6px;padding:9px 10px;border-radius:10px;background:#f8fafc;border:1px solid #cbd5e1;color:#0f172a;font-size:12.5px;font-weight:700;text-decoration:none;transition:all 0.2s;"
							   onmouseover="this.style.background='#0f172a';this.style.color='#fff';"
							   onmouseout="this.style.background='#f8fafc';this.style.color='#0f172a';">
								<svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64c.298-.002.595.042.88.13V9.4a6.33 6.33 0 0 0-1-.08A6.34 6.34 0 0 0 3 15.66a6.34 6.34 0 0 0 10.86 4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-2.04-.52 4.79 4.79 0 0 1-1-.87l1.04-.79c.92.83 2.1 1.3 3.32 1.33v-3.4c-.12-.02-.24-.03-.36-.04z"/></svg>
								<span>TikTok</span>
							</a>
							<a href="<?php echo esc_url( $fb_url ); ?>" target="_blank" rel="noopener noreferrer"
							   style="flex:1;min-width:90px;display:flex;align-items:center;justify-content:center;gap:6px;padding:9px 10px;border-radius:10px;background:#eff6ff;border:1px solid #bfdbfe;color:#1877f2;font-size:12.5px;font-weight:700;text-decoration:none;transition:all 0.2s;"
							   onmouseover="this.style.background='#1877f2';this.style.color='#fff';"
							   onmouseout="this.style.background='#eff6ff';this.style.color='#1877f2';">
								<svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
								<span>Facebook</span>
							</a>
						</div>
					</div>

					<!-- Bagikan Gerai Ini -->
					<div style="background:#ffffff;border:1px solid #e2e8f0;border-radius:20px;padding:22px;box-shadow:0 4px 14px rgba(0,0,0,0.04);">
						<div style="font-size:12px;font-weight:800;color:#0f172a;text-transform:uppercase;letter-spacing:0.6px;margin-bottom:12px;display:flex;align-items:center;gap:7px;">
							<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#0c00ff" stroke-width="2.2"><circle cx="18" cy="5" r="3"></circle><circle cx="6" cy="12" r="3"></circle><circle cx="18" cy="19" r="3"></circle><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"></line><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"></line></svg>
							Bagikan Gerai Ini
						</div>
						<div style="display:grid;grid-template-columns:repeat(4, 1fr);gap:8px;">
							<!-- WhatsApp -->
							<a href="https://api.whatsapp.com/send?text=<?php echo urlencode( $share_wa_text ); ?>" 
							   target="_blank" rel="noopener noreferrer" 
							   title="Bagikan ke WhatsApp"
							   style="display:flex;align-items:center;justify-content:center;height:42px;border-radius:10px;background:#f0fdf4;border:1px solid #bbf7d0;color:#16a34a;text-decoration:none;transition:all 0.2s;"
							   onmouseover="this.style.background='#16a34a';this.style.color='#fff';"
							   onmouseout="this.style.background='#f0fdf4';this.style.color='#16a34a';">
								<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 2C6.477 2 2 6.477 2 12c0 1.89.525 3.66 1.438 5.168L2 22l4.978-1.304A9.96 9.96 0 0 0 12 22c5.523 0 10-4.477 10-10S17.523 2 12 2zm0 18a7.96 7.96 0 0 1-4.076-1.113l-.292-.174-3.038.796.812-2.965-.19-.305A7.96 7.96 0 0 1 4 12c0-4.411 3.589-8 8-8s8 3.589 8 8-3.589 8-8 8z"/></svg>
							</a>
							<!-- Facebook -->
							<a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode( $canonical_url ); ?>" 
							   target="_blank" rel="noopener noreferrer"
							   title="Bagikan ke Facebook"
							   style="display:flex;align-items:center;justify-content:center;height:42px;border-radius:10px;background:#eff6ff;border:1px solid #bfdbfe;color:#1877f2;text-decoration:none;transition:all 0.2s;"
							   onmouseover="this.style.background='#1877f2';this.style.color='#fff';"
							   onmouseout="this.style.background='#eff6ff';this.style.color='#1877f2';">
								<svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
							</a>
							<!-- X / Twitter -->
							<a href="https://twitter.com/intent/tweet?text=<?php echo urlencode( $share_title ); ?>&url=<?php echo urlencode( $canonical_url ); ?>" 
							   target="_blank" rel="noopener noreferrer"
							   title="Bagikan ke X"
							   style="display:flex;align-items:center;justify-content:center;height:42px;border-radius:10px;background:#f8fafc;border:1px solid #cbd5e1;color:#0f172a;text-decoration:none;transition:all 0.2s;"
							   onmouseover="this.style.background='#0f172a';this.style.color='#fff';"
							   onmouseout="this.style.background='#f8fafc';this.style.color='#0f172a';">
								<svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
							</a>
							<!-- Copy Link -->
							<button onclick="shareOrCopyOutlet()" id="btn-share-link"
							        title="Salin Tautan Gerai"
							        style="display:flex;align-items:center;justify-content:center;height:42px;border-radius:10px;background:#f8fafc;border:1px solid #cbd5e1;color:#475569;cursor:pointer;transition:all 0.2s;"
							        onmouseover="this.style.borderColor='#0c00ff';this.style.color='#0c00ff';this.style.background='#eff6ff';"
							        onmouseout="this.style.borderColor='#cbd5e1';this.style.color='#475569';this.style.background='#f8fafc';">
								<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path></svg>
							</button>
						</div>
					</div>

					<!-- Quick Service Chips -->
					<div style="background:#ffffff;border:1px solid #e2e8f0;border-radius:20px;padding:24px;box-shadow:0 4px 14px rgba(0,0,0,0.04);">
						<div style="font-size:13px;font-weight:800;color:#0f172a;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:14px;">Layanan Unggulan</div>
						<div style="display:flex;flex-wrap:wrap;gap:7px;">
							<span style="background:#eff6ff;color:#0c00ff;padding:5px 12px;border-radius:999px;font-size:12px;font-weight:700;border:1px solid #dbeafe;">Isi Ulang Curah</span>
							<span style="background:#eff6ff;color:#0c00ff;padding:5px 12px;border-radius:999px;font-size:12px;font-weight:700;border:1px solid #dbeafe;">30 Varian Parfum</span>
							<span style="background:#eff6ff;color:#0c00ff;padding:5px 12px;border-radius:999px;font-size:12px;font-weight:700;border:1px solid #dbeafe;">QRIS Ready</span>
							<span style="background:#ecfdf5;color:#16a34a;padding:5px 12px;border-radius:999px;font-size:12px;font-weight:700;border:1px solid #a7f3d0;">Biang Konsentrat</span>
							<span style="background:#ecfdf5;color:#16a34a;padding:5px 12px;border-radius:999px;font-size:12px;font-weight:700;border:1px solid #a7f3d0;">PKRT Resmi</span>
						</div>
					</div>

					<!-- Tombol Kembali -->
					<a href="<?php echo esc_url( $back_url ); ?>"
					   style="display:flex;align-items:center;justify-content:center;gap:8px;background:#f8fafc;color:#475569;border:1.5px solid #e2e8f0;padding:12px 20px;border-radius:12px;font-size:13.5px;font-weight:700;text-decoration:none;text-align:center;transition:all 0.2s;"
					   onmouseover="this.style.borderColor='#0c00ff';this.style.color='#0c00ff';this.style.background='#eff6ff';"
					   onmouseout="this.style.borderColor='#e2e8f0';this.style.color='#475569';this.style.background='#f8fafc';">
						<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"></polyline></svg>
						Lihat Semua Mitra Lainnya
					</a>

				</div><!-- Kolom Kanan -->

			</div><!-- Grid -->
		</div>
	</section>

	<!-- Closing CTA Gerai Mitra -->
	<section style="background:#0f172a;color:#ffffff;padding:48px 20px;text-align:center;">
		<div style="max-width:720px;margin:0 auto;">
			<h2 style="font-family:'Lexend',sans-serif;font-size:clamp(20px,2.5vw,26px);font-weight:800;color:#ffffff;margin:0 0 10px 0;line-height:1.3;">
				Pesan Sabun Isi Ulang di <?php echo esc_html( $outlet['name'] ); ?>
			</h2>
			<p style="font-size:14.5px;color:#94a3b8;margin:0 0 24px 0;line-height:1.6;">
				Kunjungi gerai kami langsung di <?php echo esc_html( $outlet['city'] ); ?> atau hubungi via WhatsApp untuk cek stok dan pemesanan pasokan laundry.
			</p>
			<div style="display:flex;justify-content:center;gap:12px;flex-wrap:wrap;">
				<a href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener noreferrer"
				   style="display:inline-flex;align-items:center;gap:8px;background:#25D366;color:#ffffff;padding:12px 26px;border-radius:999px;font-size:14px;font-weight:700;text-decoration:none;box-shadow:0 4px 14px rgba(37,211,102,0.3);">
					<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 2C6.477 2 2 6.477 2 12c0 1.89.525 3.66 1.438 5.168L2 22l4.978-1.304A9.96 9.96 0 0 0 12 22c5.523 0 10-4.477 10-10S17.523 2 12 2zm0 18a7.96 7.96 0 0 1-4.076-1.113l-.292-.174-3.038.796.812-2.965-.19-.305A7.96 7.96 0 0 1 4 12c0-4.411 3.589-8 8-8s8 3.589 8 8-3.589 8-8 8z"/></svg>
					Hubungi via WhatsApp
				</a>
				<a href="<?php echo esc_url( $maps_url ); ?>" target="_blank" rel="noopener noreferrer"
				   style="display:inline-flex;align-items:center;gap:8px;background:rgba(255,255,255,0.1);color:#ffffff;padding:12px 24px;border-radius:999px;font-size:14px;font-weight:600;text-decoration:none;border:1px solid rgba(255,255,255,0.2);">
					<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="3 11 22 2 13 21 11 13 3 11"></polygon></svg>
					Petunjuk Arah Maps
				</a>
			</div>
			<div style="margin-top:20px;font-size:13px;color:#94a3b8;display:flex;align-items:center;justify-content:center;gap:16px;flex-wrap:wrap;line-height:1.5;">
				<span style="display:inline-flex;align-items:center;gap:6px;">
					<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#38bdf8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
					<span><?php echo esc_html( $outlet['addr'] ); ?></span>
				</span>
				<?php if ( ! empty( $outlet['hours'] ) ) : ?>
				<span style="color:#475569;display:inline-block;">•</span>
				<span style="display:inline-flex;align-items:center;gap:6px;">
					<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#38bdf8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
					<span><?php echo esc_html( $outlet['hours'] ); ?></span>
				</span>
				<?php endif; ?>
			</div>

			<!-- Sosmed & Share Row in Closing CTA -->
			<div style="margin-top:22px;padding-top:18px;border-top:1px solid rgba(255,255,255,0.1);display:flex;align-items:center;justify-content:center;gap:18px;flex-wrap:wrap;">
				<div style="display:flex;align-items:center;gap:10px;">
					<span style="font-size:12px;color:#94a3b8;font-weight:600;">Sosmed Gerai:</span>
					<a href="<?php echo esc_url( $ig_url ); ?>" target="_blank" rel="noopener noreferrer" title="Instagram Gerai" style="color:#cbd5e1;transition:color 0.2s;display:inline-flex;" onmouseover="this.style.color='#f472b6'" onmouseout="this.style.color='#cbd5e1'">
						<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
					</a>
					<a href="<?php echo esc_url( $tiktok_url ); ?>" target="_blank" rel="noopener noreferrer" title="TikTok Gerai" style="color:#cbd5e1;transition:color 0.2s;display:inline-flex;" onmouseover="this.style.color='#ffffff'" onmouseout="this.style.color='#cbd5e1'">
						<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64c.298-.002.595.042.88.13V9.4a6.33 6.33 0 0 0-1-.08A6.34 6.34 0 0 0 3 15.66a6.34 6.34 0 0 0 10.86 4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-2.04-.52 4.79 4.79 0 0 1-1-.87l1.04-.79c.92.83 2.1 1.3 3.32 1.33v-3.4c-.12-.02-.24-.03-.36-.04z"/></svg>
					</a>
					<a href="<?php echo esc_url( $fb_url ); ?>" target="_blank" rel="noopener noreferrer" title="Facebook Gerai" style="color:#cbd5e1;transition:color 0.2s;display:inline-flex;" onmouseover="this.style.color='#60a5fa'" onmouseout="this.style.color='#cbd5e1'">
						<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
					</a>
				</div>
				<span style="color:#475569;display:inline-block;">•</span>
				<div style="display:flex;align-items:center;gap:10px;">
					<span style="font-size:12px;color:#94a3b8;font-weight:600;">Bagikan:</span>
					<a href="https://api.whatsapp.com/send?text=<?php echo urlencode( $share_wa_text ); ?>" target="_blank" rel="noopener noreferrer" title="Bagikan ke WhatsApp" style="color:#cbd5e1;transition:color 0.2s;display:inline-flex;" onmouseover="this.style.color='#4ade80'" onmouseout="this.style.color='#cbd5e1'">
						<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 2C6.477 2 2 6.477 2 12c0 1.89.525 3.66 1.438 5.168L2 22l4.978-1.304A9.96 9.96 0 0 0 12 22c5.523 0 10-4.477 10-10S17.523 2 12 2zm0 18a7.96 7.96 0 0 1-4.076-1.113l-.292-.174-3.038.796.812-2.965-.19-.305A7.96 7.96 0 0 1 4 12c0-4.411 3.589-8 8-8s8 3.589 8 8-3.589 8-8 8z"/></svg>
					</a>
					<a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode( $canonical_url ); ?>" target="_blank" rel="noopener noreferrer" title="Bagikan ke Facebook" style="color:#cbd5e1;transition:color 0.2s;display:inline-flex;" onmouseover="this.style.color='#60a5fa'" onmouseout="this.style.color='#cbd5e1'">
						<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
					</a>
					<button onclick="shareOrCopyOutlet()" title="Salin Tautan" style="background:none;border:none;padding:0;color:#cbd5e1;cursor:pointer;display:inline-flex;transition:color 0.2s;" onmouseover="this.style.color='#38bdf8'" onmouseout="this.style.color='#cbd5e1'">
						<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path></svg>
					</button>
				</div>
			</div>
		</div>
	</section>

</main>

<!-- Toast Notification -->
<div id="cm-copy-toast" style="position:fixed;bottom:24px;left:50%;transform:translateX(-50%) translateY(20px);background:#0f172a;color:#fff;padding:12px 24px;border-radius:999px;font-size:13.5px;font-weight:700;opacity:0;transition:all 0.3s ease;z-index:9999;white-space:nowrap;pointer-events:none;display:inline-flex;align-items:center;gap:8px;box-shadow:0 10px 25px rgba(0,0,0,0.3);">
	<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
	<span id="cm-toast-text">Alamat berhasil disalin ke clipboard!</span>
</div>

<script>
function showCopyToast(msg) {
	var t = document.getElementById('cm-copy-toast');
	var textEl = document.getElementById('cm-toast-text');
	if (textEl && msg) {
		textEl.textContent = msg;
	}
	t.style.opacity = '1';
	t.style.transform = 'translateX(-50%) translateY(0)';
	setTimeout(function() {
		t.style.opacity = '0';
		t.style.transform = 'translateX(-50%) translateY(20px)';
	}, 2500);
}
function copyAddress() {
	var addr = <?php echo wp_json_encode( $outlet['name'] . ' - ' . $outlet['addr'] ); ?>;
	if (navigator.clipboard) {
		navigator.clipboard.writeText(addr).then(function() {
			showCopyToast('Alamat berhasil disalin ke clipboard!');
		});
	}
}
function copyPageUrl() {
	var url = <?php echo wp_json_encode( $canonical_url ); ?>;
	if (navigator.clipboard) {
		navigator.clipboard.writeText(url).then(function() {
			showCopyToast('Tautan gerai berhasil disalin ke clipboard!');
		});
	}
}
function shareOrCopyOutlet() {
	var shareData = {
		title: <?php echo wp_json_encode( $outlet['name'] . ' - Cleanique Mart' ); ?>,
		text: <?php echo wp_json_encode( 'Pusat Isi Ulang Sabun Curah Resmi di ' . $outlet['city'] . ' - ' . $outlet['name'] ); ?>,
		url: <?php echo wp_json_encode( $canonical_url ); ?>
	};
	if (navigator.share) {
		navigator.share(shareData).catch(function() {});
	} else {
		copyPageUrl();
	}
}
</script>

<?php
get_footer();

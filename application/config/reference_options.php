<?php
defined('BASEPATH') or exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| Centralized Form Reference Options (JustCheckList)
|--------------------------------------------------------------------------
| Single source of truth for standardized <select> dropdowns across forms.
*/

$config['jcl_ref_agama'] = array(
	'Islam',
	'Kristen Protestan',
	'Katolik',
	'Hindu',
	'Buddha',
	'Konghucu',
);

$config['jcl_ref_status'] = array(
	'Belum Menikah',
	'Menikah',
	'Cerai Hidup',
	'Cerai Mati',
);

$config['jcl_ref_negara'] = array(
	'Indonesia',
	'Malaysia',
	'Singapura',
	'Thailand',
	'Filipina',
	'Vietnam',
	'Brunei Darussalam',
	'Timor Leste',
	'Australia',
	'Lainnya',
);

$config['jcl_ref_kota_aceh'] = array(
	'Banda Aceh',
	'Sabang',
	'Aceh Besar',
	'Pidie',
	'Pidie Jaya',
	'Bireuen',
	'Lhokseumawe',
	'Aceh Utara',
	'Aceh Timur',
	'Langsa',
	'Aceh Tamiang',
	'Aceh Jaya',
	'Aceh Barat',
	'Nagan Raya',
	'Aceh Barat Daya',
	'Aceh Selatan',
	'Aceh Singkil',
	'Subulussalam',
	'Simeulue',
	'Aceh Tengah',
	'Bener Meriah',
	'Gayo Lues',
	'Aceh Tenggara',
	'Lainnya',
);

$config['jcl_ref_pelabuhan'] = array(
	'PPS Kutaraja (Lampulo)',
	'PP Ulee Lheue',
	'PPI Peukan Bada',
	'PP Sabang',
	'PP Idi Rayeuk',
	'PP Kuala Langsa',
	'PP Meulaboh',
	'PP Labuhan Haji',
	'PP Sinabang',
	'PP Singkil',
	'PPS Belawan',
	'PPS Nizam Zachman (Jakarta)',
);

$config['jcl_ref_alasan_terlambat'] = array(
	'kapal rusak'                           => 'Kapal rusak',
	'cuaca buruk'                           => 'Cuaca buruk',
	'hasil tangkapan belum mencapai target' => 'Hasil tangkapan belum mencapai target',
);

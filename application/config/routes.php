<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/userguide3/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'home';
$route['404_override'] = '';
$route['berita/(:num)'] = 'berita/detail/$1';
$route['profil-sekolah'] = 'profil';
$route['profil-sekolah/identitas-sekolah'] = 'profil/identitas_sekolah';
$route['profil-sekolah/visi-misi'] = 'profil/visi_misi';
$route['profil-sekolah/galeri-sekolah'] = 'profil/galeri_sekolah';
$route['profil-sekolah/struktur-organisasi'] = 'profil/struktur_organisasi';
$route['ismuba'] = 'profil/ismuba';
$route['program-keahlian'] = 'program';
$route['program-keahlian/teknik-komputer-jaringan'] = 'program/tkj';
$route['program-keahlian/teknik-permesinan'] = 'program/permesinan';
$route['program-keahlian/teknik-instalasi-tenaga-listrik'] = 'program/listrik';
$route['program-keahlian/teknik-konstruksi-dan-perumahan'] = 'program/tkp';
$route['program-keahlian/desain-permodelan-dan-informasi-bangunan'] = 'program/bangunan';

$route['program-keahlian/rekayasa-perangkat-lunak'] = 'program/rpl';
$route['ismuba/kegiatan'] = 'profil/kegiatan';
$route['bkk'] = 'profil/bkk';
$route['ismuba/berita'] = 'informasi/berita';
$route['informasi/berita'] = 'informasi/berita';
$route['informasi/detail/(:num)'] = 'informasi/detail/$1';
$route['informasi/galeri-sekolah'] = 'informasi/galeri_sekolah';
$route['kesiswaan'] = 'profil/kesiswaan';
$route['berita'] = 'berita/index';
$route['berita/(:num)'] = 'berita/detail/$1';







$route['translate_uri_dashes'] = FALSE;



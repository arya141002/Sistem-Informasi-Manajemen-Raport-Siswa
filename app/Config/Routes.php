<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/dashboard', 'Home::dashboard');

$routes->post('/register', 'Auth::store');
$routes->post('/login', 'Auth::index');
$routes->get('/logout', 'Auth::logout');

$routes->get('/guru', 'GuruController::index');
$routes->get('/guru/data', 'GuruController::data');
$routes->post('/guru/store', 'GuruController::store');
$routes->post('/guru/hapus/(:num)', 'GuruController::hapus/$1');
$routes->get('/guru/edit/(:num)', 'GuruController::edit/$1');
$routes->post('/guru/update', 'GuruController::update');

$routes->get('/siswa', 'SiswaController::index');
$routes->get('/siswa/data', 'SiswaController::data');
$routes->post('/siswa/store', 'SiswaController::store');
$routes->post('/siswa/hapus/(:num)', 'SiswaController::hapus/$1');
$routes->get('/siswa/edit/(:num)', 'SiswaController::edit/$1');
$routes->post('/siswa/update', 'SiswaController::update');


$routes->get('/kelas', 'KelasController::index');
$routes->get('/kelas/data', 'KelasController::data');
$routes->post('/kelas/store', 'KelasController::store');
$routes->get('/kelas/edit/(:num)', 'KelasController::edit/$1');
$routes->post('/kelas/update', 'KelasController::update');
$routes->post('/kelas/hapus/(:num)', 'KelasController::hapus/$1');


$routes->get('/nilai/(:num)', 'NilaiController::index/$1');
$routes->get('nilai-pelajaran/print/(:num)/(:num)/(:any)', 'NilaiController::print/$1/$2/$3');

$routes->get('/mapel', 'MapelController::index');
$routes->get('/mapel/data', 'MapelController::data');
$routes->post('/mapel/store', 'MapelController::store');
$routes->get('/mapel/edit/(:num)', 'MapelController::edit/$1');
$routes->post('/mapel/update', 'MapelController::update');
$routes->post('/mapel/hapus/(:num)', 'MapelController::hapus/$1');

$routes->get('/nilai/data', 'NilaiController::data');
$routes->post('/nilai/store', 'NilaiController::store');
$routes->get('/nilai/edit/(:num)', 'NilaiController::edit/$1');
$routes->post('/nilai/update', 'NilaiController::update');
$routes->post('/nilai/hapus/(:num)', 'NilaiController::hapus/$1');

$routes->get('jadwal', 'JadwalController::index');
$routes->get('jadwal/data', 'JadwalController::data');
$routes->post('jadwal/store', 'JadwalController::store');
$routes->get('jadwal/edit/(:num)', 'JadwalController::edit/$1');
$routes->post('jadwal/update', 'JadwalController::update');
$routes->post('jadwal/hapus/(:num)', 'JadwalController::hapus/$1');

$routes->get('/tahun-ajaran', 'TahunAjaranController::index');
$routes->get('/tahun-ajaran/data', 'TahunAjaranController::data');
$routes->post('/tahun-ajaran/store', 'TahunAjaranController::store');
$routes->get('/tahun-ajaran/edit/(:num)', 'TahunAjaranController::edit/$1');
$routes->post('/tahun-ajaran/update', 'TahunAjaranController::update');
$routes->post('/tahun-ajaran/hapus/(:num)', 'TahunAjaranController::hapus/$1');

//-------Guru-------//
$routes->get('/kelas-saya', 'KelasController::walikelas');
$routes->get('/kelas-saya/data', 'KelasController::datakelas');
$routes->get('/kelas-saya/(:num)', 'KelasController::detail/$1');
$routes->get('/kelas-saya/(:num)/data', 'KelasController::detaildata/$1');

$routes->get('/jadwal-saya', 'JadwalController::walikelas');

$routes->get('/nilai-pelajaran', 'NilaiController::walikelas');
$routes->get('/nilai-pelajaran/detail/(:num)', 'NilaiController::detailnilai/$1');
$routes->post('/nilai-pelajaran/simpan', 'NilaiController::storenilai');


//-------Siswa------//

$routes->get('nilaiku', 'NilaiController::siswa');


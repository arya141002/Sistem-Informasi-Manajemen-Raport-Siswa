<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class GuruController extends BaseController
{
    public function index()
    {
        if (session()->get('role_id') != 1) {
            return redirect()->to('/dashboard');
        }
        $data['mapel'] = $this->mapel->getAll();
        return view('guru/index', $data);
    }

    public function data(){
        $data = $this->guru->getAll();
        $dt = '';
        foreach ($data as $item) {
            $dt .= '<tr>';
            $dt .= '<td>' . $item['nip'] . '</td>';
            $dt .= '<td>' . $item['nama_lengkap'] . '</td>';
            $dt .= '<td>' . $item['nama_mapel'] . '</td>';
            $dt .= '<td>
                        <a href="#" class="btn btn-sm btn-primary" onclick="edit(' . $item['id'] . ')">Edit</a>
                        <a href="#" class="btn btn-sm btn-danger" onclick="hapus(' . $item['id'] . ')">Hapus</a>
                    </td>';
            $dt .= '</tr>';
        }
        return $dt;
    }

    public function store(){
        $nip = $this->request->getVar('nomor_induk');
        $nama_lengkap = $this->request->getVar('nama');
        $alamat = $this->request->getVar('alamat');
        $mapel = $this->request->getVar('mapel');
        $tanggal_lahir = $this->request->getVar('tanggal_lahir');
        $username = $this->request->getVar('username');
        $password = password_hash($this->request->getVar('password'), PASSWORD_BCRYPT);
        $role_id = 2; // role_id 2 untuk guru

        $this->user->store($username, $password, $role_id);
        $user = $this->user->get($username);
        if($user){
            $user_id = $user['id'];
            $simpan = $this->guru->store($nip, $nama_lengkap, $alamat, $mapel, $tanggal_lahir, $user_id);
            if($simpan){
                return response()->setJSON(['status' => 'success', 'message' => 'Data guru berhasil disimpan'])->setStatusCode(ResponseInterface::HTTP_OK);
            } else {
                return response()->setJSON(['status' => 'error', 'message' => 'Data guru gagal disimpan'])->setStatusCode(ResponseInterface::HTTP_BAD_REQUEST);
            }
        } else {
            return response()->setJSON(['status' => 'error', 'message' => 'Data user gagal disimpan'])->setStatusCode(ResponseInterface::HTTP_BAD_REQUEST);
        }
    }

    public function hapus($id){
        if (!session()->get('role_id')) {
            return redirect()->to('/login');
        }
        if (session()->get('role_id') != 1) {
            return redirect()->to('/dashboard');
        }
        $guru = $this->guru->getById($id);
        if (!$guru) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Data guru tidak ditemukan'
            ])->setStatusCode(ResponseInterface::HTTP_NOT_FOUND);
        }

        // Hapus guru
        $this->guru->deletex($id);

        // Hapus user terkait (jika ada)
        if (!empty($guru['user_id'])) {
            $this->user->deletec($guru['user_id']);
        }

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Data guru berhasil dihapus'
        ])->setStatusCode(ResponseInterface::HTTP_OK);
    }

    public function edit($id){
        if (!session()->get('role_id')) {
            return redirect()->to('/login');
        }
        if (session()->get('role_id') != 1) {
            return redirect()->to('/dashboard');
        }
        $guru = $this->guru->getById($id);
        if($guru){
            return response()->setJSON(['status' => 'success', 'data' => $guru])->setStatusCode(ResponseInterface::HTTP_OK);
        } else {
            return response()->setJSON(['status' => 'error', 'message' => 'Data guru tidak ditemukan'])->setStatusCode(ResponseInterface::HTTP_NOT_FOUND);
        }   
    }

    public function update(){
        $id = $this->request->getVar('id');
        $nip = $this->request->getVar('nomor_induk');
        $nama_lengkap = $this->request->getVar('nama');
        $alamat = $this->request->getVar('alamat');
        $mapel = $this->request->getVar('mapel');
        $tanggal_lahir = $this->request->getVar('tanggal_lahir');

        $update = $this->guru->updatex($id, $nip, $nama_lengkap, $alamat, $mapel, $tanggal_lahir);
        if($update){
            return response()->setJSON(['status' => 'success', 'message' => 'Data guru berhasil diupdate'])->setStatusCode(ResponseInterface::HTTP_OK);
        } else {
            return response()->setJSON(['status' => 'error', 'message' => 'Data guru gagal diupdate'])->setStatusCode(ResponseInterface::HTTP_BAD_REQUEST);
        }
    }
}

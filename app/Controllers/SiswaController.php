<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class SiswaController extends BaseController
{
    public function index()
    {
        if(session()->get('role_id') != 1){
            return redirect()->to(BASEURLKU);
        }
        $data['kelas'] = $this->kelas->getAll();
        return view('siswa/index', $data);
    }

    public function data(){
        $data = $this->siswa->getAll();
        
        $dt = '';
        foreach($data as $item){
            $dt .= '<tr>';
            $dt .= '<td>'.$item['nis'].'</td>';
            $dt .= '<td>'.$item['nama_lengkap'].'</td>';
            $dt .= '<td>'.$item['nama_kelas'].'</td>';
            $dt .= '<td>'.$item['alamat'].'</td>';
            $dt .= '<td>
                        <a href="#" class="btn btn-sm btn-primary" onclick="edit('.$item['id'].')">Edit</a>
                        <a href="#" class="btn btn-sm btn-danger" onclick="hapus('.$item['id'].')">Hapus</a>
                        <a href="/nilai/'.$item['id'].'" class="btn btn-sm btn-warning">Nilai Siswa</a>
                    </td>';
            $dt .= '</tr>';
        }
        return $dt;
    }

    public function store(){
        $nis = $this->request->getVar('nomor_induk');
        $nama_lengkap = $this->request->getVar('nama');
        $alamat = $this->request->getVar('alamat');
        $kelas = $this->request->getVar('kelas');
        $tanggal_lahir = $this->request->getVar('tanggal_lahir');
        $username = $this->request->getVar('username');
        $password = password_hash($this->request->getVar('password'), PASSWORD_BCRYPT);
        $role_id = 3; // role_id 3 untuk siswa

        $this->user->store($username, $password, $role_id);
        $user = $this->user->get($username);
        if($user){
            $user_id = $user['id'];
            $simpan = $this->siswa->store($nis, $nama_lengkap, $alamat, $kelas, $tanggal_lahir, $user_id);
            if($simpan){
                $siswa = $this->siswa->getnis($nis);
                $tahun_ajaran_active = $this->tahunAjaran->getActive();

                if ($siswa && $tahun_ajaran_active) {
                    // ✅ langsung tambahkan riwayat kelas
                    $this->kelas->riwayat_kelas($siswa['id_siswa'], $kelas, $tahun_ajaran_active['id']);
                }
                return response()->setJSON(['status' => 'success', 'message' => 'Data siswa berhasil disimpan'])->setStatusCode(ResponseInterface::HTTP_OK);
            } else {
                return response()->setJSON(['status' => 'error', 'message' => 'Data siswa gagal disimpan'])->setStatusCode(ResponseInterface::HTTP_BAD_REQUEST);
            }
        } else {
            return response()->setJSON(['status' => 'error', 'message' => 'Data user gagal disimpan'])->setStatusCode(ResponseInterface::HTTP_BAD_REQUEST);
        }
    }

    public function hapus($id){
        if(!session()->get('role_id')){
            return redirect()->to(BASEURLKU);
        }
        $hapus = $this->siswa->deletex($id);
        if($hapus){
            return response()->setJSON(['status' => 'success', 'message' => 'Data siswa berhasil dihapus'])->setStatusCode(ResponseInterface::HTTP_OK);
        } else {
            return response()->setJSON(['status' => 'error', 'message' => 'Data siswa gagal dihapus'])->setStatusCode(ResponseInterface::HTTP_BAD_REQUEST);
        }
    }

    public function edit($id){
        if(!session()->get('role_id')){
            return redirect()->to(BASEURLKU);
        }
        $data = $this->siswa->get($id);
        if($data){
            return response()->setJSON(['status' => 'success', 'data' => $data])->setStatusCode(ResponseInterface::HTTP_OK);
        } else {
            return response()->setJSON(['status' => 'error', 'message' => 'Data siswa tidak ditemukan'])->setStatusCode(ResponseInterface::HTTP_NOT_FOUND);
        }
    }

    public function update(){
        if(!session()->get('role_id')){
            return redirect()->to(BASEURLKU);
        }
        $id = $this->request->getVar('id');
        $nis = $this->request->getVar('nomor_induk');
        $nama_lengkap = $this->request->getVar('nama');
        $alamat = $this->request->getVar('alamat');
        $kelas = $this->request->getVar('kelas');
        $tanggal_lahir = $this->request->getVar('tanggal_lahir');

        $siswa = $this->siswa->get($id);

        $data = [
            'nis' => $nis,
            'nama_lengkap' => $nama_lengkap,
            'alamat' => $alamat,
            'kelas' => $kelas,
            'tanggal_lahir' => $tanggal_lahir
        ];
        
        
        $simpan = $this->siswa->updatex($id, $nis, $nama_lengkap, $alamat, $kelas, $tanggal_lahir);
        if($simpan){
            $tahun_ajaran_active = $this->tahunAjaran->getActive();
            
            if ($siswa && $siswa['kelas'] != $kelas) {
                $this->kelas->riwayat_kelas($id, $kelas, $tahun_ajaran_active['id']);
            }
            return response()->setJSON(['status' => 'success', 'message' => 'Data siswa berhasil diupdate'])->setStatusCode(ResponseInterface::HTTP_OK);
        } else {
            return response()->setJSON(['status' => 'error', 'message' => 'Data siswa gagal diupdate'])->setStatusCode(ResponseInterface::HTTP_BAD_REQUEST);
        }
    }
}

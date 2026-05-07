<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class KelasController extends BaseController
{
    public function index()
    {
        if(session()->get('role_id') != 1){
            return redirect()->to(BASEURLKU);
        }
        $data['kelas'] = $this->kelas->getAll();
        $data['guru'] = $this->guru->getAll();
        return view('kelas/index', $data);
    }

    public function data(){
        $data = $this->kelas->getAll();
        $dt = '';
        foreach($data as $item){
            $dt .= '<tr>';
            $dt .= '<td>'.$item['nama_kelas'].'</td>';
            $dt .= '<td>' . ($item['nama_lengkap'] ?? 'Tidak Ada Wali Kelas') . '</td>';
            $dt .= '<td>
                        <a href="#" class="btn btn-sm btn-primary" onclick="edit('.$item['id_kelas'].')">Edit</a>
                        <a href="#" class="btn btn-sm btn-danger" onclick="hapus('.$item['id_kelas'].')">Hapus</a>
                    </td>';
            $dt .= '</tr>';
        }
        return $dt;
    }

    public function store(){
        $nama = $this->request->getPost('nama');
        $wali_kelas = $this->request->getPost('wali_kelas');
        $simpan = $this->kelas->store($nama, $wali_kelas);
        if($simpan){
            return response()->setJSON(['status' => 'success', 'message' => 'Data berhasil disimpan'])->setStatusCode(ResponseInterface::HTTP_OK);
        } else {
            return response()->setJSON(['status' => 'error', 'message' => 'Data gagal disimpan'])->setStatusCode(ResponseInterface::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function edit($id){
        $data = $this->kelas->getById($id);
        if($data){
            return response()->setJSON(['status' => 'success', 'data' => $data])->setStatusCode(ResponseInterface::HTTP_OK);
        } else {
            return response()->setJSON(['status' => 'error', 'message' => 'Data tidak ditemukan'])->setStatusCode(ResponseInterface::HTTP_NOT_FOUND);
        }
    }

    public function update(){
        $id = $this->request->getPost('id');
        $nama = $this->request->getPost('nama');
        $wali_kelas = $this->request->getPost('wali_kelase');

        $save = $this->kelas->updatex($id, $nama, $wali_kelas);
        if($save){
            return response()->setJSON(['status' => 'success', 'message' => 'Data berhasil diupdate'])->setStatusCode(ResponseInterface::HTTP_OK);
        } else {
            return response()->setJSON(['status' => 'error', 'message' => 'Data gagal diupdate'])->setStatusCode(ResponseInterface::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function hapus($id){
        $hapus = $this->kelas->hapus($id);
        if($hapus){
            return response()->setJSON(['status' => 'success', 'message' => 'Data berhasil dihapus'])->setStatusCode(ResponseInterface::HTTP_OK);
        } else {
            return response()->setJSON(['status' => 'error', 'message' => 'Data gagal dihapus'])->setStatusCode(ResponseInterface::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function walikelas(){
        if(session()->get('role_id') != 2){
            return redirect()->to(BASEURLKU);
        }
        $data['guru'] = $this->guru->getByUserId((int)session()->get('user_id'));
        $data['kelas'] = $this->kelas->getByWaliKelas((int)$data['guru']['id']);
        // var_dump($data['kelas']); die;
        return view('kelas/guru', $data);
    }

    public function datakelas(){
        $guru = $this->guru->getByUserId((int)session()->get('user_id'));
        $data = $this->kelas->getByWaliKelas((int)$guru['id']);
        $countsiswa = $this->siswa->countByKelas((int)$data['id_kelas']);
        $dt = '';
        if($data){
            $dt .= '<tr>';
            $dt .= '<td>'.$data['nama_kelas'].'</td>';
            $dt .= '<td>'.$countsiswa.'</td>';
            $dt .= '<td>
                        <a href="' . BASEURLKU . 'kelas-saya/' . $data['id_kelas'] . '" class="btn btn-sm btn-primary">Detail</a>
                    </td>';
            $dt .= '</tr>';
        } else {
            $dt .= '<tr><td colspan="3" class="text-center">Tidak ada kelas yang Anda wali.</td></tr>';
        }
        return $dt;
    }

    public function detail($id){
        if(session()->get('role_id') != 2){
            return redirect()->to(BASEURLKU);
        }
        $data['kelas'] = $this->kelas->getById($id);
        if(!$data['kelas']){
            return redirect()->to(BASEURLKU.'kelas-saya');
        }
        $data['siswa'] = $this->siswa->getByKelas($id);
        return view('kelas/detail', $data);
    }

    public function detaildata($id){
        $data = $this->siswa->getByKelas($id);
        $semesteractive = $this->semester->getactive();
        $tahun_ajaran_active = $this->tahunAjaran->getactive();
        $dt = '';
        foreach($data as $item){
            $dt .= '<tr>';
            $dt .= '<td>'.$item['nis'].'</td>';
            $dt .= '<td>'.$item['nama_lengkap'].'</td>';
            $dt .= '<td>'.$item['alamat'].'</td>';
            $dt .= '<td>
                        <a href="#" class="btn btn-sm btn-primary" onclick="detail('.$item['id'].')">Detail</a>
                        <a href="'.base_url('nilai-pelajaran/print/'.$item['id'].'/'.$tahun_ajaran_active['id'].'/'.$semesteractive['id']).'" class="btn btn-success btn-sm">Print Raport</a>
                    </td>';
            $dt .= '</tr>';
        }
        return $dt;
    }
}

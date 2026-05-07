<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class MapelController extends BaseController
{
    public function index()
    {
        if(session()->get('role_id') != 1){
            return redirect()->to(BASEURLKU);
        }
        return view('mapel/index');
    }

    public function data(){
        $data = $this->mapel->getAll();
        $dt = '';
        foreach($data as $item){
            $dt .= '<tr>';
            $dt .= '<td>'.$item['kode_mapel'].'</td>';
            $dt .= '<td>'.$item['nama_mapel'].'</td>';
            $dt .= '<td>
                        <a href="#" class="btn btn-sm btn-primary" onclick="edit('.$item['id_mapel'].')">Edit</a>
                        <a href="#" class="btn btn-sm btn-danger" onclick="hapus('.$item['id_mapel'].')">Hapus</a>
                    </td>';
            $dt .= '</tr>';
        }
        return $dt;
    }

    public function store(){
        if(session()->get('role_id') != 1){
            return redirect()->to(BASEURLKU);
        }
        $length = 6;
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, strlen($characters) - 1)];
        }

        $nama = $this->request->getPost('nama');
        $KKM = $this->request->getPost('kkm');
        $this->mapel->store($randomString, $nama, $KKM);
        return response()->setJSON(['status' => 'success', 'message' => 'Data berhasil disimpan'])->setStatusCode(ResponseInterface::HTTP_OK);
    }

    public function edit($id){
        if(session()->get('role_id') != 1){
            return redirect()->to(BASEURLKU);
        }
        $data = $this->mapel->getById($id);
        if($data){
            return response()->setJSON(['status' => 'success', 'data' => $data])->setStatusCode(ResponseInterface::HTTP_OK);
        } else {
            return response()->setJSON(['status' => 'error', 'message' => 'Data tidak ditemukan'])->setStatusCode(ResponseInterface::HTTP_NOT_FOUND);
        }
    }

    public function update(){
        if(session()->get('role_id') != 1){
            return redirect()->to(BASEURLKU);
        }
        $id = $this->request->getPost('id');
        $nama = $this->request->getPost('nama');
        $KKM = $this->request->getPost('kkm');
        $update = $this->mapel->updatex($id, $nama, $KKM);
        if($update){
            return response()->setJSON(['status' => 'success', 'message' => 'Data berhasil diupdate'])->setStatusCode(ResponseInterface::HTTP_OK);
        } else {
            return response()->setJSON(['status' => 'error', 'message' => 'Data gagal diupdate'])->setStatusCode(ResponseInterface::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function hapus($id){
        if(session()->get('role_id') != 1){
            return redirect()->to(BASEURLKU);
        }
        $hapus = $this->mapel->hapus($id);
        if($hapus){
            return response()->setJSON(['status' => 'success', 'message' => 'Data berhasil dihapus'])->setStatusCode(ResponseInterface::HTTP_OK);
        } else {
            return response()->setJSON(['status' => 'error', 'message' => 'Data gagal dihapus'])->setStatusCode(ResponseInterface::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}

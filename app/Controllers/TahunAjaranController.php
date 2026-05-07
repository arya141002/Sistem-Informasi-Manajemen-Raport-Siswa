<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class TahunAjaranController extends BaseController
{
    public function index()
    {
        if(session()->get('role_id') != 1){
            return redirect()->to(BASEURLKU);
        }
        $data['tahun_ajaran'] = $this->tahunAjaran->getAll();
        return view('tahun_ajaran/index', $data);
    }

    public function data(){
        $data = $this->tahunAjaran->getAll();
        $dt = '';
        foreach($data as $item){
            $dt .= '<tr>';
            $dt .= '<td>'.$item['start_year'].' - '.$item['end_year'].'</td>';
            $dt .= '<td>
                        <a href="#" class="btn btn-sm btn-primary" onclick="edit('.$item['id'].')">Edit</a>
                        <a href="#" class="btn btn-sm btn-danger" onclick="hapus('.$item['id'].')">Hapus</a>
                    </td>';
            $dt .= '</tr>';
        }
        return $dt;
    }

    public function store(){
        $start_year = $this->request->getPost('start_year');
        $end_year = $this->request->getPost('end_year');
        $simpan = $this->tahunAjaran->store($start_year, $end_year);
        if($simpan){
            return response()->setJSON(['status' => 'success', 'message' => 'Data berhasil disimpan'])->setStatusCode(ResponseInterface::HTTP_OK);
        } else {
            return response()->setJSON(['status' => 'error', 'message' => 'Data gagal disimpan'])->setStatusCode(ResponseInterface::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function hapus($id){
        $hapus = $this->tahunAjaran->deletex($id);
        if($hapus){
            return response()->setJSON(['status' => 'success', 'message' => 'Data berhasil dihapus'])->setStatusCode(ResponseInterface::HTTP_OK);
        } else {
            return response()->setJSON(['status' => 'error', 'message' => 'Data gagal dihapus'])->setStatusCode(ResponseInterface::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function edit($id){
        $data = $this->tahunAjaran->getById($id);
        if($data){
            return response()->setJSON(['status' => 'success', 'data' => $data])->setStatusCode(ResponseInterface::HTTP_OK);
        } else {
            return response()->setJSON(['status' => 'error', 'message' => 'Data tidak ditemukan'])->setStatusCode(ResponseInterface::HTTP_NOT_FOUND);
        }
    }

    public function update(){
        $id = $this->request->getPost('id');
        $start_year = $this->request->getPost('start_year');
        $end_year = $this->request->getPost('end_year');
        $update = $this->tahunAjaran->updatex($id, $start_year, $end_year);
        if($update){
            return response()->setJSON(['status' => 'success', 'message' => 'Data berhasil diupdate'])->setStatusCode(ResponseInterface::HTTP_OK);
        } else {
            return response()->setJSON(['status' => 'error', 'message' => 'Data gagal diupdate'])->setStatusCode(ResponseInterface::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}

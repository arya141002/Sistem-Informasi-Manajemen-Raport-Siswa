<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class JadwalController extends BaseController
{
    public function index()
    {
        if(session()->get('role_id') != 1){
            return redirect()->to(BASEURLKU);
        }
        $data['kelas'] = $this->kelas->getAll();
        $data['mapel'] = $this->mapel->getAll();
        $data['guru'] = $this->guru->getAll();
        $data['semester'] = $this->semester->getAll();
        $data['tahun_ajaran'] = $this->tahunAjaran->getAll();
        return view('jadwal/index', $data);
    }

    public function data(){
        $data = $this->jadwal->getAll();
        $dt = '';
        var_dump($data);
        foreach($data as $item){
            $dt .= '<tr>';
            $dt .= '<td>'.$item['nama_kelas'].'</td>';
            $dt .= '<td>'.$item['nama_mapel'].'</td>';
            $dt .= '<td>'.$item['nama_lengkap'].'</td>';
            $dt .= '<td>'.$item['hari'].'</td>';
            $dt .= '<td>'.$item['semester'].'</td>';
            $dt .= '<td>'.$item['start_year'].' - '. $item['end_year'] .'</td>';
            $dt .= '<td>
                        <a href="#" class="btn btn-sm btn-primary" onclick="edit('.$item['id_jadwal'].')">Edit</a>
                        <a href="#" class="btn btn-sm btn-danger" onclick="hapus('.$item['id_jadwal'].')">Hapus</a>
                    </td>';
            $dt .= '</tr>';
        }
        return $dt;
    }

    public function store(){
        if(session()->get('role_id') != 1){
            return redirect()->to(BASEURLKU);
        }
        $kelas = $this->request->getPost('kelas');
        $mapel = $this->request->getPost('mapel');
        $guru = $this->request->getPost('guru');
        $semester = $this->request->getPost('semester');
        $hari = $this->request->getPost('hari');
        $tahun_ajaran = $this->request->getPost('tahun_ajaran');
        $simpan = $this->jadwal->store($kelas, $mapel, $guru, $semester, $hari, $tahun_ajaran);
        if($simpan){
            $siswa = $this->siswa->getbyclass($kelas);
            foreach($siswa as $s){
                $insertnilai = $this->nilai->addnilai($s['id'], $simpan, $mapel, $guru, $tahun_ajaran, $semester);
            }
            return response()->setJSON(['status' => 'success', 'message' => 'Data berhasil disimpan'])->setStatusCode(ResponseInterface::HTTP_OK);
        } else {
            return response()->setJSON(['status' => 'error', 'message' => 'Data gagal disimpan'])->setStatusCode(ResponseInterface::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function hapus($id){
        $hapus = $this->jadwal->deletex($id);
        if($hapus){
            return response()->setJSON(['status' => 'success', 'message' => 'Data berhasil dihapus'])->setStatusCode(ResponseInterface::HTTP_OK);
        } else {
            return response()->setJSON(['status' => 'error', 'message' => 'Data gagal dihapus'])->setStatusCode(ResponseInterface::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function edit($id){
        $data = $this->jadwal->getById($id);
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
        $kelas = $this->request->getPost('kelas');
        $mapel = $this->request->getPost('mapel');
        $guru = $this->request->getPost('guru');
        $semester = $this->request->getPost('semester');
        $hari = $this->request->getPost('hari');
        $tahun_ajaran = $this->request->getPost('tahun_ajaran');
        $update = $this->jadwal->updatex($id, $kelas, $mapel, $guru, $semester, $hari, $tahun_ajaran);
        if($update){
            return response()->setJSON(['status' => 'success', 'message' => 'Data berhasil diupdate'])->setStatusCode(ResponseInterface::HTTP_OK);
        } else {
            return response()->setJSON(['status' => 'error', 'message' => 'Data gagal diupdate'])->setStatusCode(ResponseInterface::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function walikelas(){
        if(session()->get('role_id') != 2){
            return redirect()->to(BASEURLKU);
        }
        $guru = $this->guru->getByUserId((int)session()->get('user_id'));
        $semesteractive = $this->semester->getactive();
        $tahun_ajaran_active = $this->tahunAjaran->getactive();
        $semester = $this->request->getGet('semester') ?? $semesteractive['id'];
        $tahun_ajaran = $this->request->getGet('tahun') ?? $tahun_ajaran_active['id'];
        $jampel = $this->jadwal->getjadwal($guru['id'], $semester, $tahun_ajaran);
        $jadwal = [];
        foreach ($jampel as $row) {
            $jadwal[$row['hari']][] = [
                'nama_mapel' => $row['nama_mapel'],
                'nama_kelas' => $row['nama_kelas']
            ];
        }
        $data = [
            'title'  => 'Jadwal Mengajar',
            'jadwal' => $jadwal,
            'semester' => $this->semester->getAll(),
            'tahun_ajaran' => $this->tahunAjaran->getAll(),
            'semester_active' => $semester,
            'tajar_active' => $tahun_ajaran
        ];
        return view('jadwal/guru', $data);
    }
}


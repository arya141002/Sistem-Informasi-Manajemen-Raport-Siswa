<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function __construct(){
        $this->session = session();
    }
    public function index(): string
    {
        return view('login');
    }

    public function dashboard(){
        if(!$this->session->get('logged_in')){
            return redirect()->to('/');
        }

        $dataChart = $this->nilai->getRataRataPerKelas();
        $kelas = [];
        $semester1 = [];
        $semester2 = [];

        foreach ($dataChart as $row) {
            if (!in_array($row['nama_kelas'], $kelas)) {
                $kelas[] = $row['nama_kelas'];
            }

            if ($row['semester'] == 1) {
                $semester1[] = (float) $row['rata_rata'];
            } elseif ($row['semester'] == 2) {
                $semester2[] = (float) $row['rata_rata'];
            }
        }

        $data = [
            'title' => 'Dashboard',
            'user' => $this->session->get('user_data'),
            'jumlah_guru' => $this->guru->count() ?? 0,
            'jumlah_siswa' => $this->siswa->count() ?? 0,
            'jumlah_kelas' => $this->kelas->count() ?? 0,
            'rata_rata_nilai' => $this->nilai->countAverage() ?? 0,
            'akun' => $this->guru->getByUserId((int)$this->session->get('user_id')),
            'kelas' => $kelas,
            'semester1' => $semester1,
            'semester2' => $semester2,
        ];
        // var_dump($dataChart); die;
        return view('user/dashboard', $data);
    }
}

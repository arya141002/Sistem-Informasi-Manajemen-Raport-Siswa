<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use Dompdf\Dompdf;
use Dompdf\Options;

class NilaiController extends BaseController
{
    public function index($id)
    {
        if (session()->get('role_id') != 1) {
            return redirect()->to(BASEURLKU);
        }

        // Ambil data siswa
        $siswa = $this->siswa->get($id);
        if (!$siswa) {
            return redirect()->to(BASEURLKU)->with('error', 'Data siswa tidak ditemukan');
        }

        // Ambil nilai siswa
        $nilaiData = $this->nilai->getNilaiBySiswa($id);
        // var_dump($nilaiData);

        // Rekap per kelas & semester
        $rekap = [];
        foreach ($nilaiData as $row) {
            $kelas    = $row['nama_kelas'];
            $semester = ($row['semester'] == 1) ? 'Ganjil' : 'Genap';
            $tahun    = $row['start_year'] . ' - ' . $row['end_year'];

            $nilaiAkhir = ($row['nilai_tugas'] * 0.6) + ($row['nilai_uts'] * 0.2) + ($row['nilai_uas'] * 0.2);

            $key = $kelas . '-' . $semester;

            if (!isset($rekap[$key])) {
                $rekap[$key] = [
                    'kelas'     => $kelas,
                    'semester'  => $semester,
                    'tahun'     => $tahun,
                    'semb'      => $row['semester'],
                    'id'        => $row['id'],
                    'total'     => 0,
                    'jumlah'    => 0,
                ];
            }

            $rekap[$key]['total']  += $nilaiAkhir;
            $rekap[$key]['jumlah'] += 1;
        }

        foreach ($rekap as &$r) {
            $r['rata_rata'] = $r['jumlah'] > 0 ? round($r['total'] / $r['jumlah'], 2) : 0;
        }

        // return response()->setJSON($siswa);

        return view('nilai/index', [
            'title'  => 'Nilai Siswa - ' . $siswa['nama_lengkap'],
            'siswa'  => $siswa,
            'rekap'  => $rekap,
        ]);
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
        $data = [
            'title'  => 'Jadwal Mengajar',
            'jadwal' => $jampel,
            'semester' => $this->semester->getAll(),
            'tahun_ajaran' => $this->tahunAjaran->getAll(),
            'semester_active' => $semester,
            'tajar_active' => $tahun_ajaran
        ];
        // var_dump($jampel);
        // return response()->setJSON($jampel);
        return view('nilai/guru', $data);
    }

    public function detailnilai($id){
        if(session()->get('role_id') != 2){
            return redirect()->to(BASEURLKU);
        }
        $jadwal = $this->jadwal->getById($id);
        $data['mapel'] = $this->mapel->getById($jadwal['id_mapel']);
        $data['nilai'] = $this->nilai->getByIdjadwal($jadwal['id_jadwal']);
        $data['jadwal'] = $jadwal;
        // return response()->setJSON($data['nilai']);
        return view('nilai/detail', $data);
    }

    public function storenilai(){
        $id = $this->request->getVar('id_nilai');
        $harian = $this->request->getVar('nilai_tugas');
        $uts = $this->request->getVar('nilai_uts');
        $uas = $this->request->getVar('nilai_uas');

        $save = $this->nilai->updatenilai($id, $harian, $uts, $uas);
        if ($save) {
            session()->setFlashdata('success', 'Nilai berhasil diperbarui');
            return redirect()->back();
        } else {
            session()->setFlashdata('error', 'Gagal memperbarui nilai');
            return redirect()->back();
        }
    }

    public function siswa(){
        if(session()->get('role_id') != 3){
            return redirect()->to(BASEURLKU);
        }
        $siswa = $this->siswa->getById((int)session()->get('user_id'));
        $semesteractive = $this->semester->getactive();
        $tahun_ajaran_active = $this->tahunAjaran->getactive();
        $semester = $this->request->getGet('semester') ?? $semesteractive['id'];
        $tahun_ajaran = $this->request->getGet('tahun') ?? $tahun_ajaran_active['id'];
        $nilai = $this->nilai->getnilaiid($siswa['id'], $semester, $tahun_ajaran);
        $kelas = $this->kelas->riwayat($tahun_ajaran);
        $data = [
            'title'  => 'Nilai Siswa',
            'semester' => $this->semester->getAll(),
            'tahun_ajaran' => $this->tahunAjaran->getAll(),
            'semester_active' => $semester,
            'tajar_active' => $tahun_ajaran,
            'nilai' => $nilai,
            'kelas' => $kelas
        ];
        // var_dump($kelas);
        return view('nilai/siswa', $data);
    }

    public function print($id_siswa, $id_tahun_ajaran, $semester)
    {
        // Check if user is logged in
        if (!session()->get('user_id')) {
            return redirect()->to(BASEURLKU . 'login');
        }
        
        $role_id = session()->get('role_id');
        $user_id = session()->get('user_id');
        
        $siswa = $this->siswa->get($id_siswa);
        if (!$siswa) {
            return redirect()->to(BASEURLKU)->with('error', 'Data siswa tidak ditemukan');
        }

        // Authorization check
        $authorized = false;
        
        if ($role_id == 1) { // Admin
            $authorized = true;
        } elseif ($role_id == 2) { // Guru
            // Check if the teacher teaches this student in the given semester/year
            $guru = $this->guru->getByUserId($user_id);
            if ($guru) {
                // Check if the teacher has entered grades for this student in the specified semester and year
                $cekNilai = $this->nilai->db->table('nilai')
                    ->where('id_siswa', $id_siswa)
                    ->where('id_guru', $guru['id'])
                    ->where('semester', $semester)
                    ->where('tahun_ajaran', $id_tahun_ajaran)
                    ->countAllResults();
                    
                // Also check if the teacher teaches this student through scheduled classes
                $cekJadwal = $this->jadwal->db->table('jadwal_mengajar as j')
                    ->join('riwayat_kelas as rk', 'rk.id_kelas = j.id_kelas')
                    ->where('j.id_guru', $guru['id'])
                    ->where('rk.id_siswa', $id_siswa)
                    ->where('j.id_semester', $semester)
                    ->where('j.id_tahun_ajaran', $id_tahun_ajaran)
                    ->countAllResults();
                    
                // Additionally, check if the teacher is the wali kelas (class advisor) for this student
                $cekWaliKelas = $this->kelas->db->table('riwayat_kelas as rk')
                    ->join('kelas as k', 'k.id_kelas = rk.id_kelas')
                    ->where('k.id_wali_kelas', $guru['id'])
                    ->where('rk.id_siswa', $id_siswa)
                    ->where('rk.id_tahun_ajaran', $id_tahun_ajaran)
                    ->countAllResults();
                    
                // Also check if the teacher teaches any subject to students in the same class
                $cekKelasSama = $this->kelas->db->table('riwayat_kelas as rk')
                    ->join('jadwal_mengajar as jm', 'jm.id_kelas = rk.id_kelas')
                    ->where('jm.id_guru', $guru['id'])
                    ->where('rk.id_siswa', $id_siswa)
                    ->where('jm.id_tahun_ajaran', $id_tahun_ajaran)
                    ->where('jm.id_semester', $semester)
                    ->countAllResults();
                    
                if ($cekNilai > 0 || $cekJadwal > 0 || $cekWaliKelas > 0 || $cekKelasSama > 0) {
                    $authorized = true;
                }
            }
        } elseif ($role_id == 3) { // Siswa
            // Check if the student is viewing their own report
            $siswa_login = $this->siswa->getById($user_id);
            if ($siswa_login && $siswa_login['id'] == $id_siswa) {
                $authorized = true;
            }
        }
        
        if (!$authorized) {
            return redirect()->to(BASEURLKU)->with('error', 'Anda tidak memiliki akses untuk mencetak nilai ini');
        }

        $kelas = $this->kelas->riwayat($id_tahun_ajaran);
        $tahun_ajaran = $this->tahunAjaran->getById($id_tahun_ajaran);
        $nilai = $this->nilai->getnilaiid2($id_siswa, $semester, $id_tahun_ajaran);

        $wali_kelas = $this->kelas->getwalitrack($id_siswa, $id_tahun_ajaran);
        
        // If wali_kelas is null or empty, try to get the wali kelas from the class assignment
        if (!$wali_kelas) {
            // Get the student's class for this academic year
            $riwayat_kelas = $this->kelas->db->table('riwayat_kelas')
                ->where('id_siswa', $id_siswa)
                ->where('id_tahun_ajaran', $id_tahun_ajaran)
                ->get()->getRowArray();
                
            if ($riwayat_kelas) {
                $kelas_detail = $this->kelas->getById($riwayat_kelas['id_kelas']);
                if ($kelas_detail && isset($kelas_detail['id_wali_kelas'])) {
                    $wali_kelas = $this->guru->get($kelas_detail['id_wali_kelas']);
                }
            }
        }
            
        // return response()->setJSON($wali_kelas);

        // Load view ke HTML
        $html = view('nilai/raport_pdf', [
            'kelas' => $kelas,
            'siswa' => $siswa,
            'tahun_ajaran' => $tahun_ajaran,
            'nilai' => $nilai,
            'wali_kelas' => $wali_kelas
        ]);

        // Konfigurasi Dompdf
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);

        try {
            $dompdf = new Dompdf($options);
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            // Download langsung
            $dompdf->stream("raport-{$siswa['nama_lengkap']}.pdf", ["Attachment" => true]);
        } catch (\Exception $e) {
            // Log the error for debugging
            log_message('error', 'Error generating PDF: ' . $e->getMessage());
            return redirect()->to(BASEURLKU)->with('error', 'Terjadi kesalahan saat membuat laporan PDF');
        }
    }
}

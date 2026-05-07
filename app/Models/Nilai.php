<?php

namespace App\Models;

use CodeIgniter\Model;

class Nilai extends Model
{
    public function getAll(){
        $sql = "SELECT * FROM nilai";
        $dt = $this->db->query($sql);
        return $dt->getResultArray() ? $dt->getResultArray() : [];
    }

    public function countmedian(){
        $sql = "SELECT COUNT(*) as total FROM nilai";
        $dt = $this->db->query($sql);
        return $dt->getRowArray()['total'];
    }

    public function countAverage(){
        $sql = "SELECT AVG((nilai_tugas + nilai_uts + nilai_uas) / 3) as average FROM nilai";
        $dt = $this->db->query($sql);
        return $dt->getRowArray()['average'];
    }

        public function addnilai($id_siswa, $id_jadwal, $id_mapel, $id_guru, $tahun_ajaran, $semester, $nilai_tugas = 0.00, $nilai_uts = 0.00, $nilai_uas = 0.00){
            $sql = "INSERT INTO nilai (id_siswa, id_jadwal, id_mapel, id_guru, tahun_ajaran, semester, nilai_tugas, nilai_uts, nilai_uas)
                    VALUES (?,?,?,?,?,?,?,?,?)";
            $dt = $this->db->query($sql, [$id_siswa, $id_jadwal, $id_mapel, $id_guru, $tahun_ajaran, $semester, $nilai_tugas, $nilai_uts, $nilai_uas]);
            return $dt ? 1 : 0;
        }

    public function getByIdjadwal($id){
        $sql = "SELECT * FROM nilai 
                LEFT JOIN siswa ON siswa.id = nilai.id_siswa
                LEFT JOIN tahun_ajaran ON tahun_ajaran.id = nilai.tahun_ajaran
                LEFT JOIN semester ON semester.id = nilai.semester
                WHERE id_jadwal = ?";
        $dt = $this->db->query($sql, [$id]);
        return $dt->getResultArray() ? $dt->getResultArray() : [];
    }


    public function updatenilai($id, $nilai_tugas, $nilai_uts, $nilai_uas){
        $sql = "UPDATE nilai SET nilai_tugas = ?, nilai_uts = ?, nilai_uas = ? WHERE id_nilai = ?";
        $dt = $this->db->query($sql, [$nilai_tugas, $nilai_uts, $nilai_uas, $id]);
        return $dt ? 1 : 0;
    }

    public function getnilaiid($id, $semester, $tahun_ajaran){
        $sql = "SELECT * FROM nilai LEFT JOIN riwayat_kelas ON riwayat_kelas.id_tahun_ajaran = nilai.tahun_ajaran
                LEFT JOIN kelas ON riwayat_kelas.id_kelas = kelas.id_kelas
                LEFT JOIN mapel ON nilai.id_mapel = mapel.id_mapel
                WHERE nilai.id_siswa = ? AND nilai.semester = ? AND nilai.tahun_ajaran = ?";
        $dt = $this->db->query($sql, [$id, $semester, $tahun_ajaran]);
        return $dt->getResultArray() ? $dt->getResultArray() : [];
    }

    public function getRataRataPerKelas()
    {
        $sql = "SELECT 
                    k.id_kelas,
                    k.nama_kelas,
                    sm.id AS semester,
                    COALESCE(AVG((n.nilai_tugas * 0.6) + (n.nilai_uts * 0.2) + (n.nilai_uas * 0.2)), 0) AS rata_rata
                FROM kelas k
                CROSS JOIN semester sm
                LEFT JOIN siswa s ON s.kelas = k.id_kelas
                LEFT JOIN nilai n ON n.id_siswa = s.id AND n.semester = sm.id
                GROUP BY k.id_kelas, k.nama_kelas, sm.id
                ORDER BY k.id_kelas ASC, sm.id ASC";

        $dt = $this->db->query($sql);
        return $dt->getResultArray() ?: [];
    }

    public function getNilaiBySiswa($id_siswa)
    {
        $sql = "SELECT 
                    k.id_kelas,
                    k.nama_kelas,
                    m.nama_mapel,
                    n.nilai_tugas,
                    n.nilai_uts,
                    n.nilai_uas,
                    n.semester,
                    th.*
                FROM nilai n
                JOIN mapel m ON m.id_mapel = n.id_mapel
                JOIN riwayat_kelas rk ON rk.id_tahun_ajaran = n.tahun_ajaran AND rk.id_siswa = n.id_siswa
                JOIN tahun_ajaran th ON th.id = n.tahun_ajaran
                JOIN kelas k ON k.id_kelas = rk.id_kelas
                WHERE n.id_siswa = ?
                ORDER BY k.id_kelas ASC, n.semester ASC, m.nama_mapel ASC";

        $dt = $this->db->query($sql, [$id_siswa]);
        return $dt->getResultArray() ?: [];
    }

    public function getnilaiid2($id, $semester, $tahun_ajaran){
    $sql = "SELECT n.*, rk.id as id_riwayat, k.nama_kelas, m.nama_mapel, m.kkm 
            FROM nilai n
            LEFT JOIN riwayat_kelas rk 
                ON rk.id_tahun_ajaran = n.tahun_ajaran 
               AND rk.id_siswa = n.id_siswa        -- 🔑 tambahkan ini
            LEFT JOIN kelas k 
                ON rk.id_kelas = k.id_kelas
            LEFT JOIN mapel m 
                ON n.id_mapel = m.id_mapel
            WHERE n.id_siswa = ? 
              AND n.semester = ? 
              AND n.tahun_ajaran = ?";
    $dt = $this->db->query($sql, [$id, $semester, $tahun_ajaran]);
    return $dt->getResultArray() ?: [];
}

}

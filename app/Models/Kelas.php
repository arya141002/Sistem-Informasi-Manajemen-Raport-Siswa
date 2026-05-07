<?php

namespace App\Models;

use CodeIgniter\Model;

class Kelas extends Model
{
    public function getAll(){
        $sql = "SELECT * FROM kelas LEFT JOIN guru ON kelas.id_wali_kelas = guru.id";
        $dt = $this->db->query($sql);
        return $dt->getResultArray() ? $dt->getResultArray() : [];
    }

    public function count(){
        $sql = "SELECT COUNT(*) as total FROM kelas";
        $dt = $this->db->query($sql);
        return $dt->getRowArray()['total'];
    }

    public function store($nama, $wali_kelas){
        $sql = "INSERT INTO kelas (nama_kelas, id_wali_kelas) VALUES (?, ?)";
        $dt = $this->db->query($sql, [$nama, $wali_kelas]);
        return $dt ? 1 : 0;
    }

    public function getById($id){
        $sql = "SELECT * FROM kelas WHERE id_kelas = ?";
        $dt = $this->db->query($sql, [$id]);
        return $dt->getRowArray() ? $dt->getRowArray() : null;
    }

    public function updatex($id, $nama, $wali_kelas){
        $sql = "UPDATE kelas SET nama_kelas = ?, id_wali_kelas = ? WHERE id_kelas = ?";
        $dt = $this->db->query($sql, [$nama, $wali_kelas, $id]);
        return $dt ? 1 : 0;
    }

    public function hapus($id){
        $sql = "DELETE FROM kelas WHERE id_kelas = ?";
        $dt = $this->db->query($sql, [$id]);
        return $dt ? 1 : 0;
    }

    public function getByWaliKelas($wali_kelas_id){
        $sql = "SELECT * FROM kelas WHERE id_wali_kelas = ?";
        $dt = $this->db->query($sql, [$wali_kelas_id]);
        return $dt->getRowArray() ? $dt->getRowArray() : null;
    }

    public function riwayat($tahun){
        $sql = "SELECT * FROM riwayat_kelas LEFT JOIN kelas ON kelas.id_kelas = riwayat_kelas.id_kelas
                WHERE riwayat_kelas.id_tahun_ajaran = '$tahun'";
        $dt = $this->db->query($sql);
        return $dt->getRowArray() ? $dt->getRowArray() : null;
    }

    public function riwayat_kelas($id_siswa, $id_kelas, $tahun_ajaran){
        $sql = "INSERT INTO riwayat_kelas (id_siswa, id_kelas, id_tahun_ajaran)
                VALUES ($id_siswa, $id_kelas, $tahun_ajaran)";
        $dt = $this->db->query($sql);
        return $dt ? 1 : 0;
    }

    public function updatekelas($id_siswa, $id_kelas){
        $sql = "UPDATE kelas SET id_kelas = '$id_kelas' WHERE id_siswa = '$id_siswa'";
        $dt = $this->db->query($sql);
        return $dt ? 1 : 0;
    }

    public function getwalitrack($id_siswa, $id_tahun){
        $sql = "SELECT * FROM riwayat_kelas 
                LEFT JOIN guru ON guru.id = riwayat_kelas.id_wali_kelas
                WHERE riwayat_kelas.id_siswa = '$id_siswa' AND riwayat_kelas.id_tahun_ajaran = '$id_tahun'";
        $dt = $this->db->query($sql);
        return $dt->getRowArray() ? $dt->getRowArray() : null;
    }
}

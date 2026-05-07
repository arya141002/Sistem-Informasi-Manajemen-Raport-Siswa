<?php

namespace App\Models;

use CodeIgniter\Model;

class Siswa extends Model
{
    public function getAll(){
        $sql = "SELECT * FROM siswa LEFT JOIN kelas ON siswa.kelas = kelas.id_kelas";
        $dt = $this->db->query($sql);
        return $dt->getResultArray() ? $dt->getResultArray() : [];
    }

    public function count(){
        $sql = "SELECT COUNT(*) as total FROM siswa";
        $dt = $this->db->query($sql);
        return $dt->getRowArray()['total'];
    }

    public function store($nis, $nama_lengkap, $alamat, $kelas, $tanggal_lahir, $user_id){
        $sql = "INSERT INTO siswa (nis, nama_lengkap, alamat, kelas, tanggal_lahir, user_id) VALUES (?, ?, ?, ?, ?, ?)";
        $dt = $this->db->query($sql, [$nis, $nama_lengkap, $alamat, $kelas, $tanggal_lahir, $user_id]);
        return $dt;
    }

    public function get($id){
        $sql = "SELECT siswa.id as id_siswa, siswa.*, users.* FROM siswa LEFT JOIN kelas ON siswa.kelas = kelas.id_kelas LEFT JOIN users ON siswa.user_id = users.id WHERE siswa.id = ?";
        $dt = $this->db->query($sql, [$id]);
        return $dt->getRowArray() ? $dt->getRowArray() : false;
    }

    public function getnis($id){
        $sql = "SELECT siswa.id as id_siswa, siswa.*, users.* FROM siswa LEFT JOIN kelas ON siswa.kelas = kelas.id_kelas LEFT JOIN users ON siswa.user_id = users.id WHERE siswa.nis = ?";
        $dt = $this->db->query($sql, [$id]);
        return $dt->getRowArray() ? $dt->getRowArray() : false;
    }

    public function deletex($id){
        $sql = "DELETE FROM siswa WHERE id = ?";
        $dt = $this->db->query($sql, [$id]);
        return $dt;
    }

    public function updatex($id, $nis, $nama_lengkap, $alamat, $kelas, $tanggal_lahir){
        $sql = "UPDATE siswa SET nis = ?, nama_lengkap = ?, alamat = ?, kelas = ?, tanggal_lahir = ? WHERE id = ?";
        $dt = $this->db->query($sql, [$nis, $nama_lengkap, $alamat, $kelas, $tanggal_lahir, $id]);
        return $dt;
    }

    public function countByKelas($kelas_id){
        $sql = "SELECT COUNT(*) as total FROM siswa WHERE kelas = ?";
        $dt = $this->db->query($sql, [$kelas_id]);
        return $dt->getRowArray()['total'] ?? 0;
    }

    public function getByKelas($kelas_id){
        $sql = "SELECT * FROM siswa WHERE kelas = ?";
        $dt = $this->db->query($sql, [$kelas_id]);
        return $dt->getResultArray() ? $dt->getResultArray() : [];
    }

    public function getById($id){
        $sql = "SELECT * FROM siswa WHERE user_id = ?";
        $dt = $this->db->query($sql, [$id]);
        return $dt->getRowArray() ? $dt->getRowArray() : false;
    }

    public function getbyclass($kelas){
        $sql = "SELECT * FROM siswa WHERE kelas = '$kelas'";
        $dt = $this->db->query($sql);
        return $dt->getResultArray() ? $dt->getResultArray() : [];
    }
}

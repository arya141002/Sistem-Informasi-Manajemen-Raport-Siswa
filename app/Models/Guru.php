<?php

namespace App\Models;

use CodeIgniter\Model;

class Guru extends Model
{
    public function getAll(){
        $sql = "SELECT * FROM guru LEFT JOIN mapel ON guru.mapel = mapel.kode_mapel";
        $dt = $this->db->query($sql);
        return $dt->getResultArray() ? $dt->getResultArray() : [];
    }

    public function count(){
        $sql = "SELECT COUNT(*) as total FROM guru";
        $dt = $this->db->query($sql);
        return $dt->getRowArray()['total'];
    }

    public function store($nip, $nama_lengkap, $alamat, $mapel, $tanggal_lahir, $user_id){
        $sql = "INSERT INTO guru (nip, nama_lengkap, alamat, mapel, tanggal_lahir, user_id) VALUES (?, ?, ?, ?, ?, ?)";
        $dt = $this->db->query($sql, [$nip, $nama_lengkap, $alamat, $mapel, $tanggal_lahir, $user_id]);
        return $dt ? 1 : 0;
    }

    public function deletex($id){
        $sql = "DELETE FROM guru WHERE id = ?";
        $dt = $this->db->query($sql, [$id]);
        return $dt ? 1 : 0;
    }

    public function getById($id){
        $sql = "SELECT * FROM guru LEFT JOIN users ON guru.user_id = users.id WHERE guru.id = ?";
        $dt = $this->db->query($sql, [$id]);
        return $dt->getRowArray() ? $dt->getRowArray() : null;
    }

    public function updatex($id, $nip, $nama_lengkap, $alamat, $mapel, $tanggal_lahir){
        $sql = "UPDATE guru SET nip = ?, nama_lengkap = ?, alamat = ?, mapel = ?, tanggal_lahir = ? WHERE id = ?";
        $dt = $this->db->query($sql, [$nip, $nama_lengkap, $alamat, $mapel, $tanggal_lahir, $id]);
        return $dt ? 1 : 0;
    }

    public function getByUserId($user_id){
        $sql = "SELECT * FROM guru LEFT JOIN mapel ON guru.mapel = mapel.kode_mapel WHERE guru.user_id = ?";
        $dt = $this->db->query($sql, [$user_id]);
        return $dt->getRowArray() ? $dt->getRowArray() : null;
    }
}

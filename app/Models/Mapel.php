<?php

namespace App\Models;

use CodeIgniter\Model;

class Mapel extends Model
{
    public function getAll(){
        $sql = "SELECT * FROM mapel";
        $dt = $this->db->query($sql);
        return $dt->getResultArray() ? $dt->getResultArray() : [];
    }

    public function count(){
        $sql = "SELECT COUNT(*) as total FROM mapel";
        $dt = $this->db->query($sql);
        return $dt->getRowArray()['total'];
    }

    public function store($kode, $nama, $KKM){
        $sql = "INSERT INTO mapel (kode_mapel, nama_mapel, kkm) VALUES (?, ?, ?)";
        $dt = $this->db->query($sql, [$kode, $nama, $KKM]);
        return $dt ? 
        1 : 0;
    }

    public function getById($id){
        $sql = "SELECT * FROM mapel WHERE id_mapel = ?";
        $dt = $this->db->query($sql, [$id]);
        return $dt->getRowArray() ? $dt->getRowArray() : null;
    }

    public function updatex($id, $nama, $KKM){
        $sql = "UPDATE mapel SET nama_mapel = ?, kkm = ? WHERE id_mapel = ?";
        $dt = $this->db->query($sql, [$nama, $KKM, $id]);
        return $dt ? 1 : 0;
    }

    public function hapus($id){
        $sql = "DELETE FROM mapel WHERE id_mapel = ?";
        $dt = $this->db->query($sql, [$id]);
        return $dt ? 1 : 0;
    }
}

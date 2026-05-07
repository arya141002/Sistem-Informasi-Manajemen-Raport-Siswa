<?php

namespace App\Models;

use CodeIgniter\Model;

class TahunAjaran extends Model
{
    public function getAll(){
        $sql = "SELECT * FROM tahun_ajaran";
        $dt = $this->db->query($sql);
        return $dt->getResultArray() ? $dt->getResultArray() : [];
    }

    public function store($start_year, $end_year){
        $sql = "INSERT INTO tahun_ajaran (start_year, end_year) VALUES (?, ?)";
        $dt = $this->db->query($sql, [$start_year, $end_year]);
        return $dt ? 1 : 0;
    }

    public function deletex($id){
        $sql = "DELETE FROM tahun_ajaran WHERE id = ?";
        $dt = $this->db->query($sql, [$id]);
        return $dt ? 1 : 0;
    }

    public function getById($id){
        $sql = "SELECT * FROM tahun_ajaran WHERE id = ?";
        $dt = $this->db->query($sql, [$id]);
        return $dt->getRowArray() ? $dt->getRowArray() : null;
    }

    public function updatex($id, $start_year, $end_year){
        $sql = "UPDATE tahun_ajaran SET start_year = ?, end_year = ? WHERE id = ?";
        $dt = $this->db->query($sql, [$start_year, $end_year, $id]);
        return $dt ? 1 : 0;
    }

    public function getactive(){
        $sql = "SELECT id FROM tahun_ajaran WHERE status = 'active'";
        $dt = $this->db->query($sql);
        return $dt->getRowArray() ? $dt->getRowArray() : null;
    }
}

<?php

namespace App\Models;

use CodeIgniter\Model;

class Semester extends Model
{
    public function getAll(){
        $sql = "SELECT * FROM semester";
        $dt = $this->db->query($sql);
        return $dt->getResultArray() ? $dt->getResultArray() : [];
    }

    public function getactive(){
        $sql = "SELECT id FROM semester WHERE status = 'active'";
        $dt = $this->db->query($sql);
        return $dt->getRowArray() ? $dt->getRowArray() : null;
    }
}

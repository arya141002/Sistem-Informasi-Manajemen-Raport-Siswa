<?php

namespace App\Models;

use CodeIgniter\Model;

class User extends Model
{
    public function get($username){
        $sql = "SELECT * FROM users WHERE username = '$username'";
        $dt = $this->db->query($sql);
        return $dt->getRowArray() ? $dt->getRowArray() : null;
    }

    public function store($username, $password, $role_id){
        $sql = "INSERT INTO users (username, password, role_id) VALUES ('$username', '$password', '$role_id')";
        $this->db->query($sql);
        return $this->db->affectedRows() > 0;
    }

    public function count(){
        $sql = "SELECT COUNT(*) as total FROM users";
        $dt = $this->db->query($sql);
        return $dt->getRowArray()['total'];
    }
    
    public function deletec($id){
        $sql = "DELETE FROM users WHERE id = '$id'";
        $dt = $this->db->query($sql);
        return $dt ? 1 : 0;
    }
}

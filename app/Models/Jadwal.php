<?php

namespace App\Models;

use CodeIgniter\Model;

class Jadwal extends Model
{
    public function getAll(){
        $sql = "SELECT jadwal.*, kelas.nama_kelas, mapel.nama_mapel, guru.nama_lengkap, semester.nama as semester, tahun_ajaran.start_year, tahun_ajaran.end_year FROM jadwal_mengajar AS jadwal 
                LEFT JOIN kelas ON jadwal.id_kelas = kelas.id_kelas 
                LEFT JOIN mapel ON jadwal.id_mapel = mapel.id_mapel 
                LEFT JOIN guru ON jadwal.id_guru = guru.id
                LEFT JOIN semester ON jadwal.id_semester = semester.id
                LEFT JOIN tahun_ajaran ON jadwal.id_tahun_ajaran = tahun_ajaran.id";
        $dt = $this->db->query($sql);
        return $dt->getResultArray() ? $dt->getResultArray() : [];
    }

    public function store($kelas, $mapel, $guru, $semester, $hari, $tahun_ajaran){
        $sql = "INSERT INTO jadwal_mengajar 
        (id_guru, id_kelas, id_mapel, id_semester, id_tahun_ajaran, hari, `created_at`) 
        VALUES ('$guru', '$kelas', '$mapel', '$semester', '$tahun_ajaran', '$hari', NOW())";
        $dt = $this->db->query($sql);
         return $this->db->insertID();
    }

    public function deletex($id){
        $sql = "DELETE FROM jadwal_mengajar WHERE id_jadwal = ?";
        $dt = $this->db->query($sql, [$id]);
        return $dt ? 1 : 0;
    }

    public function getById($id){
        $sql = "SELECT * FROM jadwal_mengajar 
                LEFT JOIN kelas ON kelas.id_kelas = jadwal_mengajar.id_kelas 
                LEFT JOIN tahun_ajaran ON tahun_ajaran.id = jadwal_mengajar.id_tahun_ajaran
                LEFT JOIN semester ON semester.id = jadwal_mengajar.id_semester
                LEFT JOIN guru ON guru.id = jadwal_mengajar.id_guru
                WHERE jadwal_mengajar.id_jadwal = ?";
        $dt = $this->db->query($sql, [$id]);
        return $dt->getRowArray() ? $dt->getRowArray() : null;
    }

    public function updatex($id, $kelas, $mapel, $guru, $semester, $hari, $tahun_ajaran){
        $sql = "UPDATE jadwal_mengajar SET id_kelas = ?, id_mapel = ?, id_guru = ?, id_semester = ?, hari = ?, id_tahun_ajaran = ? WHERE id_jadwal = ?";
        $dt = $this->db->query($sql, [$kelas, $mapel, $guru, $semester, $hari, $tahun_ajaran, $id]);
        return $dt ? 1 : 0;
    }

    public function getjadwal($id_guru, $semester, $tahun_ajaran){
        $sql = "SELECT 
                    jadwal.id_jadwal,
                    jadwal.hari,
                    mapel.nama_mapel,
                    kelas.nama_kelas,
                    tahun_ajaran.start_year,
                    tahun_ajaran.end_year,
                    semester.nama AS semester_nama
                FROM jadwal_mengajar AS jadwal
                LEFT JOIN kelas ON jadwal.id_kelas = kelas.id_kelas 
                LEFT JOIN mapel ON jadwal.id_mapel = mapel.id_mapel
                LEFT JOIN semester ON jadwal.id_semester = semester.id
                LEFT JOIN tahun_ajaran ON jadwal.id_tahun_ajaran = tahun_ajaran.id
                WHERE jadwal.id_guru = ? AND jadwal.id_semester = ? AND jadwal.id_tahun_ajaran = ?
                ORDER BY FIELD(jadwal.hari, 'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'),
                        kelas.nama_kelas;";
        $dt = $this->db->query($sql, [$id_guru, $semester, $tahun_ajaran]);
        return $dt->getResultArray() ? $dt->getResultArray() : [];
    }
}

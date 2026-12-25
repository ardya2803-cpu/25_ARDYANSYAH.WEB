<?php
include('Model.php');

class KategoriModel extends Model{
    private $db;
    private $table = 'm_kategori';

    public function __construct(){
        include('../lib/Connection.php');
        $this->db = $db;
        $this->db->set_charset('utf8');
    }
    public function insertData($data){
        $query = $this->db->prepare("insert into {$this->table} (kategori_kode, kategori_nama) values(?,?)");
        $query->bind_param('ss', $data['kategori_kode'], $data['kategori_nama']);
        $query->execute();
    }
    public function getData(){
        return $this->db->query("select * from {$this->table}");
    }
    public function getDataById($id){
        $query = $this->db->prepare("select * from {$this->table} where kategori_id = ?");
        $query->bind_param('i', $id);
        $query->execute();
        return $query->get_result()->fetch_assoc();
    }
    public function updateData($id, $data){
        $query = $this->db->prepare("update {$this->table} set kategori_kode = ?, kategori_nama = ? where kategori_id = ?");
        $query->bind_param('ssi', $data['kategori_kode'], $data['kategori_nama'], $id);
        $query->execute();
    }
    public function deleteData($id){
        $query = $this->db->prepare("delete from {$this->table} where kategori_id = ?");
        $query->bind_param('i', $id);
        $query->execute();
    }
}

<?php
include('Model.php');

class BukuModel extends Model{
    private $db;
    private $table = 'm_buku';

    public function __construct(){
        include('../lib/Connection.php');
        $this->db = $db;
        $this->db->set_charset('utf8');
    }
    public function insertData($data){
        $query = $this->db->prepare("insert into {$this->table} (kategori_id, buku_kode, buku_nama, jumlah) values(?,?,?,?)");
        $query->bind_param('issi', $data['kategori_id'], $data['buku_kode'], $data['buku_nama'], $data['jumlah']);
        $query->execute();
    }
    public function getData(){
        return $this->db->query("select b.*, k.kategori_nama from {$this->table} b left join m_kategori k on k.kategori_id = b.kategori_id");
    }
    public function getDataById($id){
        $query = $this->db->prepare("select * from {$this->table} where buku_id = ?");
        $query->bind_param('i', $id);
        $query->execute();
        return $query->get_result()->fetch_assoc();
    }
    public function updateData($id, $data){
        $query = $this->db->prepare("update {$this->table} set kategori_id = ?, buku_kode = ?, buku_nama = ?, jumlah = ? where buku_id = ?");
        $query->bind_param('issii', $data['kategori_id'], $data['buku_kode'], $data['buku_nama'], $data['jumlah'], $id);
        $query->execute();
    }
    public function deleteData($id){
        $query = $this->db->prepare("delete from {$this->table} where buku_id = ?");
        $query->bind_param('i', $id);
        $query->execute();
    }
}

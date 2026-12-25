<?php
include('../lib/Session.php');
$session = new Session();
if($session->get('is_login') !== true){
    header('Location: ../login.php');
    exit;
}
include_once('../model/BukuModel.php');
include_once('../lib/Secure.php');

$act = isset($_GET['act']) ? strtolower($_GET['act']) : '';
$id = (isset($_GET['id']) && ctype_digit($_GET['id'])) ? $_GET['id'] : 0;
$buku = new BukuModel();

if($act == 'load'){
    $data = $buku->getData();
    $result = ['data' => []];
    $i = 1;
    while($row = $data->fetch_assoc()){
        $result['data'][] = [
            $i++,
            $row['buku_kode'],
            $row['buku_nama'],
            $row['kategori_nama'],
            $row['jumlah'],
            '<button class="btn btn-sm btn-warning" onclick="editData('.$row['buku_id'].')"><i class="fa fa-edit"></i></button>
             <button class="btn btn-sm btn-danger" onclick="deleteData('.$row['buku_id'].')"><i class="fa fa-trash"></i></button>'
        ];
    }
    echo json_encode($result);
}
if($act == 'get'){
    echo json_encode($buku->getDataById($id));
}
if($act == 'save' || $act == 'update'){
    $data = [
        'kategori_id' => antiSqlInjection($_POST['kategori_id']),
        'buku_kode' => antiSqlInjection($_POST['buku_kode']),
        'buku_nama' => antiSqlInjection($_POST['buku_nama']),
        'jumlah' => antiSqlInjection($_POST['jumlah'])
    ];
    if($act == 'save') $buku->insertData($data); else $buku->updateData($id, $data);
    echo json_encode(['status' => true, 'message' => 'Data berhasil disimpan.']);
}
if($act == 'delete'){
    $buku->deleteData($id);
    echo json_encode(['status' => true, 'message' => 'Data berhasil dihapus.']);
}

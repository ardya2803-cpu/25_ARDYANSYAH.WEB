<?php
include('lib/Connection.php');
$kategori = $db->query("select * from m_kategori order by kategori_nama");
while($k = $kategori->fetch_assoc()){
    echo '<option value="'.$k['kategori_id'].'">'.$k['kategori_nama'].'</option>';
}

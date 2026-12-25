<?php include 'auth.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="<?= $_SESSION['csrf_token'] ?>">
    <title>Data Anggota</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.2/css/all.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.19/css/dataTables.bootstrap4.min.css">
</head>
<body>
<nav class="navbar navbar-dark bg-primary"><a class="navbar-brand" href="index.php">CRUD Dengan Ajax</a></nav>
<div class="container">
    <h2 class="text-center my-3">Data Anggota</h2>
    <form id="form-data">
        <input type="hidden" name="id" id="id">
        <div class="row">
            <div class="col-sm-9 form-group">
                <label>Nama</label>
                <input type="text" name="nama" id="nama" class="form-control">
                <p class="text-danger" id="err_nama"></p>
            </div>
            <div class="col-sm-3 form-group">
                <label>Jenis Kelamin</label><br>
                <input type="radio" name="jenis_kelamin" id="jenkel1" value="L"> Laki-laki
                <input type="radio" name="jenis_kelamin" id="jenkel2" value="P"> Perempuan
                <p class="text-danger" id="err_jenis_kelamin"></p>
            </div>
        </div>
        <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat" id="alamat" class="form-control"></textarea>
            <p class="text-danger" id="err_alamat"></p>
        </div>
        <div class="form-group">
            <label>No Telepon</label>
            <input type="number" name="no_telp" id="no_telp" class="form-control">
            <p class="text-danger" id="err_no_telp"></p>
        </div>
        <button type="button" id="simpan" class="btn btn-primary"><i class="fa fa-save"></i> Simpan</button>
    </form>
    <hr>
    <div class="data"></div>
</div>
<div class="text-center">&copy; <?= date('Y') ?> Desain dan Pemrograman Web</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
<script src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.19/js/dataTables.bootstrap4.min.js"></script>
<script>
$(document).ready(function () {
    $.ajaxSetup({ headers: { 'Csrf-Token': $('meta[name="csrf-token"]').attr('content') } });
    $('.data').load('data.php');

    $('#simpan').click(function () {
        var kosong = false;
        function cek(id, salah, pesan) {
            $('#err_' + id).text(salah ? pesan : '');
            if (salah) kosong = true;
        }
        cek('nama', $('#nama').val() == '', 'Nama Harus Diisi');
        cek('jenis_kelamin', $('input[name=jenis_kelamin]:checked').length == 0, 'Jenis Kelamin Harus Dipilih');
        cek('alamat', $('#alamat').val() == '', 'Alamat Harus Diisi');
        cek('no_telp', $('#no_telp').val() == '', 'No Telepon Harus Diisi');
        if (kosong) return;

        $.post('form_action.php', $('#form-data').serialize(), function () {
            $('.data').load('data.php');
            $('#id').val('');
            $('#form-data')[0].reset();
        }).fail(function (r) { console.log(r.responseText); });
    });

    $(document).on('click', '.edit_data', function () {
        $.post('get_data.php', { id: $(this).attr('id') }, function (d) {
            $('#form-data .text-danger').text('');
            $('#id').val(d.id);
            $('#nama').val(d.nama);
            $('#alamat').val(d.alamat);
            $('#no_telp').val(d.no_telp);
            $(d.jenis_kelamin == 'L' ? '#jenkel1' : '#jenkel2').prop('checked', true);
            $('html, body').animate({ scrollTop: 0 }, 'slow');
        }, 'json');
    });

    $(document).on('click', '.hapus_data', function () {
        $.post('hapus_data.php', { id: $(this).attr('id') }, function () {
            $('.data').load('data.php');
        });
    });
});
</script>
</body>
</html>
<section class="content-header">
  <div class="container-fluid"><div class="row mb-2">
    <div class="col-sm-6"><h1>Buku</h1></div>
    <div class="col-sm-6"><ol class="breadcrumb float-sm-right"><li class="breadcrumb-item"><a href="index.php">Home</a></li><li class="breadcrumb-item active">Buku</li></ol></div>
  </div></div>
</section>
<section class="content">
  <div class="card">
    <div class="card-header">
      <h3 class="card-title">Daftar Buku</h3>
      <div class="card-tools"><button type="button" class="btn btn-primary" onclick="tambahData()">Tambah</button></div>
    </div>
    <div class="card-body">
      <table class="table table-sm table-bordered table-striped" id="table-data">
        <thead><tr><th>No</th><th>Kode Buku</th><th>Judul Buku</th><th>Kategori</th><th>Jumlah</th><th>Aksi</th></tr></thead>
        <tbody></tbody>
      </table>
    </div>
  </div>
</section>

<div class="modal fade" id="form-data">
  <form action="action/bukuAction.php?act=save" method="post" id="form-tambah">
    <div class="modal-dialog modal-md"><div class="modal-content">
      <div class="modal-header"><h4 class="modal-title">Form Buku</h4></div>
      <div class="modal-body">
          <div class="form-group"><label>Kategori</label><select class="form-control" name="kategori_id" id="kategori_id"><option value="">- Pilih -</option><?php include('model/pilihan_kategori.php'); ?></select></div>
          <div class="form-group"><label>Kode Buku</label><input type="text" class="form-control" name="buku_kode" id="buku_kode"></div>
          <div class="form-group"><label>Judul Buku</label><input type="text" class="form-control" name="buku_nama" id="buku_nama"></div>
          <div class="form-group"><label>Jumlah</label><input type="number" class="form-control" name="jumlah" id="jumlah"></div>
      </div>
      <div class="modal-footer justify-content-between">
        <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan</button>
      </div>
    </div></div>
  </form>
</div>

<script>
var tabelData;
function tambahData(){
  $('#form-tambah')[0].reset();
  $('#form-tambah').attr('action', 'action/bukuAction.php?act=save');
  $('#form-data').modal('show');
}
function editData(id){
  $.post('action/bukuAction.php?act=get&id=' + id, function(response){
    var data = JSON.parse(response);
    $('#form-tambah').attr('action', 'action/bukuAction.php?act=update&id=' + id);
    $('#kategori_id').val($('<textarea>').html(data.kategori_id).text());
    $('#buku_kode').val($('<textarea>').html(data.buku_kode).text());
    $('#buku_nama').val($('<textarea>').html(data.buku_nama).text());
    $('#jumlah').val($('<textarea>').html(data.jumlah).text());
    $('#form-data').modal('show');
  });
}
function deleteData(id){
  if(confirm('Apakah anda yakin?')){
    $.post('action/bukuAction.php?act=delete&id=' + id, function(response){
      var result = JSON.parse(response);
      if(result.status) tabelData.ajax.reload(); else alert(result.message);
    });
  }
}
$(document).ready(function(){
  tabelData = $('#table-data').DataTable({ ajax: 'action/bukuAction.php?act=load' });
  $('#form-tambah').validate({
    rules: { kategori_id: { required: true }, buku_kode: { required: true, minlength: 3 }, buku_nama: { required: true, minlength: 3 }, jumlah: { required: true, min: 0 } },
    errorElement: 'span',
    errorPlacement: function(error, element){ error.addClass('invalid-feedback'); element.closest('.form-group').append(error); },
    highlight: function(element){ $(element).addClass('is-invalid'); },
    unhighlight: function(element){ $(element).removeClass('is-invalid'); },
    submitHandler: function(form){
      $.post($(form).attr('action'), $(form).serialize(), function(response){
        var result = JSON.parse(response);
        if(result.status){ $('#form-data').modal('hide'); tabelData.ajax.reload(); }
        else alert(result.message);
      });
    }
  });
});
</script>

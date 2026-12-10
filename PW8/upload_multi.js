$(document).ready(function(){
    $('#upload-form').submit(function(e){
        e.preventDefault();

        // Cek dulu ada file yang dipilih atau belum
        if ($('#files')[0].files.length === 0) {
            $('#status').html('Pilih minimal satu gambar dulu.');
            return;
        }

        var formData = new FormData(this);

        $.ajax({
            type: 'POST',
            url: 'upload_multi_ajax.php',
            data: formData,
            cache: false,
            contentType: false,
            processData: false,
            success: function(response){
                $('#status').html(response);
            },
            error: function(){
                $('#status').html('Terjadi kesalahan saat mengunggah gambar.');
            }
        });
    });
});

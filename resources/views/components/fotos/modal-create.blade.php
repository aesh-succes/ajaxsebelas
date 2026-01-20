<!-- Modal -->
<div class="modal fade" id="modal-create" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">TAMBAH FOTO</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <div class="form-group">
                    <label for="name" class="control-label">judul</label>
                    <input type="text" class="form-control" id="judul">
                    <div class="alert alert-danger mt-2 d-none" role="alert" id="alert-judul"></div>
                </div>
                

                <div class="form-group">
                    <label class="control-label">deskripsi</label>
                    <textarea class="form-control" id="deskripsi" rows="4"></textarea>
                    <div class="alert alert-danger mt-2 d-none" role="alert" id="alert-deskripsi"></div>
                </div>

                <div class="form-group">
                    <label for="name" class="control-label">tanggal_unggah</label>
                    <input type="date" class="form-control" id="tanggal_unggah">
                    <div class="alert alert-danger mt-2 d-none" role="alert" id="alert-tanggal_unggah"></div>
                </div>

                <div class="form-group">
                    <label for="name" class="control-label">image</label>
                    <input type="file" class="form-control" id="image">
                    <div class="alert alert-danger mt-2 d-none" role="alert" id="alert-image"></div>
                </div>

                <div class="form-group">
                    <label for="name" class="control-label">album_id</label>
                    <input type="number" class="form-control" id="album_id">
                    <div class="alert alert-danger mt-2 d-none" role="alert" id="alert-album_id"></div>
                </div>

                <div class="form-group">
                    <label for="name" class="control-label">user_id</label>
                    <input type="number" class="form-control" id="user_id">
                    <div class="alert alert-danger mt-2 d-none" role="alert" id="alert-user_id"></div>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">TUTUP</button>
                <button type="button" class="btn btn-primary" id="store">SIMPAN</button>
            </div>
        </div>
    </div>
</div>

<script>
    //button create foto event
    $('body').on('click', '#btn-create-foto', function () {

        //open modal
        $('#modal-create').modal('show');
    });

    //action create post
    $('#store').click(function(e) {
        e.preventDefault();

        //define variable
        let formData = new FormData();
        let judul   = $('#judul').val();
        let deskripsi = $('#deskripsi').val();
        let tanggal_unggah = $('#tanggal_unggah').val();  
        let image = $('#image')[0].files[0];    
        let album_id = $('#album_id').val();    
        let user_id = $('#user_id').val();
        let token   = $("meta[name='csrf-token']").attr("content");
        
        formData.append('judul',judul);
        formData.append('deskripsi',deskripsi);
        formData.append('tanggal_unggah',tanggal_unggah);
        formData.append('image',image);
        formData.append('album_id',album_id);
        formData.append('user_id',user_id);
        formData.append('_token',token)

        //ajax
        $.ajax({

            url: `/fotos`,
            type: "POST",
            cache: false,
            data: formData,
            contentType:false,
            processData:false,
           /* data: {
                "judul": judul,
                "deskripsi": deskripsi,
                "tanggal_unggah": tanggal_unggah,
                "image": image,
                "album_id": album_id,
                "user_id": user_id,
                "_token": token
            },*/
            success:function(response){

                //show success message
                Swal.fire({
                    type: 'success',
                    icon: 'success',
                    title: `${response.message}`,
                    showConfirmButton: false,
                    timer: 3000
                });

                //data foto
                let foto = `
                    <tr id="index_${response.data.id}">
                        <td>${response.data.judul}</td>
                        <td>${response.data.deskripsi}</td>
                        <td>${response.data.tanggal_unggah}</td>
                        <td>${response.data.image}</td>
                        <td>${response.data.album_id}</td>
                        <td>${response.data.user_id}</td>
                        <td class="text-center">
                            <a href="javascript:void(0)" id="btn-edit-foto" data-id="${response.data.id}" class="btn btn-primary btn-sm">EDIT</a>
                            <a href="javascript:void(0)" id="btn-delete-foto" data-id="${response.data.id}" class="btn btn-danger btn-sm">DELETE</a>
                        </td>
                    </tr>
                `;
                
                //append to table
                $('#table-fotos').prepend(foto);
                
                //clear form
                $('#judul').val('');
                $('#deskripsi').val('');
                $('#tanggal_unggah').val('');
                $('#image').val('');
                $('#album_id').val('');
                $('#user_id').val('');


                //close modal
                $('#modal-create').modal('hide');
                

            },
           /*error:function(error){
                
                if(error.responseJSON.judul[0]) {

                    //show alert
                    $('#alert-judul').removeClass('d-none');
                    $('#alert-judul').addClass('d-block');

                    //add message to alert
                    $('#alert-judul').html(error.responseJSON.judul[0]);
                } 

                if(error.responseJSON.deskripsi[0]) {

                    //show alert
                    $('#alert-deskripsi').removeClass('d-none');
                    $('#alert-deskripsi').addClass('d-block');

                    //add message to alert
                    $('#alert-deskripsi').html(error.responseJSON.deskripsi[0]);
                } 

                if(error.responseJSON.tanggal_unggah[0]) {

                    //show alert
$('#alert-tanggal_unggah').removeClass('d-none');
$('#alert-tanggal_unggah').addClass('d-block');
            
//add message to alert
$('#alert-tanggal_unggah').html(error.responseJSON.tanggal_unggah[0]);
}       

if(error.responseJSON.image[0]) {

//show alert
$('#alert-image').removeClass('d-none');
$('#alert-image').addClass('d-block');

//add message to alert
$('#alert-image').html(error.responseJSON.image[0]);
} 

if(error.responseJSON.album_id[0]) {

//show alert
$('#alert-album_id').removeClass('d-none');
$('#alert-album_id').addClass('d-block');

//add message to alert
$('#alert-album_id').html(error.responseJSON.album_id[0]);
} 

if(error.responseJSON.user_id[0]) {

//show alert
$('#alert-user_id').removeClass('d-none');
$('#alert-user_id').addClass('d-block');

//add message to alert
$('#alert-user_id').html(error.responseJSON.user_id[0]);
} 

            }*/

        });

    });
</script>
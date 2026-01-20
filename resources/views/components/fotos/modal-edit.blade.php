<!-- Modal -->
<div class="modal fade" id="modal-edit" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">EDIT FOTO</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <input type="hidden" id="foto_id">

                <div class="form-group">
                    <label for="name" class="control-label">judul</label>
                    <input type="text" class="form-control" id="judul-edit">
                    <div class="alert alert-danger mt-2 d-none" role="alert" id="alert-judul-edit"></div>
                </div>
                

                <div class="form-group">
                    <label class="control-label">deskripsi</label>
                    <textarea class="form-control" id="deskripsi-edit" rows="4"></textarea>
                    <div class="alert alert-danger mt-2 d-none" role="alert" id="alert-deskripsi-edit"></div>
                </div>


                <div class="form-group">
                    <label for="name" class="control-label">tanggal_unggah</label>
                    <input type="date" class="form-control" id="tanggal_unggah-edit">
                    <div class="alert alert-danger mt-2 d-none" role="alert" id="alert-tanggal_unggah-edit"></div>
                </div>

                <div class="form-group">
                    <label for="name" class="control-label">image</label>
                    <input type="file" class="form-control" id="image-edit">
                    <div class="alert alert-danger mt-2 d-none" role="alert" id="alert-image-edit"></div>
                </div>

                <div class="form-group">
                    <label for="name" class="control-label">album_id</label>
                    <input type="number" class="form-control" id="album_id-edit">
                    <div class="alert alert-danger mt-2 d-none" role="alert" id="alert-album_id-edit"></div>
                </div>

                <div class="form-group">
                    <label for="name" class="control-label">user_id</label>
                    <input type="number" class="form-control" id="user_id-edit">
                    <div class="alert alert-danger mt-2 d-none" role="alert" id="alert-user_id-edit"></div>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">TUTUP</button>
                <button type="button" class="btn btn-primary" id="update">UPDATE</button>
            </div>
        </div>
    </div>
</div>

<script>
    //button create foto event
    $('body').on('click', '#btn-edit-foto', function () {

        let foto_id = $(this).data('id');

        //fetch detail foto with ajax
        $.ajax({
            url: `/fotos/${foto_id}`,
            type: "GET",
            cache: false,
            success:function(response){

                //fill data to form
                $('#foto_id').val(response.data.id);
                $('#judul-edit').val(response.data.judul);
                $('#deskripsi-edit').val(response.data.deskripsi);
                $('#tanggal_unggah-edit').val(response.data.tanggal_unggah);
                $('#album_id-edit').val(response.data.album_id);
                $('#user_id-edit').val(response.data.user_id);

                //open modal
                $('#modal-edit').modal('show');
            }
        });
    });

    //action update foto
    $('#update').click(function(e) {
        e.preventDefault();

        //define variable
        let formData = new FormData();
        let foto_id = $('#foto_id').val();
        let judul   = $('#judul-edit').val();
        let deskripsi = $('#deskripsi-edit').val();
        let tanggal_unggah   = $('#tanggal_unggah-edit').val();
        let image = $('#image-edit')[0].files[0];
        let album_id = $('#album_id-edit').val();
        let user_id = $('#user_id-edit').val();
        let token   = $("meta[name='csrf-token']").attr("content");

          // Append data dengan sintaks yang benar
        formData.append('judul', judul);
        formData.append('deskripsi', deskripsi);
        formData.append('tanggal_unggah', tanggal_unggah);
        formData.append('image', image); 
        formData.append('album_id', album_id);
        formData.append('user_id', user_id);
        formData.append('_token', token);
        formData.append('_method', 'PUT');

        //ajax
        $.ajax({

            url: `/fotos/${foto_id}`,
            type: "POST",
            cache: false,
            data: formData,
            contentType: false,
            processData: false,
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
                
 //append to foto data
 $(`#index_${response.data.id}`).replaceWith(foto);

 //close modal
 $('#modal-edit').modal('hide');
 

 },
 /*error:function(error){
 
 if(error.responseJSON.judul[0]) {

//show alert
 $('#alert-judul-edit').removeClass('d-none');
 $('#alert-judul-edit').addClass('d-block');

 //add message to alert
 $('#alert-judul-edit').html(error.responseJSON.judul[0]);
} 

if(error.responseJSON.deskripsi[0]) {

 //show alert
 $('#alert-deskripsi-edit').removeClass('d-none');
 $('#alert-deskripsi-edit').addClass('d-block');

 //add message to alert
 $('#alert-deskripsi-edit').html(error.responseJSON.deskripsi[0]);
 } 

 if(error.responseJSON.tanggal_unggah[0]) {

 //show alert
 $('#alert-tanggal_unggah-edit').removeClass('d-none');
 $('#alert-tanggal_unggah-edit').addClass('d-block');

//add message to alert
 $('#alert-tanggal_unggah-edit').html(error.responseJSON.tanggal_unggah[0]);
 } 

 if(error.responseJSON.image[0]) {

 //show alert
 $('#alert-image-edit').removeClass('d-none');
 $('#alert-image-edit').addClass('d-block');

 //add message to alert
 $('#alert-image-edit').html(error.responseJSON.image[0]);
} 

if(error.responseJSON.album_id[0]) {

//show alert
$('#alert-album_id-edit').removeClass('d-none');
$('#alert-album_id-edit').addClass('d-block');

//add message to alert
$('#alert-album_id-edit').html(error.responseJSON.album_id[0]);
} 

 if(error.responseJSON.user_id[0]) {

 //show alert
 $('#alert-user_id-edit').removeClass('d-none');
 $('#alert-user_id-edit').addClass('d-block');

 //add message to alert
 $('#alert-user_id-edit').html(error.responseJSON.user_id[0]);
 } 
 }*/

});

 });
</script>
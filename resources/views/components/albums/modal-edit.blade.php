<!-- Modal -->
<div class="modal fade" id="modal-edit" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">EDIT ALBUM</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <input type="hidden" id="album_id">

                <div class="form-group">
                    <label for="name" class="control-label">nama_album</label>
                    <input type="text" class="form-control" id="nama_album-edit">
                    <div class="alert alert-danger mt-2 d-none" role="alert" id="alert-nama_album-edit"></div>
                </div>
                

                <div class="form-group">
                    <label class="control-label">deskripsi</label>
                    <textarea class="form-control" id="deskripsi-edit" rows="4"></textarea>
                    <div class="alert alert-danger mt-2 d-none" role="alert" id="alert-deskripsi-edit"></div>
                </div>

                <div class="form-group">
                    <label for="name" class="control-label">tanggaldibuat</label>
                    <input type="date" class="form-control" id="tanggaldibuat-edit">
                    <div class="alert alert-danger mt-2 d-none" role="alert" id="alert-tanggaldibuat-edit"></div>
                </div>

                <div class="form-group">
                    <label for="name" class="control-label">user_id</label>
                    <input type="number" class="form-control" id="user_id-edit">
                    <div class="alert alert-danger mt-2 d-none" role="alert" id="alert-user_id-edit"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">TUTUP</button>
                <button type="button" class="btn btn-warning" id="update">UPDATE</button>
            </div>
        </div>
    </div>
</div>

<script>
    //button create album event
    $('body').on('click', '#btn-edit-album', function () {

        let album_id = $(this).data('id');

        //fetch detail album with ajax
        $.ajax({
            url: `/albums/${album_id}`,
            type: "GET",
            cache: false,
            success:function(response){

                //fill data to form
                $('#album_id').val(response.data.id);
                $('#nama_album-edit').val(response.data.nama_album);
                $('#deskripsi-edit').val(response.data.deskripsi);
                $('#tanggaldibuat-edit').val(response.data.tanggaldibuat);
                $('#user_id-edit').val(response.data.user_id);

                //open modal
                $('#modal-edit').modal('show');
            }
        });
    });

    //action update album 
    $('#update').click(function(e) {
        e.preventDefault();

        //define variable
        let album_id = $('#album_id').val();
        let nama_album   = $('#nama_album-edit').val();
        let deskripsi = $('#deskripsi-edit').val();
        let tanggaldibuat   = $('#tanggaldibuat-edit').val();
        let user_id = $('#user_id-edit').val();
        let token   = $("meta[name='csrf-token']").attr("content");
        
        //ajax
        $.ajax({

            url: `/albums/${album_id}`,
            type: "PUT",
            cache: false,
            data: {
                "nama_album": nama_album,
                "deskripsi": deskripsi,
                "tanggaldibuat": tanggaldibuat,
                "user_id": user_id,
                "_token": token
            },
            success:function(response){

                //show success message
                Swal.fire({
                    type: 'success',
                    icon: 'success',
                    title: `${response.message}`,
                    showConfirmButton: false,
                    timer: 1000
                });

                //data album
                let album = `
                    <tr id="index_${response.data.id}">
                        <td>${response.data.nama_album}</td>
                        <td>${response.data.deskripsi}</td>
                        <td>${response.data.tanggaldibuat}</td>
                        <td>${response.data.user_id}</td>
                        <td class="text-center">
                            <a href="javascript:void(0)" id="btn-edit-album" data-id="${response.data.id}" class="btn btn-success btn-sm">EDIT</a>
                            <a href="javascript:void(0)" id="btn-delete-album" data-id="${response.data.id}" class="btn btn-danger btn-sm">DELETE</a>
                        </td>
                    </tr>
                `;
                
                //append to album data
                $(`#index_${response.data.id}`).replaceWith(album);

                //close modal
                $('#modal-edit').modal('hide');
                

            },
            error:function(error){
                
                if(error.responseJSON.nama_album[0]) {

                    //show alert
                    $('#alert-nama_album-edit').removeClass('d-none');
                    $('#alert-nama_album-edit').addClass('d-block');

                    //add message to alert
                    $('#alert-nama_album-edit').html(error.responseJSON.nama_album[0]);
                } 

                if(error.responseJSON.deskripsi[0]) {

                    //show alert
                    $('#alert-deskripsi-edit').removeClass('d-none');
                    $('#alert-deskripsi-edit').addClass('d-block');

                    //add message to alert
                    $('#alert-deskripsi-edit').html(error.responseJSON.deskripsi[0]);
                } 
                if(error.responseJSON.tanggaldibuat[0]) {

                    //show alert
                    $('#alert-tanggaldibuat-edit').removeClass('d-none');
                    $('#alert-tanggaldibuat-edit').addClass('d-block');

                    //add message to alert
                    $('#alert-tanggaldibuat-edit').html(error.responseJSON.tanggaldibuat[0]);
                } 

                if(error.responseJSON.user_id[0]) {

                    //show alert
                    $('#alert-user_id-edit').removeClass('d-none');
                    $('#alert-user_id-edit').addClass('d-block');

                    //add message to alert
                    $('#alert-user_id-edit').html(error.responseJSON.user_id[0]);
                } 
            }

        });

    });

</script>
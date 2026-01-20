<!-- Modal -->
<div class="modal fade" id="modal-create" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">TAMBAH ALBUM</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <div class="form-group">
                    <label for="name" class="control-label">nama_album</label>
                    <input type="text" class="form-control" id="nama_album">
                    <div class="alert alert-danger mt-2 d-none" role="alert" id="alert-nama_album"></div>
                </div>
                
                <div class="form-group">
                    <label class="control-label">deskripsi</label>
                    <textarea class="form-control" id="deskripsi" rows="4"></textarea>
                    <div class="alert alert-danger mt-2 d-none" role="alert" id="alert-deskripsi"></div>
                </div>

                <div class="form-group">
                    <label for="name" class="control-label">tanggaldibuat</label>
                    <input type="date" class="form-control" id="tanggaldibuat">
                    <div class="alert alert-danger mt-2 d-none" role="alert" id="alert-tanggaldibuat"></div>
                </div>

                <div class="form-group">
                    <label for="name" class="control-label">user_id</label>
                    <input type="number" class="form-control" id="user_id">
                    <div class="alert alert-danger mt-2 d-none" role="alert" id="alert-user_id"></div>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">TUTUP</button>
                <button type="button" class="btn btn-info" id="store">SIMPAN</button>
            </div>
        </div>
    </div>
</div>

<script>
    //button create album event
    $('body').on('click', '#btn-create-album', function () {

        //open modal
        $('#modal-create').modal('show');
    });

    //action create album
    $('#store').click(function(e) {
        e.preventDefault();

        //define variable
        let nama_album   = $('#nama_album').val();
        let deskripsi = $('#deskripsi').val();
        let tanggaldibuat = $('#tanggaldibuat').val();        
        let user_id = $('#user_id').val();
        let token   = $("meta[name='csrf-token']").attr("content");
        
        //ajax
        $.ajax({

            url: `/albums`,
            type: "POST",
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
                
                //append to table
                $('#table-albums').prepend(album);
                
                //clear form
                $('#nama_album').val('');
                $('#deskripsi').val('');
                $('#tanggaldibuat').val('');
                $('#user_id').val('');

                //close modal
                $('#modal-create').modal('hide');
                

            },
            error:function(error){
                
                if(error.responseJSON.nama_album[0]) {

                    //show alert
                    $('#alert-nama_album').removeClass('d-none');
                    $('#alert-nama_album').addClass('d-block');

                    //add message to alert
                    $('#alert-nama_album').html(error.responseJSON.nama_album[0]);
                } 

                if(error.responseJSON.deskripsi[0]) {

                    //show alert
                    $('#alert-deskripsi').removeClass('d-none');
                    $('#alert-deskripsi').addClass('d-block');

                    //add message to alert
                    $('#alert-deskripsi').html(error.responseJSON.deskripsi[0]);
                } 
                if(error.responseJSON.tanggaldibuat[0]) {

                    //show alert
                $('#alert-tanggaldibuat').removeClass('d-none');
                $('#alert-tanggaldibuat').addClass('d-block');
                                
                //add message to alert
                $('#alert-tanggaldibuat').html(error.responseJSON.tanggaldibuat[0]);
                } 

                if(error.responseJSON.user_id[0]) {

                //show alert
                $('#alert-user_id').removeClass('d-none');
                $('#alert-user_id').addClass('d-block');

                //add message to alert
                $('#alert-user_id').html(error.responseJSON.user_id[0]);
                } 

            }

        });

    });
</script>
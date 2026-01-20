<script>
    //button create album event
    $('body').on('click', '#btn-delete-album', function () {

        let album_id = $(this).data('id');
        let token   = $("meta[name='csrf-token']").attr("content");

        Swal.fire({
            title: 'serius mau dihapus?',
            text: "yakin menghapus!",
            icon: 'info',
            showCancelButton: true,
            cancelButtonText: 'BATAL',
            confirmButtonText: 'HAPUS!',
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6'
        }).then((result) => {
            if (result.isConfirmed) {

                console.log('test');

                //fetch to delete data
                $.ajax({

                    url: `/albums/${album_id}`,
                    type: "DELETE",
                    cache: false,
                    data: {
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

                        //remove album on table
                        $(`#index_${album_id}`).remove();
                    }
                });

                
            }
        })
        
    });
</script>
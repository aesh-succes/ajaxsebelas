<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Laravel Ajax aesh - SantriKoding.com</title>
    <style>
        body {
            background-color: grey !important;
        }

    </style>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

    <div class="container" style="margin-top: 50px">
        <div class="row">
            <div class="col-md-12">
                <h4 class="text-center">LARAVEL CRUD AJAX-AESH <a href="https://santrikoding.com">WWW.SANTRIKODING.COM</a></h4>
                <div class="card border-0 shadow-sm rounded-md mt-4">
                    <div class="card-body">

                        <a href="javascript:void(0)" class="btn btn-primary mb-2" id="btn-create-album">TAMBAH</a>
                        

                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Nama Album</th>
                                    <th>Deskripsi</th>
                                    <th>Tanggal Dibuat</th>
                                    <th>User ID</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="table-albums">
                                @foreach($albums as $album)
                                <tr id="index_{{ $album->id }}">
                                    <td>{{ $album->nama_album }}</td>
                                    <td>{{ $album->deskripsi }}</td>
                                    <td>{{ $album->tanggaldibuat }}</td>
                                    <td>{{ $album->user_id }}</td>
                                    <td class="text-center">
                                        <a href="javascript:void(0)" id="btn-edit-album" data-id="{{ $album->id }}" class="btn btn-success btn-sm">EDIT</a>
                                        <a href="javascript:void(0)" id="btn-delete-album" data-id="{{ $album->id }}" class="btn btn-danger btn-sm">DELETE</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('components.albums.modal-create')
    @include('components.albums.modal-edit')
    @include('components.albums.delete-album')
</body>
</html>
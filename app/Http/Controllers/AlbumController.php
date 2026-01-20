<?php

namespace App\Http\Controllers;


use App\Models\album;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class albumController extends Controller
{
    public function index()
    {
        //get all albums from Models
        $albums = album::latest()->get();

        //return view with data
        return view('albums', compact('albums'));
    }


    public function store(Request $request)
    {
        //define validation rules
        $validator = Validator::make($request->all(), [
            'nama_album'     => 'required',
            'deskripsi'   => 'required',
            'tanggaldibuat'     => 'required',
            'user_id'     => 'required'
        ]);

        //check if validation fails
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        //create post
        $album = album::create([
            'nama_album'     => $request->nama_album, 
            'deskripsi'   => $request->deskripsi,
            'tanggaldibuat'     => $request->tanggaldibuat,
            'user_id'     => $request->user_id
        ]);

        //return response
        return response()->json([
            'success' => true,
            'message' => 'Yeiy Data Berhasil Disimpan!',
            'data'    => $album  
        ]);
    }

    /**
     * show
     *
     * @param  mixed $album
     * @return void
     */
    public function show(album $album)
    {
        //return response
        return response()->json([
            'success' => true,
            'message' => 'Ini Detail Data album',
            'data'    => $album  
        ]); 
    }
    
    /**
     * update
     *
     * @param  mixed $request
     * @param  mixed $album
     * @return void
     */
    public function update(Request $request, album $album)
    {
        //define validation rules
        $validator = Validator::make($request->all(), [
            'nama_album'     => 'required',
            'deskripsi'   => 'required',
            'tanggaldibuat'     => 'required',
            'user_id'     => 'required'
        ]);

        //check if validation fails
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        //create album
        $album->update([
            'nama_album'     => $request->nama_album,
            'deskripsi'   => $request->deskripsi,
            'tanggaldibuat'     => $request->tanggaldibuat,
            'user_id'     => $request->user_id
        ]);

        //return response
        return response()->json([
            'success' => true,
            'message' => 'Hore Data Berhasil Diudapte!',
            'data'    => $album  
        ]);
    }
    public function destroy($id)
    {
        //delete album by ID
        album::where('id', $id)->delete();

        //return response
        return response()->json([
            'success' => true,
            'message' => 'Selamat Data album Berhasil Dihapus!.',
        ]); 
    }
}
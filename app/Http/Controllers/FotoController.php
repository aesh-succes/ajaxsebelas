<?php

namespace App\Http\Controllers;

use App\Models\Foto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class fotoController extends Controller
{
    public function index()
    {
        //get all fotos from Models
        $fotos = foto::latest()->get();

        //return view with data
        return view('fotos', compact('fotos'));
    }
    public function store(Request $request)
    {
        //define validation rules
        $validator = Validator::make($request->all(), [
            'judul'     => 'required',
            'deskripsi'   => 'required',
            'tanggal_unggah'     => 'required',
            'image'   => 'required|image|mimes:jpeg,jpg,png,gif,svg|max:2048',
            'album_id'     => 'required',
            'user_id'     => 'required',
        ]);

        //check if validation fails
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }else{
            // upload image
            $image = $request->file('image');
            $image->storeAs('public/fotos', $image->hashName());

        //create post
        $foto = Foto::create([
            'judul'     => $request->judul, 
            'deskripsi'   => $request->deskripsi,
            'tanggal_unggah'     => $request->tanggal_unggah,
            'image'   => $image->hashName(),
            'album_id'     => $request->album_id,
            'user_id'     => $request->user_id,
        ]);
    }
        //return response
        return response()->json([
            'success' => true,
            'message' => 'Data Berhasil Disimpan!',
            'data'    => $foto 
        ]);
    }

     /**
     * show
     *
     * @param  mixed $post
     * @return void
     */
    public function show(foto $foto)
    {
        //return response
        return response()->json([
            'success' => true,
            'message' => 'Detail Data album',
            'data'    => $foto  
        ]); 
    }
    
    /**
     * update
     *
     * @param  mixed $request
     * @param  mixed $foto
     * @return void
     */
    public function update(Request $request, foto $foto)
    {
        //define validation rules
        $validator = Validator::make($request->all(), [
            'judul'     => 'required',
            'deskripsi'   => 'required',
            'tanggal_unggah'     => 'required',
            'image'   => 'required|image|mimes:jpeg,jpg,png,gif,svg|max:2048',
            'album_id'     => 'required',
            'user_id'     => 'required'
        ]);

        //check if validation fails
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        } else {
            // upload image
            $image = $request->file('image');
            $image->storeAs('public/fotos', $image->hashName());
        
        //create album
        $foto->update([
            'judul'     => $request->judul, 
            'deskripsi'   => $request->deskripsi,
            'tanggal_unggah'     => $request->tanggal_unggah,
            'image'   => $image->hashName(),
            'album_id'     => $request->album_id,
            'user_id'     => $request->user_id
        ]);
    }
        //return response
        return response()->json([
            'success' => true,
            'message' => 'Data Berhasil Diudapte!',
            'data'    => $foto  
        ]);
    }
    public function destroy($id)
    {
        //delete foto by ID
        foto::where('id', $id)->delete();

        //return response
        return response()->json([
            'success' => true,
            'message' => 'Data foto Berhasil Dihapus!.',
        ]); 
}
}
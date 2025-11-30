<?php

namespace App\Http\Controllers;

use App\Models\Image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ImageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        
        if ($user->role === 'admin') {
            $images = Image::with('user')->latest()->get();
        } else {
            $images = $user->images()->latest()->get();
        }
        
        return view('images.index', compact('images'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('images.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = Auth::user();
        $imageFile = $request->file('image');
        
        // Generar nombre único para el archivo
        $filename = uniqid() . '.' . $imageFile->getClientOriginalExtension();
        $filePath = 'images/' . $user->id . '/' . $filename;
        
        // Guardar imagen en storage
        Storage::disk('public')->put($filePath, file_get_contents($imageFile));
        
        // Crear registro en la base de datos
        Image::create([
            'user_id' => $user->id,
            'filename' => $filename,
            'original_name' => $imageFile->getClientOriginalName(),
            'file_path' => $filePath,
            'file_size' => $imageFile->getSize(),
            'mime_type' => $imageFile->getMimeType(),
        ]);

        return redirect()->route('images.index')->with('success', 'Imagen subida correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Image $image)
    {
        // Verificar que el usuario puede ver esta imagen
        if (Auth::user()->role !== 'admin' && $image->user_id !== Auth::id()) {
            abort(403);
        }
        
        return view('images.show', compact('image'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Image $image)
    {
        // Verificar que el usuario puede eliminar esta imagen
        if (Auth::user()->role !== 'admin' && $image->user_id !== Auth::id()) {
            abort(403);
        }
        
        // Eliminar archivo físico
        Storage::disk('public')->delete($image->file_path);
        
        // Eliminar registro de la base de datos
        $image->delete();

        return redirect()->route('images.index')->with('success', 'Imagen eliminada correctamente.');
    }
}
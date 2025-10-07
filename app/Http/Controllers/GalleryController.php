<?php

namespace App\Http\Controllers;

use App\Models\Album;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index()
    {
        $albums = Album::with('photos')->latest()->get();
        return view('galleries.index', compact('albums'));
    }

    public function show(Album $album)
    {
        $album->load('photos');
        return view('galleries.show', compact('album'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;
use Inertia\Inertia;

class GalleryController extends Controller
{
    public function index()
    {
        $images = Gallery::orderBy('order')->latest()->get();
        return Inertia::render('Gallery', [
            'images' => $images
        ]);
    }
}

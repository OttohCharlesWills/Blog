<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;

class EditorImageController extends Controller
{
    public function store(Request $request)
    {
        $request->validate(['file' => 'required|image|mimes:jpg,jpeg,png,webp,gif|max:2048']);

        $url = Cloudinary::upload(
            $request->file('file')->getRealPath(),
            ['folder' => 'blog_content']
        )->getSecurePath();

        return response()->json(['location' => $url]);
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostFormatController extends Controller
{
    public function Viedo()
    {
        return view('posts.post-video') ;
    }
     public function Audio()
    {
         return view('posts.post-audio') ;
    }

     public function Quote()
    {
             return view('posts.post-gallery') ;
    }


     public function Gallery()
    {
             return view('posts.post-image') ;
    }
     public function Image()
    {
         return view('posts.post-link') ;
    }





}

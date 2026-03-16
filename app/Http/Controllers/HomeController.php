<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
      //  $data = [
         //   'nama' => 'Hilda',
          //  'pekerjaan' => 'Programmer',
       // ];          return view('home')->with($data); 
       $nama = "Hilda Gemas";
       $pekerjaan = "Programmer";
       $alamat = "piayu";
       return view('home', compact('nama', 'pekerjaan','alamat'));
    }
    public function contact()
    {
        return view('contact');
    }
}

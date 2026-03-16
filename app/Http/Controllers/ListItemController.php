<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ListItemController extends Controller
{
    public function index()
    {
        $items = [
            [
                'nama' => 'Canon EOS 80D',
                'kategori' => 'Kamera',
                'harga' => 250000,
                'stok' => 2
            ],
            [
                'nama' => 'Sony A6000',
                'kategori' => 'Kamera',
                'harga' => 200000,
                'stok' => 1
            ],
            [
                'nama' => 'Tenda 4 Orang',
                'kategori' => 'Alat Camping',
                'harga' => 100000,
                'stok' => 6
            ],
            [
                'nama' => 'Sleeping Bag',
                'kategori' => 'Alat Camping',
                'harga' => 50000,
                'stok' => 20
            ]
        ];

        return view('listitem', compact('items'));
    }
}

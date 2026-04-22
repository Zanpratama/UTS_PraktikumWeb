<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        return view('product.index');
    }
    public function show(string $id)
    {
        return view('product.show');
    }
    public function create()
    {
        return view('product.create');
    }
    public function edit(string $id)
    {
        return view('product.edit');
    }
}

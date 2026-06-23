<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OutroDocumentoController extends Controller
{
    public function index()
    {
        return view('outros-documentos.index');
    }
    public function create()
    {
        return view('outros-documentos.create');
    }
    public function show($id)
    {
        return view('outros-documentos.show');
    }
    public function edit($id)
    {
        return view('outros-documentos.edit');
    }
    public function store(Request $request)
    {
        return redirect()->route('outros-documentos.index');
    }
    public function update(Request $request, $id)
    {
        return redirect()->route('outros-documentos.index');
    }
    public function destroy($id)
    {
        return redirect()->route('outros-documentos.index');
    }
}

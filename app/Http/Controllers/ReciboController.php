<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReciboController extends Controller
{
    public function index()
    {
        return view('recibos.index');
    }
    public function create()
    {
        return view('recibos.create');
    }
    public function show($id)
    {
        return view('recibos.show');
    }
    public function edit($id)
    {
        return view('recibos.edit');
    }
    public function store(Request $request)
    {
        return redirect()->route('recibos.index');
    }
    public function update(Request $request, $id)
    {
        return redirect()->route('recibos.index');
    }
    public function destroy($id)
    {
        return redirect()->route('recibos.index');
    }
}

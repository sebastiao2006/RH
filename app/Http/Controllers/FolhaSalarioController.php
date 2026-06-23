<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FolhaSalarioController extends Controller
{
public function index()   
{ 
    return view('folhas-salario.index'); 
    }

public function create()  
{ 
    return view('folhas-salario.create'); 
    }

public function show($id) 
{ 
    return view('folhas-salario.show'); 
    }

public function edit($id) 
{ 
    return view('folhas-salario.edit'); 
    }

public function store(Request $request)          
{ 
    return redirect()->route('folhas-salario.index'); 
    }

public function update(Request $request, $id)    
{ 
    return redirect()->route('folhas-salario.index'); 
    }

public function destroy($id)                     
{ 
    return redirect()->route('folhas-salario.index'); 
    }
}
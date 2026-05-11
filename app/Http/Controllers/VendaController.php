<?php

namespace App\Http\Controllers;

use App\Models\venda;
use App\Http\Requests\StorevendaRequest;
use App\Http\Requests\UpdatevendaRequest;
use Illuminate\Http\Request;

class VendaController extends Controller
{
    public function index(Request $request)
    {
        $query = venda::query();
        if($request->has('pesquisav') && $request->pesquisav != ''){
            $query-> where('id', 'like', '%' . $request->pesquisav . '%');
        }
        $vendas = $query->get();
        return view('vendas.vendas', compact('vendas'));
    }

    public function create()
    {
        $clientes = \App\Models\cliente::where('ativo', true)->get();
        $veiculos = \App\Models\veiculos::where('ativo', true)->get();
        $funcionarios = \App\Models\funcionarios::where('ativo', true)->get();
        return view ('os.create', compact('clientes', 'veiculos', 'funcionarios'));
    }

    public function store(StorevendaRequest $request)
    {
        //
    }

    public function show(venda $venda)
    {
        //
    }

    public function edit(venda $venda)
    {
        //
    }

    public function update(UpdatevendaRequest $request, venda $venda)
    {
        //
    }

    public function destroy(venda $venda)
    {
        //
    }
}

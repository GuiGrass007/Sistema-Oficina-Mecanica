<?php

namespace App\Http\Controllers;

use App\Models\fornecedores;
use App\Http\Requests\StorefornecedoresRequest;
use App\Http\Requests\UpdatefornecedoresRequest;
use Illuminate\Http\Request;

class FornecedorController extends Controller
{
    public function index(Request $request)
    {
        $query = fornecedores::query();
        if($request->has('pesquisav') && $request->pesquisav != ''){
            $query-> where('nome', 'like', '%' . $request->pesquisav . '%');
        }
        $fornecedores = $query->get();
        return view('fornecedores.fornecedores', compact('fornecedores'));
    }

    public function create(fornecedores $fornecedor)
    {
        return view('fornecedores.create', compact('fornecedor'));
    }

    public function store(StorefornecedoresRequest $request)
    {
        $fornecedor = new fornecedores();
        $fornecedor->nome = $request->nome;
        $fornecedor->telefone = $request->telefone;
        $fornecedor->cnpj = $request->cnpj;
        $fornecedor->ativo = true;
        $fornecedor->save();

        return redirect()->route('fornecedores.index');
    }

    public function show(fornecedores $fornecedor)
    {
        return view('fornecedores.show', compact('fornecedor'));
    }

    public function edit(fornecedores $fornecedor)
    {
        return view('fornecedores.edit', compact('fornecedor'));
    }


    public function update(UpdatefornecedoresRequest $request, fornecedores $fornecedor)
    {
        $fornecedor->nome = $request->nome;
        $fornecedor->telefone = $request->telefone;
        $fornecedor->cnpj = $request->cnpj;
        $fornecedor->save();

        return redirect()->route('fornecedores.index');
    }

    public function destroy(fornecedores $fornecedor)
    {
        //
    }

    public function gerarRelatorioPdfFornecedores(){
        $fornecedores = Fornecedores::all(); 
        $pdf = \PDF::loadView('fornecedores.pdf', compact('fornecedores'));
        
        return $pdf->download('relatorio_fornecedores_mecanica.pdf');
    }
}

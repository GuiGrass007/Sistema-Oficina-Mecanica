<?php

namespace App\Http\Controllers;

use App\Models\pecas_prod;
use App\Http\Requests\Storepecas_prodRequest;
use App\Http\Requests\Updatepecas_prodRequest;
use Illuminate\Http\Request;

class PecasProdController extends Controller
{
    public function index(Request $request)
   {
        $query = pecas_prod::query();
        if($request->has('pesquisav') && $request->pesquisav != ''){
            $query-> where('nome', 'like', '%' . $request->pesquisav . '%');
        }
        $pecas = $query->orderBy('quantidade', 'desc')->orderBy('id', 'asc')->get();
        return view('pecas.pecas', compact('pecas'));
    }

    public function create()
    {
        $fornecedores = \App\Models\Fornecedores::all();
        return view('pecas.create', compact('fornecedores'));
    }

    public function store(Storepecas_prodRequest $request)
    {
        $peca = new pecas_prod();
        $peca->fornecedor_id = $request->fornecedor_id;
        $peca->nome = $request->nome;
        $peca->codigo = $request->codigo;
        $peca->preco_custo = $request->preco_custo;
        $peca->preco_venda = $request->preco_venda;
        $peca->quantidade = $request->quantidade;
        $peca->save();

        return redirect()->route('pecas_prod.index');
    }

    public function show(pecas_prod $pecas_prod) 
    {
        return view('pecas.show', ['peca' => $pecas_prod]); 
    }

    public function edit(pecas_prod $pecas_prod)
    {
        return view('pecas.edit', ['peca' => $pecas_prod]);
    }

    public function update(Updatepecas_prodRequest $request, pecas_prod $pecas_prod)
    {
        $pecas_prod->nome = $request->nome;
        $pecas_prod->codigo = $request->codigo;
        $pecas_prod->preco_custo = $request->preco_custo;
        $pecas_prod->preco_venda = $request->preco_venda;
        $pecas_prod->quantidade = $request->quantidade;
        $pecas_prod->save();

        return redirect()->route('pecas_prod.index');
    }

    public function destroy(pecas_prod $pecas_prod)
    {
        //
    }

    public function gerarRelatorioPdfPecas()
    {
        $pecas = Pecas_prod::all(); 
        $pdf = \PDF::loadView('pecas.pdf', compact('pecas'));
        
        return $pdf->download('relatorio_pecas_mecanica.pdf');
    }
}

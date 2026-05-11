<?php

namespace App\Http\Controllers;

use App\Models\cliente;
use App\Http\Requests\StoreclienteRequest;
use App\Http\Requests\UpdateclienteRequest;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = cliente::query();
        if($request->has('pesquisav') && $request->pesquisav != ''){
            $query-> where('nome', 'like', '%' . $request->pesquisav . '%');
        }
        $clientes = $query->get();
        return view('clientes.clientes', compact('clientes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view ('clientes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreclienteRequest $request)
    {
        $cliente = new cliente();
        $cliente->nome = $request->nome;
        $cliente->sobrenome = $request->sobrenome;
        $cliente->telefone = $request->telefone;
        $cliente->cpf_cnpj = $request->cpf_cnpj;
        $cliente->ativo = true;
        $cliente->save();

        return redirect()->route('clientes.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(cliente $cliente)
    {
        return view('clientes.show', compact('cliente'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(cliente $cliente)
    {
        return view('clientes.edit', compact('cliente'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateclienteRequest $request, cliente $cliente)
    {
        $cliente->nome = $request->nome;
        $cliente->sobrenome = $request->sobrenome;
        $cliente->telefone = $request->telefone;
        $cliente->cpf_cnpj = $request->cpf_cnpj;
        $cliente->save();

        return redirect()->route('clientes.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(cliente $cliente)
    {
        $cliente->ativo = false;
        $cliente->save();
        return redirect()->route('clientes.index');
    }

    public function gerarRelatorioPdfClientes()
    {
        $clientes = Cliente::all(); 
        $pdf = \PDF::loadView('clientes.pdf', compact('clientes'));
        
        return $pdf->download('relatorio_clientes_mecanica.pdf');
    }

    public function hist($id)
{
    // Aqui você busca do zero, trazendo as relações junto
    $cliente = \App\Models\cliente::with('os.veiculo')->findOrFail($id);
    
    return view('clientes.historico', compact('cliente'));
}
}

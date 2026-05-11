<?php

namespace App\Http\Controllers;

use App\Models\veiculos;
use App\Http\Requests\StoreveiculosRequest;
use App\Http\Requests\UpdateveiculosRequest;
use Illuminate\Http\Request;
use App\Models\veiculos as VeiculoModel;

class VeiculosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
   {
        $query = veiculos::query();
        if($request->has('pesquisav') && $request->pesquisav != ''){
            $query-> where('placa', 'like', '%' . $request->pesquisav . '%');
        }
        $veiculos = $query->orderBy('ativo', 'desc')->orderBy('id', 'asc')->get();
        return view('veiculos.veiculos', compact('veiculos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $clientes = \App\Models\cliente::where('ativo', true)->get();
        return view ('veiculos.create', compact('clientes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreveiculosRequest $request)
    {
        $veiculo = new VeiculoModel();
        $veiculo->cliente_id = $request->cliente_id;
        $veiculo->placa = $request->placa;
        $veiculo->modelo = $request->modelo;
        $veiculo->marca = $request->marca;
        $veiculo->ano = $request->ano;
        $veiculo->chassi = $request->chassi;
        $veiculo->cor = $request->cor;
        $veiculo->ativo = true;
        $veiculo->save();

        return redirect()->route('veiculos.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(veiculos $veiculo)
    {
        return view('veiculos.show', compact('veiculo'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(veiculos $veiculo)
    {
        return view('veiculos.edit', compact('veiculo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateveiculosRequest $request, veiculos $veiculo)
    {
        $veiculo->placa = $request->placa;
        $veiculo->modelo = $request->modelo;
        $veiculo->marca = $request->marca;
        $veiculo->ano = $request->ano;
        $veiculo->chassi = $request->chassi;
        $veiculo->cor = $request->cor;
        $veiculo->ativo = true;
        $veiculo->save();

        return redirect()->route('veiculos.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(veiculos $veiculo)
    {
        $veiculo->ativo = false;
        $veiculo->save();
        return redirect()->route('veiculos.index');
    }

    public function gerarRelatorioPdfVeiculos()
    {
        $veiculos = Veiculos::all(); 
        $pdf = \PDF::loadView('veiculos.pdf', compact('veiculos'));
        
        return $pdf->download('relatorio_veiculos_mecanica.pdf');
    }

    public function hist($id){
    $veiculo = \App\Models\veiculos::with('os.veiculo')->findOrFail($id);
    $pdf = \PDF::loadView('veiculos.pdfhist', compact('veiculo'));
        
    return $pdf->download('relatorio_veiculos_mecanica.pdf');
    }
}

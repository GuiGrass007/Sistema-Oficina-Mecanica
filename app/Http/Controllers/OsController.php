<?php

namespace App\Http\Controllers;

use App\Models\os;
use App\Http\Requests\StoreosRequest;
use App\Http\Requests\UpdateosRequest;
use Illuminate\Http\Request;

class OsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = os::query();
        if($request->has('pesquisav') && $request->pesquisav != ''){
            $query-> where('id', 'like', '%' . $request->pesquisav . '%');
        }
        $os = $query->get();
        return view('os.os', compact('os'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $clientes = \App\Models\cliente::where('ativo', true)->get();
        $veiculos = \App\Models\veiculos::where('ativo', true)->get();
        $funcionarios = \App\Models\funcionarios::where('ativo', true)->get();
        return view ('os.create', compact('clientes', 'veiculos', 'funcionarios'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreosRequest $request)
    {
        $ordem = new os();
        $ordem->veiculo_id = $request->veiculo_id;
        $ordem->funcionario_id = $request->funcionario_id;
        $ordem->data_hora_entrada = $request->data_hora_entrada;
        $ordem->data_hora_saida = null;
        $ordem->status = $request->status;
        $ordem->descricao = $request->descricao;
        $ordem->realizado = null;
        $ordem->vlr_mao_obra = $request->vlr_mao_obra;
        $ordem->vlr_total_pecas = 0;
        $ordem->valor_total = 0;
        $ordem->save();

        return redirect()->route('os.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(os $ordem)
    {
        $ordem->load('pecas.produto');
        return view('os.show', compact('ordem'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(os $ordem)
    {
        $ordem->load('pecas.produto'); //Lembra de carregar as peças, bocaberta
        $veiculos = \App\Models\veiculos::where('ativo', true)->get();
        $funcionarios = \App\Models\funcionarios::where('ativo', true)->get();
        $pecas = \App\Models\pecas_prod::where('quantidade', '>', 0)->get();
        
        return view('os.edit', compact('ordem', 'veiculos', 'funcionarios', 'pecas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateosRequest $request, os $ordem)
    {
        $ordem->veiculo_id = $request->veiculo_id;
        $ordem->funcionario_id = $request->funcionario_id;
        $ordem->data_hora_entrada = $request->data_hora_entrada;
        $ordem->data_hora_saida = $request->data_hora_saida;
        $ordem->status = $request->status;
        $ordem->descricao = $request->descricao;
        $ordem->realizado = $request->realizado;
        $ordem->vlr_mao_obra = $request->vlr_mao_obra;
        $ordem->valor_total = $ordem->vlr_total_pecas + $ordem->vlr_mao_obra;
        $ordem->save();

        return redirect()->route('os.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(os $ordem)
    {
        //
    }

    public function adicionarPeca(Request $request, $ordem){
        $os = \App\Models\os::findOrFail($ordem);
        $peca = \App\Models\pecas_prod::findOrFail($request->pecas_prod_id);
        $qtdSolicitada = $request->quantidade;

        if ($qtdSolicitada > $peca->quantidade) {
            return back()->with('error', 'Estoque insuficiente! Temos apenas ' . $peca->quantidade . ' unidades de ' . $peca->nome);
        }

        $peca->quantidade -= $qtdSolicitada;
        $peca->save();

        \App\Models\mov_estoque::create([
            'produto_id' => $peca->id,
            'os_id' => $os->id,
            'tipo' => 'Saida',
            'quantidade' => $qtdSolicitada,
            'data' => now()
        ]);

        \App\Models\peca_servico::create([
            'os_id' => $os->id,
            'produto_id' => $peca->id,
            'quantidade' => $qtdSolicitada,
            'valor_unitario' => $peca->preco_venda
        ]);

        $valorTotalDessaPeca = $qtdSolicitada * $peca->preco_venda;
        $os->vlr_total_pecas = ($os->vlr_total_pecas ?? 0) + $valorTotalDessaPeca; 
        $os->valor_total = $os->vlr_total_pecas + ($os->vlr_mao_obra ?? 0); 
        $os->save();

        return back()->with('success', 'Peça adicionada e estoque atualizado com sucesso!');
    }

    public function gerarRelatorioPdfOs()
    {
        $os = Os::all(); 
        $pdf = \PDF::loadView('os.pdf', compact('os'));
        
        return $pdf->download('relatorio_ordens_de_servico_mecanica.pdf');
    }

    public function gerarNotaOs($id)
{
    $ordem = Os::findOrFail($id); 
    $pdf = \PDF::loadView('os.pdfos', compact('ordem'));
    return $pdf->download("nota_os_{$ordem->id}.pdf");
}
}

<?php

namespace App\Http\Controllers;

use App\Models\funcionarios;
use App\Http\Requests\StorefuncionariosRequest;
use App\Http\Requests\UpdatefuncionariosRequest;
use Illuminate\Http\Request;

class FuncionariosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = funcionarios::query();
        if($request->has('pesquisav') && $request->pesquisav != ''){
            $query-> where('nome', 'like', '%' . $request->pesquisav . '%');
        }
        $funcionarios = $query->get();
        return view('funcionarios.funcionarios', compact('funcionarios'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(funcionarios $funcionario)
    {
        return view('funcionarios.create', compact('funcionario'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorefuncionariosRequest $request)
    {
        $funcionario = new funcionarios();
        $funcionario->nome = $request->nome;
        $funcionario->sobrenome = $request->sobrenome;
        $funcionario->telefone = $request->telefone;
        $funcionario->cpf = $request->cpf;
        $funcionario->cargo = $request->cargo;
        $funcionario->salario = $request->salario;
        $funcionario->cep = $request->cep;
        $funcionario->estado = $request->estado;
        $funcionario->cidade = $request->cidade;
        $funcionario->bairro = $request->bairro;
        $funcionario->rua = $request->rua;
        $funcionario->numero = $request->numero;
        $funcionario->ativo = true;
        $funcionario->save();

        return redirect()->route('funcionarios.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(funcionarios $funcionario)
    {
        return view('funcionarios.show', compact('funcionario'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(funcionarios $funcionario)
    {
        return view('funcionarios.edit', compact('funcionario'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatefuncionariosRequest $request, funcionarios $funcionario)
    {
        $funcionario->nome = $request->nome;
        $funcionario->sobrenome = $request->sobrenome;
        $funcionario->telefone = $request->telefone;
        $funcionario->cpf = $request->cpf;
        $funcionario->cargo = $request->cargo;
        $funcionario->salario = $request->salario;
        $funcionario->cep = $request->cep;
        $funcionario->estado = $request->estado;
        $funcionario->cidade = $request->cidade;
        $funcionario->bairro = $request->bairro;
        $funcionario->rua = $request->rua;
        $funcionario->numero = $request->numero;
        $funcionario->ativo = true;
        $funcionario->save();

        return redirect()->route('funcionarios.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(funcionarios $funcionario)
    {
        $funcionario->ativo = false;
        $funcionario->save();
        return redirect()->route('funcionarios.index');
    }

    public function gerarRelatorioPdfFuncionarios()
    {
        $funcionarios = Funcionarios::all(); 
        $pdf = \PDF::loadView('funcionarios.pdf', compact('funcionarios'));
        
        return $pdf->download('relatorio_funcionarios_mecanica.pdf');
    }

    public function hist($id){
    $funcionario = \App\Models\funcionarios::with('os.funcionario')->findOrFail($id);
    
    return view('funcionarios.historico', compact('funcionario'));
    }

    public function gerarHistPdfFuncionario($id)
    {
    $funcionario = \App\Models\Funcionarios::with('os.veiculo')->findOrFail($id); 
    $pdf = \PDF::loadView('funcionarios.pdfhist', compact('funcionario'));
    
    return $pdf->download("historico_{$funcionario->nome}.pdf");
    }
    
}

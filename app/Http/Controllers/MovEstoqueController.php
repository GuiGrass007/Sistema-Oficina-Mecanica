<?php

namespace App\Http\Controllers;

use App\Models\mov_estoque;
use App\Http\Requests\Storemov_estoqueRequest;
use App\Http\Requests\Updatemov_estoqueRequest;
use Illuminate\Http\Request;

class MovEstoqueController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $estoque = \App\Models\Mov_estoque::all();
        return view('estoque.estoque', compact('estoque'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Storemov_estoqueRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(mov_estoque $mov_estoque)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(mov_estoque $mov_estoque)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Updatemov_estoqueRequest $request, mov_estoque $mov_estoque)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(mov_estoque $mov_estoque)
    {
        //
    }
}

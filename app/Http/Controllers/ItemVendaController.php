<?php

namespace App\Http\Controllers;

use App\Models\item_venda;
use App\Http\Requests\Storeitem_vendaRequest;
use App\Http\Requests\Updateitem_vendaRequest;

class ItemVendaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $item_venda = \App\Models\Item_venda::all();
        return view('item_venda.item_venda', compact('item_venda'));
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
    public function store(Storeitem_vendaRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(item_venda $item_venda)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(item_venda $item_venda)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Updateitem_vendaRequest $request, item_venda $item_venda)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(item_venda $item_venda)
    {
        //
    }
}

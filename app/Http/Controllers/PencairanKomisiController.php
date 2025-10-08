<?php

namespace App\Http\Controllers;

use App\Models\PencairanKomisi;
use Illuminate\Http\Request;

class PencairanKomisiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.pencairan-komisi.index');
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
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(PencairanKomisi $pencairanKomisi)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PencairanKomisi $pencairanKomisi)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PencairanKomisi $pencairanKomisi)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PencairanKomisi $pencairanKomisi)
    {
        //
    }
}

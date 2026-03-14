<?php

namespace App\Http\Controllers;

use App\Http\Resources\ManyToOneResource;
use App\Models\ManyToOne;
use Illuminate\Http\Request;

class ManyToOneController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
    public function show(ManyToOne $manyToOne)
    {
        return new ManyToOneResource($manyToOne->load('oneToMany'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ManyToOne $manyToOne)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ManyToOne $manyToOne)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ManyToOne $manyToOne)
    {
        //
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Resources\OneToManyResource;
use App\Models\OneToMany;
use Illuminate\Http\Request;

class OneToManyController extends Controller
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
    public function show(OneToMany $oneToMany)
    {
        return new OneToManyResource($oneToMany->load('manyToOne'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(OneToMany $oneToMany)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, OneToMany $oneToMany)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(OneToMany $oneToMany)
    {
        //
    }
}

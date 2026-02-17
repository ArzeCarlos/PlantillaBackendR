<?php

namespace App\Http\Controllers;

use App\Models\Cpe;
use Illuminate\Http\Request;
use App\Services\CpeService;

class CpeController extends Controller
{
    protected $cpeService;
    public function __construct(CpeService $cpeService)
    {
        $this->cpeService = $cpeService;
    }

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
    public function show(Cpe $cpe)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cpe $cpe)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cpe $cpe)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cpe $cpe)
    {
        //
    }
}

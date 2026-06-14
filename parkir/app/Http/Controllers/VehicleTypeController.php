<?php

namespace App\Http\Controllers;

use App\Models\VehicleType;
use Illuminate\Http\Request;

class VehicleTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('vehicle_type.index', [
            'title' => 'Vehicle Type',
            'datas' => VehicleType::All()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
           return view('vehicle_type.create', [
            'title' => 'Vehicle Type',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->only ([
            'jenis', 'perjam_pertama', 'perjam_berikutnya', 'max_perhari' 
        ]);

        VehicleType::create($data);
        return redirect()->route('vehicle_type.index')->with('success', ' Vehicle Type created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        VehicleType::findOrFail($id)->delete();
        return redirect()->route('vehicle_type.index')->with('success', 'Vehicle Type deleted successfully.');
    }
}

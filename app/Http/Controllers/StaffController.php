<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use Illuminate\Http\Request;

class StaffController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return StaffResource::collection(Staff::all());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $staff = Staff::create($request->all());
        return StaffResource::make($staff);
    }

       
    /**
     * Display the specified resource.
     */
    public function show($id)
    {
       
            return StaffResource::make(Staff::findOrFail($id));
        }

      

    /**
     * Update the specified resource in storage.
     */
    public function update(StaffUpdateRequest $request, $id)
    {
        $staff = Staff::findOrFail($id);

        
        $staff->update($request->all());

        return StaffResource::make($staff);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Staff::findOrFail($id)->delete();
        return response()->json(['message' => 'Staff member deleted successfully.']);
    }
}
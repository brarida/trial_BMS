<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Gedung;

class SelectionController extends Controller
{
    public function showBuildingSelection()
    {
        $buildings = Gedung::all(); 
        
        return view('building_selector', compact('buildings'));
    }


    public function storeSelection(Request $request)
    {
        $request->validate([
            'building_id' => 'required|integer|exists:gedung,id',
        ]);
        
        $buildingId = $request->input('building_id');

        $request->session()->put('active_building_id', $buildingId);

        return redirect()->route('dashboard');
    }
}
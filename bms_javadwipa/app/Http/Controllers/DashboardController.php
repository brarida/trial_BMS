<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gedung;

class DashboardController extends Controller
{
    public function index()
    {
        $activeBuildingId = session('active_building_id');

        if (!$activeBuildingId) {
            return redirect()->route('selection.buildings'); 
        }
        
        try {
            $building = Gedung::findOrFail($activeBuildingId);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            session()->forget('active_building_id');
            return redirect()->route('selection.buildings')->withErrors(['error' => 'Gedung tidak ditemukan. Silakan pilih lagi.']);
        }
        
        $bootstrap = config('settings.KT_THEME_BOOTSTRAP.default');
        if ($bootstrap) {
            (new $bootstrap)->init();
        }

        return view('dashboard', compact('building')); 
    }
}
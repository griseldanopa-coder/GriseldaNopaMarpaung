<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SensorController extends Controller
{
    public function index()
    {
        $data = session('data', []);
        return view('sensor', compact('data'));
    }

    public function store(Request $request)
    {
        $data = session('data', []);

        $data[] = [
            'lokasi' => $request->lokasi,
            'tinggi' => $request->tinggi,
            'curah' => $request->curah,
            'lembab' => $request->lembab
        ];

        session(['data' => $data]);

        return redirect()->route('sensor.index');
    }
}
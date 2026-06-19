<?php

namespace App\Http\Controllers;

use App\Models\VehicleType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VehicleTypeController extends Controller
{
    public function index(): View
    {
        $vehicleTypes = VehicleType::orderBy('id')->get();

        return view('vehicle_types.index', compact('vehicleTypes'));
    }

    public function create(): View
    {
        return view('vehicle_types.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'jenis' => ['required', 'string', 'in:motorcycle,car,other'],
            'perjam_pertama' => ['required', 'integer', 'min:0'],
            'perjam_berikutnya' => ['required', 'integer', 'min:0'],
            'max_perhari' => ['required', 'integer', 'min:0'],
        ]);

        VehicleType::create($request->only([
            'jenis',
            'perjam_pertama',
            'perjam_berikutnya',
            'max_perhari',
        ]));

        return redirect()->route('vehicle-types.index')->with('success', 'Vehicle type successfully added.');
    }

    public function edit(VehicleType $vehicle_type): View
    {
        return view('vehicle_types.edit', ['vehicleType' => $vehicle_type]);
    }

    public function update(Request $request, VehicleType $vehicle_type): RedirectResponse
    {
        $request->validate([
            'jenis' => ['required', 'string', 'in:motorcycle,car,other'],
            'perjam_pertama' => ['required', 'integer', 'min:0'],
            'perjam_berikutnya' => ['required', 'integer', 'min:0'],
            'max_perhari' => ['required', 'integer', 'min:0'],
        ]);

        $vehicle_type->update($request->only([
            'jenis',
            'perjam_pertama',
            'perjam_berikutnya',
            'max_perhari',
        ]));

        return redirect()->route('vehicle-types.index')->with('success', 'Vehicle type successfully updated.');
    }

    public function destroy(VehicleType $vehicle_type): RedirectResponse
    {
        $vehicle_type->delete();

        return redirect()->route('vehicle-types.index')->with('success', 'Vehicle type successfully deleted.');
    }
}

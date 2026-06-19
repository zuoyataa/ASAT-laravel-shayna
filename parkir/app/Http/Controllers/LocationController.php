<?php

namespace App\Http\Controllers;

use App\Models\Location;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LocationController extends Controller
{
    public function index(Request $request): View
    {
        $query = Location::query();

        if ($request->filled('search')) {
            $query->where('location_name', 'like', '%' . $request->search . '%');
        }

        $locations = $query->orderBy('id')->get();

        return view('locations.index', compact('locations'));
    }

    public function create(): View
    {
        return view('locations.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'location_name' => ['required', 'string', 'max:100'],
            'max_motorcycle' => ['required', 'integer', 'min:0'],
            'max_car' => ['required', 'integer', 'min:0'],
            'max_other' => ['required', 'integer', 'min:0'],
        ]);

        Location::create([
            'location_name' => $request->location_name,
            'max_motorcycle' => $request->max_motorcycle,
            'max_car' => $request->max_car,
            'max_other' => $request->max_other,
            'available_motorcycle' => $request->max_motorcycle,
            'available_car' => $request->max_car,
            'available_other' => $request->max_other,
        ]);

        return redirect()->route('locations.index')->with('success', 'Location successfully added.');
    }

    public function edit(Location $location): View
    {
        return view('locations.edit', compact('location'));
    }

    public function update(Request $request, Location $location): RedirectResponse
    {
        $request->validate([
            'location_name' => ['required', 'string', 'max:100'],
            'max_motorcycle' => ['required', 'integer', 'min:0'],
            'max_car' => ['required', 'integer', 'min:0'],
            'max_other' => ['required', 'integer', 'min:0'],
        ]);

        $availableMotorcycle = min($location->available_motorcycle, $request->max_motorcycle);
        $availableCar = min($location->available_car, $request->max_car);
        $availableOther = min($location->available_other, $request->max_other);

        $location->update([
            'location_name' => $request->location_name,
            'max_motorcycle' => $request->max_motorcycle,
            'max_car' => $request->max_car,
            'max_other' => $request->max_other,
            'available_motorcycle' => $availableMotorcycle,
            'available_car' => $availableCar,
            'available_other' => $availableOther,
        ]);

        return redirect()->route('locations.index')->with('success', 'Location successfully updated.');
    }

    public function destroy(Location $location): RedirectResponse
    {
        $location->delete();

        return redirect()->route('locations.index')->with('success', 'Location successfully deleted.');
    }

    public function report(): View
    {
        $locations = Location::withCount(['transactions'])->orderBy('location_name')->get();

        return view('locations.report', compact('locations'));
    }
}

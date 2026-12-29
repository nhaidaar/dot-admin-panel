<?php

namespace App\Http\Controllers;

use App\Http\Requests\AssetRequest;
use App\Models\Asset;
use App\Models\Location;
use Illuminate\Http\Request;

class AssetController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'location_id' => ['nullable', 'integer', 'exists:locations,id'],
        ]);

        $query = Asset::with('location');

        if ($request->filled('search')) {
            $search = $request->input('search');

            // Filter lokasi harus berlaku untuk nama dan kode sekaligus.
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                    ->orWhere('code', 'like', "%$search%");
            });
        }

        if ($request->filled('location_id')) {
            $query->where('location_id', $request->input('location_id'));
        }

        $assets = $query->latest('id')->paginate(10)->withQueryString();
        $locations = Location::orderBy('name')->get();

        return view('assets.index', compact('assets', 'locations'));
    }

    public function create()
    {
        $locations = Location::orderBy('name')->get();

        return view('assets.create', compact('locations'));
    }

    public function store(AssetRequest $request)
    {
        Asset::create($request->validated());

        return to_route('assets.index')->with('success', 'Aset berhasil ditambahkan.');
    }

    public function edit(Asset $asset)
    {
        $locations = Location::orderBy('name')->get();

        return view('assets.edit', compact('asset', 'locations'));
    }

    public function update(AssetRequest $request, Asset $asset)
    {
        $asset->update($request->validated());

        return to_route('assets.index')->with('success', 'Perubahan aset berhasil disimpan.');
    }

    public function destroy(Asset $asset)
    {
        $asset->delete();

        return to_route('assets.index')->with('success', 'Aset berhasil dihapus.');
    }
}

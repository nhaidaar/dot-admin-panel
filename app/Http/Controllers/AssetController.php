<?php

namespace App\Http\Controllers;

use App\Http\Requests\AssetRequest;
use App\Models\Asset;
use App\Models\Location;
use Illuminate\Database\QueryException;

class AssetController extends Controller
{
    public function index(AssetRequest $request)
    {
        $search = $request->validated('search');
        $locationId = $request->validated('location_id');
        $query = Asset::with('location');

        if ($search !== null) {
            // Filter lokasi harus berlaku untuk nama dan kode sekaligus.
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                    ->orWhere('code', 'like', "%$search%");
            });
        }

        if ($locationId !== null) {
            $query->where('location_id', $locationId);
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
        $data = $request->validated();

        try {
            Asset::create($data);
        } catch (QueryException $e) {
            report($e);

            return to_route('assets.create')->withInput($data)
                ->with('error', 'Aset gagal ditambahkan. Silakan coba lagi.');
        }

        return to_route('assets.index')->with('success', 'Aset berhasil ditambahkan.');
    }

    public function edit(Asset $asset)
    {
        $locations = Location::orderBy('name')->get();

        return view('assets.edit', compact('asset', 'locations'));
    }

    public function update(AssetRequest $request, Asset $asset)
    {
        $data = $request->validated();

        try {
            $asset->update($data);
        } catch (QueryException $e) {
            report($e);

            return to_route('assets.edit', $asset)->withInput($data)
                ->with('error', 'Perubahan aset gagal disimpan. Silakan coba lagi.');
        }

        return to_route('assets.index')->with('success', 'Perubahan aset berhasil disimpan.');
    }

    public function destroy(Asset $asset)
    {
        try {
            $asset->delete();
        } catch (QueryException $e) {
            report($e);

            return back(fallback: route('assets.index'))->with('error', 'Aset gagal dihapus. Silakan coba lagi.');
        }

        return to_route('assets.index')->with('success', 'Aset berhasil dihapus.');
    }
}

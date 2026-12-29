<?php

namespace App\Http\Controllers;

use App\Http\Requests\AssetRequest;
use App\Models\Asset;
use App\Models\Location;
use App\Services\AssetService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AssetController extends Controller
{
    public function __construct(private readonly AssetService $assetService) {}

    public function index(AssetRequest $request): View
    {
        $assets = Asset::with('location')
            ->filter($request->validated())
            ->latest('id')
            ->paginate(10)
            ->withQueryString();
        $locations = Location::options();

        return view('assets.index', compact('assets', 'locations'));
    }

    public function create(): View
    {
        $locations = Location::options();

        return view('assets.create', compact('locations'));
    }

    public function store(AssetRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if (! $this->assetService->create($data)) {
            return to_route('assets.create')->withInput($data)
                ->with('error', 'Aset gagal ditambahkan. Silakan coba lagi.');
        }

        return to_route('assets.index')->with('success', 'Aset berhasil ditambahkan.');
    }

    public function edit(Asset $asset): View
    {
        $locations = Location::options();

        return view('assets.edit', compact('asset', 'locations'));
    }

    public function update(AssetRequest $request, Asset $asset): RedirectResponse
    {
        $data = $request->validated();

        if (! $this->assetService->update($asset, $data)) {
            return to_route('assets.edit', $asset)->withInput($data)
                ->with('error', 'Perubahan aset gagal disimpan. Silakan coba lagi.');
        }

        return to_route('assets.index')->with('success', 'Perubahan aset berhasil disimpan.');
    }

    public function destroy(Asset $asset): RedirectResponse
    {
        if (! $this->assetService->delete($asset)) {
            return back(fallback: route('assets.index'))->with('error', 'Aset gagal dihapus. Silakan coba lagi.');
        }

        return to_route('assets.index')->with('success', 'Aset berhasil dihapus.');
    }
}

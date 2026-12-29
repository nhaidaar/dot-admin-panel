@extends('layouts.app')
@use('App\Enums\AssetCondition')

@section('title', 'Data Aset')

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-semibold">Data Aset</h1>
        <a href="{{ route('assets.create') }}" class="btn">
            <span aria-hidden="true" class="text-lg leading-none">+</span> Tambah Aset
        </a>
    </div>

    @if (session('success'))
        <p role="status" class="mb-4 rounded-md bg-green-100 px-4 py-3 text-green-900">{{ session('success') }}</p>
    @endif

    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white">
        <form method="GET" action="{{ route('assets.index') }}" class="flex flex-wrap items-center gap-3 border-b border-gray-200 p-4">
            <label class="sr-only" for="search">Cari nama atau kode aset</label>
            <div class="relative w-full sm:w-80">
                <svg aria-hidden="true" class="absolute top-2.5 left-3 size-4 text-gray-500" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <circle cx="10" cy="10" r="7"/>
                    <path d="m15 15 6 6"/>
                </svg>
                <input type="search" id="search" name="search" value="{{ request('search') }}"
                       placeholder="Cari nama atau kode aset" class="pl-9" maxlength="100">
            </div>
            <label class="sr-only" for="location_id">Lokasi</label>
            <select id="location_id" name="location_id" class="min-w-32 max-sm:flex-1 sm:w-48">
                <option value="">Semua lokasi</option>
                @foreach ($locations as $location)
                    <option value="{{ $location->id }}" @selected(request('location_id') == $location->id)>
                        {{ $location->name }}
                    </option>
                @endforeach
            </select>
            <button class="rounded-md border border-gray-300 px-5 py-2 font-medium hover:bg-gray-50">Cari</button>
            @if (request()->anyFilled(['search', 'location_id']))
                <a href="{{ route('assets.index') }}" class="text-gray-600 hover:underline">Reset</a>
            @endif
            @if ($errors->any())
                <p role="alert" class="w-full text-red-700">{{ $errors->first() }}</p>
            @endif
        </form>
        <div class="overflow-x-auto">
            <table class="w-full text-left max-md:block">
                <thead class="border-b border-gray-200 bg-gray-100/70 text-gray-600 max-md:sr-only">
                    <tr>
                        <th>Kode</th>
                        <th>Nama aset</th>
                        <th>Lokasi</th>
                        <th>Kondisi</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 max-md:block">
                    @forelse ($assets as $asset)
                        <tr class="hover:bg-gray-50 max-md:grid max-md:grid-cols-[1fr_auto] max-md:items-center max-md:gap-2 max-md:p-4">
                            <td class="text-gray-600 max-md:text-xs">{{ $asset->code }}</td>
                            <td class="col-span-2 font-medium">{{ $asset->name }}</td>
                            <td class="max-md:text-gray-600">{{ $asset->location->name }}</td>
                            <td class="col-start-2 row-start-1 justify-self-end">
                                <span @class([
                                    'inline-block rounded-full px-2.5 py-1 text-xs font-medium',
                                    'bg-green-50 text-green-800' => $asset->condition === AssetCondition::Good,
                                    'bg-amber-50 text-amber-800' => $asset->condition === AssetCondition::MinorDamage,
                                    'bg-red-50 text-red-700' => $asset->condition === AssetCondition::MajorDamage,
                                ])>{{ $asset->condition->value }}</span>
                            </td>
                            <td>
                                <div class="flex justify-end gap-4 font-medium">
                                    <a href="{{ route('assets.edit', $asset) }}" class="text-blue-700 hover:underline">Edit<span class="sr-only"> {{ $asset->code }}</span></a>
                                    <form method="POST" action="{{ route('assets.destroy', $asset) }}"
                                          data-name="{{ $asset->name }}" onsubmit="return confirm('Hapus aset ' + this.dataset.name + '?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-red-700 hover:underline">Hapus<span class="sr-only"> {{ $asset->code }}</span></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr class="max-md:block">
                            <td colspan="5" class="py-10 text-center text-gray-500 max-md:block">Tidak ada aset yang ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($assets->hasPages())
            <div class="border-t border-gray-200 p-4">{{ $assets->links() }}</div>
        @endif
    </div>
@endsection

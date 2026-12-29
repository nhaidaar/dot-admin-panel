@csrf
<div class="space-y-5 rounded-lg border border-gray-200 bg-white p-6">
    <div>
        <label for="code">Kode aset</label>
        <input id="code" name="code" value="{{ old('code', $asset->code ?? '') }}" maxlength="30" required>
        @error('code') <p role="alert" class="mt-1 text-red-700">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="name">Nama aset</label>
        <input id="name" name="name" value="{{ old('name', $asset->name ?? '') }}" maxlength="255" required>
        @error('name') <p role="alert" class="mt-1 text-red-700">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="location_id">Lokasi</label>
        <select name="location_id" id="location_id" required>
            <option value="">Pilih lokasi</option>
            @foreach ($locations as $location)
                <option value="{{ $location->id }}" @selected(old('location_id', $asset->location_id ?? '') == $location->id)>
                    {{ $location->name }}
                </option>
            @endforeach
        </select>
        @error('location_id') <p role="alert" class="mt-1 text-red-700">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="condition">Kondisi</label>
        <select id="condition" name="condition" required>
            <option value="">Pilih kondisi</option>
            @foreach (\App\Enums\AssetCondition::cases() as $condition)
                <option @selected(old('condition', $asset->condition->value ?? '') === $condition->value)>{{ $condition->value }}</option>
            @endforeach
        </select>
        @error('condition') <p role="alert" class="mt-1 text-red-700">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="notes">Catatan <span class="font-normal text-gray-500">(opsional)</span></label>
        <textarea id="notes" name="notes" rows="3" maxlength="2000">{{ old('notes', $asset->notes ?? '') }}</textarea>
        @error('notes') <p role="alert" class="mt-1 text-red-700">{{ $message }}</p> @enderror
    </div>
    <div class="flex items-center gap-5">
        <button class="btn">Simpan</button>
        <a href="{{ route('assets.index') }}" class="font-medium text-gray-600 hover:underline">Batal</a>
    </div>
</div>

@extends('layouts.app')

@section('title', 'Edit Aset')

@section('content')
    <div class="mx-auto max-w-xl">
        <h1 class="mb-6 text-2xl font-semibold">Edit Aset</h1>
        <form method="POST" action="{{ route('assets.update', $asset) }}">
            @method('PUT')
            @include('assets._form')
        </form>
    </div>
@endsection

@extends('layouts.app')

@section('title', 'Tambah Aset')

@section('content')
    <div class="mx-auto max-w-xl">
        <h1 class="mb-6 text-2xl font-semibold">Tambah Aset</h1>
        <form method="POST" action="{{ route('assets.store') }}">
            @include('assets._form')
        </form>
    </div>
@endsection

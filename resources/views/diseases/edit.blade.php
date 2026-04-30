@extends('layouts.admin')

@section('title', 'Edit Penyakit')

@section('content')
<div class="flex justify-center p-10">

<div class="bg-white shadow-xl rounded-2xl w-full max-w-3xl p-8">

    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-green-700">
            Edit Penyakit
        </h1>

        <a href="{{ route('diseases.index') }}"
           class="bg-red-500 text-white px-5 py-2 rounded-lg">
            Kembali
        </a>
    </div>

    <form action="{{ route('diseases.update', $disease->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <input type="text" name="nama" value="{{ $disease->nama }}"
            class="w-full border p-3 rounded">

        <textarea name="deskripsi" rows="4"
            class="w-full border p-3 rounded">{{ $disease->deskripsi }}</textarea>

        <textarea name="solusi" rows="4"
            class="w-full border p-3 rounded">{{ $disease->solusi }}</textarea>

        <input type="file" name="gambar" class="w-full border p-3 rounded">

        @if($disease->gambar)
            <img src="{{ asset('storage/'.$disease->gambar) }}" class="w-32 mt-3">
        @endif

        <button class="bg-yellow-500 text-white px-6 py-3 rounded">
            Update Data
        </button>

    </form>

</div>
</div>
@endsection

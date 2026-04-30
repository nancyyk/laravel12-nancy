@extends('layouts.admin')

@section('title', 'Tambah Penyakit')

@section('content')
<div class="flex justify-center p-10">

<div class="bg-white shadow-xl rounded-2xl w-full max-w-3xl p-8">

    <div class="mb-8 flex justify-between items-center">
        <h1 class="text-3xl font-bold text-green-700">
            Tambah Penyakit
        </h1>

        <a href="{{ route('diseases.index') }}"
           class="bg-red-500 hover:bg-red-600 text-white px-5 py-2 rounded-lg font-semibold">
            Kembali
        </a>
    </div>

    @if($errors->any())
        <div class="mb-4 bg-red-100 text-red-600 p-4 rounded-lg">
            <ul>
                @foreach($errors->all() as $error)
                    <li>- {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('diseases.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <input type="text" name="nama" value="{{ old('nama') }}"
            placeholder="Nama Penyakit"
            class="w-full border p-3 rounded" required>

        <textarea name="deskripsi" rows="4"
            placeholder="Deskripsi"
            class="w-full border p-3 rounded" required>{{ old('deskripsi') }}</textarea>

        <textarea name="solusi" rows="4"
            placeholder="Solusi"
            class="w-full border p-3 rounded" required>{{ old('solusi') }}</textarea>

      
        <input type="file" name="gambar" class="w-full border p-3 rounded">

        <button class="bg-green-600 text-white px-6 py-3 rounded">
            Simpan Data
        </button>

    </form>

</div>
</div>
@endsection

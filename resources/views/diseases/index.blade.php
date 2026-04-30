@extends('layouts.admin')

@section('title', 'Data Penyakit')

@section('content')
<div class="p-10 max-w-6xl mx-auto">

    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold">Data Penyakit</h1>

        <div class="flex gap-3">
            <a href="{{ route('diseases.create') }}"
               class="bg-green-600 text-white px-5 py-2 rounded-lg">
                + Tambah
            </a>

            <a href="/" class="bg-red-500 text-white px-5 py-2 rounded-lg">
                Keluar
            </a>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow overflow-hidden">

        <form method="GET" class="mb-4 p-4">
            <input type="text" name="search" placeholder="Cari penyakit..."
                class="border p-2 rounded">
            <button class="bg-green-600 text-white px-3 py-2 rounded">Cari</button>
        </form>

        <table class="w-full text-sm text-left">
            <thead class="bg-green-100 text-green-700 uppercase">
                <tr>
                    <th class="px-6 py-3">No</th>
                    <th class="px-6 py-3">Nama</th>
                    <th class="px-6 py-3">Deskripsi</th>
                    <th class="px-6 py-3">Solusi</th>
                    <th class="px-6 py-3">Gambar</th> 
                    <th class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($diseases as $index => $item)
                <tr class="border-t">
                    <td class="px-6 py-4">{{ $index + 1 }}</td>
                    <td class="px-6 py-4 font-semibold">{{ $item->nama }}</td>
                    <td class="px-6 py-4">{{ $item->deskripsi }}</td>
                    <td class="px-6 py-4">{{ $item->solusi }}</td>

                    <td class="px-6 py-4">
                        @if($item->gambar)
                            <img src="{{ asset('storage/'.$item->gambar) }}" class="w-16">
                        @else
                            -
                        @endif
                    </td>

 <td class="px-6 py-4">
    <div class="flex justify-center items-center gap-2">

        <a href="{{ route('diseases.edit', $item->id) }}"
           class="bg-yellow-400 hover:bg-yellow-500 text-white px-4 py-1.5 rounded-lg text-sm">
            Edit
        </a>

        <form action="{{ route('diseases.destroy', $item->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button onclick="return confirm('Yakin ingin hapus?')"
                class="bg-red-500 hover:bg-red-600 text-white px-4 py-1.5 rounded-lg text-sm">
                Hapus
            </button>
        </form>

    </div>
</td>

                @empty
                <tr>
                    <td colspan="6" class="text-center py-6 text-gray-500">
                        Data kosong
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

    </div>

</div>
@endsection

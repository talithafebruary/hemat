@extends('layouts.app')
@section('title', 'Edit Barang')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="p-6 bg-white/80 backdrop-blur shadow rounded-xl border border-green-200">

        <h2 class="text-2xl font-semibold text-green-800 mb-4">Edit Barang</h2>

        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-md">
                <ul class="list-disc ml-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('barang.update', $barang->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700">Nama Barang</label>
                <input type="text" name="nama_barang" value="{{ $barang->nama_barang }}"
                    class="mt-1 w-full border-green-300 rounded-md focus:ring-green-500 focus:border-green-500"
                    required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Harga Barang</label>
                <input type="number" name="harga_barang" value="{{ $barang->harga_barang }}"
                    class="mt-1 w-full border-green-300 rounded-md focus:ring-green-500 focus:border-green-500"
                    required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Target Uang</label>
                <input type="number" name="target_uang" value="{{ $barang->target_uang }}"
                    class="mt-1 w-full border-green-300 rounded-md focus:ring-green-500 focus:border-green-500"
                    required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Foto Barang (opsional)</label>
                <input type="file" name="foto"
                    class="mt-1 w-full border-green-300 rounded-md focus:ring-green-500 focus:border-green-500">

                @if ($barang->foto)
                    <p class="mt-2 text-sm text-gray-600">Foto saat ini:</p>
                    <img src="{{ asset('storage/' . $barang->foto) }}"
                        class="w-40 h-40 object-cover rounded-lg shadow">
                @endif
            </div>

            <div class="flex justify-end gap-2">
                <a href="{{ route('barang.index') }}"
                    class="px-4 py-2 rounded-md bg-gray-100 text-gray-600 border">
                    Batal
                </a>

                <button type="submit"
                    class="px-4 py-2 rounded-md bg-green-600 text-white hover:bg-green-700">
                    Update
                </button>
            </div>

        </form>

    </div>
</div>
@endsection

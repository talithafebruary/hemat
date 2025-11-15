@extends('layouts.app')
@section('title', 'Edit Diary')

@section('content')
<div class="max-w-3xl mx-auto">

    <div class="p-6 bg-white/80 shadow rounded-xl border border-green-200 backdrop-blur">
        <h2 class="text-2xl font-semibold text-green-800 mb-4">
            Edit Diary
        </h2>

        <form action="{{ route('diary.update', $diary->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <!-- Judul -->
            <div>
                <label class="block font-semibold text-green-700 mb-1">Judul</label>
                <input type="text" name="judul" value="{{ $diary->judul }}"
                    class="w-full border-green-300 rounded-md focus:ring-green-500 focus:border-green-500"
                    required>
            </div>

            <!-- Isi -->
            <div>
                <label class="block font-semibold text-green-700 mb-1">Isi Diary</label>
                <textarea name="isi" rows="6"
                    class="w-full border-green-300 rounded-md focus:ring-green-500 focus:border-green-500"
                    required>{{ $diary->isi }}</textarea>
            </div>

            <!-- Mood -->
            <div>
                <label class="block font-semibold text-green-700 mb-1">Mood Hari Ini</label>
                <select name="mood"
                    class="w-full border-green-300 rounded-md focus:ring-green-500 focus:border-green-500">
                    <option value="senang" {{ $diary->mood == 'senang' ? 'selected' : '' }}>Senang 😊</option>
                    <option value="sedih" {{ $diary->mood == 'sedih' ? 'selected' : '' }}>Sedih 😢</option>
                    <option value="marah" {{ $diary->mood == 'marah' ? 'selected' : '' }}>Marah 😡</option>
                    <option value="biasa" {{ $diary->mood == 'biasa' ? 'selected' : '' }}>Biasa 😐</option>
                    <option value="semangat" {{ $diary->mood == 'semangat' ? 'selected' : '' }}>Semangat 🔥</option>
                </select>
            </div>

            <!-- Tombol -->
            <div class="flex justify-end gap-3">
                <a href="{{ route('diary.index') }}"
                    class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300">
                    Batal
                </a>

                <button class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                    Simpan Perubahan
                </button>
            </div>

        </form>
    </div>

</div>
@endsection

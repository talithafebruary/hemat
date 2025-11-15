@extends('layouts.app')
@section('title', 'Tulis Diary')

@section('content')
<div class="max-w-3xl mx-auto">

    <div class="p-6 bg-white/80 shadow rounded-xl border border-green-200 backdrop-blur">
        <h2 class="text-2xl font-semibold text-green-800 mb-4">
            Tulis Diary Baru
        </h2>

        <form action="{{ route('diary.store') }}" method="POST" class="space-y-5">
            @csrf

            <!-- Judul -->
            <div>
                <label class="block font-semibold text-green-700 mb-1">Judul</label>
                <input type="text" name="judul"
                    class="w-full border-green-300 rounded-md focus:ring-green-500 focus:border-green-500"
                    required>
            </div>

            <!-- Isi -->
            <div>
                <label class="block font-semibold text-green-700 mb-1">Isi Diary</label>
                <textarea name="isi" rows="6"
                    class="w-full border-green-300 rounded-md focus:ring-green-500 focus:border-green-500"
                    required></textarea>
            </div>

            <!-- Mood -->
            <div>
                <label class="block font-semibold text-green-700 mb-1">Mood Hari Ini</label>
                <select name="mood"
                    class="w-full border-green-300 rounded-md focus:ring-green-500 focus:border-green-500">
                    <option value="senang">Senang 😊</option>
                    <option value="sedih">Sedih 😢</option>
                    <option value="marah">Marah 😡</option>
                    <option value="biasa">Biasa 😐</option>
                    <option value="semangat">Semangat 🔥</option>
                </select>
            </div>

            <!-- Tombol Simpan -->
            <div class="flex justify-end gap-3">
                <a href="{{ route('diary.index') }}"
                    class="px-4 py-2 bg-gray-200 rounded-md text-gray-800 hover:bg-gray-300">
                    Batal
                </a>

                <button class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                    Simpan Diary
                </button>
            </div>

        </form>
    </div>

</div>
@endsection

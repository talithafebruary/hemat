@extends('layouts.app')
@section('title', 'Daftar Diary')

@section('content')
<div class="max-w-4xl mx-auto">

    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-semibold text-green-800">Daftar Diary</h2>
        <a href="{{ route('diary.create') }}"
            class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
            + Tulis Diary
        </a>
    </div>

    <!-- Jika kosong -->
    @if ($diary->isEmpty())
        <div class="p-6 bg-white/80 shadow rounded-xl border border-green-200 text-center">
            <p class="text-green-700">Belum ada diary. Mulai tulis cerita pertama kamu!</p>
        </div>
    @endif

    <!-- List Diary -->
    <div class="space-y-4">
        @foreach ($diary as $d)
            <div class="p-5 bg-white/80 shadow rounded-xl border border-green-200">
                <div class="flex items-start justify-between">
                    <div>
                        <h3 class="text-xl font-semibold text-green-700">{{ $d->judul }}</h3>
                        <p class="text-sm text-gray-500">
                            {{ $d->created_at->locale('id')->translatedFormat('l, d M Y H:i:s') }} • Mood:
                            <span class="font-semibold text-green-700">
                                {{ ucfirst($d->mood) }}
                            </span>
                        </p>
                    </div>

                    <!-- Aksi -->
                    <div class="flex gap-2">
                        <a href="{{ route('diary.edit', $d->id) }}"
                            class="px-3 py-1 bg-yellow-400 text-white rounded-md hover:bg-yellow-500 text-sm">
                            Edit
                        </a>

                        <form action="{{ route('diary.destroy', $d->id) }}" method="POST"
                            onsubmit="return confirm('Yakin mau menghapus diary ini?')">
                            @csrf
                            @method('DELETE')
                            <button
                                class="px-3 py-1 bg-red-500 text-white rounded-md hover:bg-red-600 text-sm">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>

                <p class="mt-3 text-gray-700 leading-relaxed">
                    {{ Str::limit($d->isi, 200) }}
                </p>
            </div>
        @endforeach
    </div>

</div>
@endsection

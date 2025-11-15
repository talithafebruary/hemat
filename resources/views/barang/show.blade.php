@extends('layouts.app')
@section('title', $barang->nama_barang)

@section('content')
<div class="max-w-3xl mx-auto">
  <div class="p-6 bg-white/80 backdrop-blur shadow rounded-xl border border-green-100">

    <div class="flex gap-6">
      <div class="w-48 h-36 rounded-md overflow-hidden bg-gray-100 border">
        @if($barang->foto)
          <img src="{{ asset('foto_barang/'.$barang->foto) }}" class="object-cover w-full h-full" alt="">
        @else
          <div class="text-center text-gray-500 p-6">No Image</div>
        @endif
      </div>

      <div class="flex-1">
        <h2 class="text-2xl font-semibold text-green-800">{{ $barang->nama_barang }}</h2>

        <div class="mt-2 text-gray-600">
          <div>Harga: <strong class="text-green-700">Rp {{ number_format($barang->harga_barang,0,',','.') }}</strong></div>
          <div>Target: <strong class="text-green-700">Rp {{ number_format($barang->target_uang,0,',','.') }}</strong></div>

          <div class="mt-2 text-sm">
            Status:
            @if($barang->status === 'cukup')
              <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs">Tercapai</span>
            @else
              <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 text-xs">Belum</span>
            @endif
          </div>
        </div>

        {{-- progress --}}
        @php
          $pct = 0;
          if ($barang->target_uang > 0) {
            $pct = round(($barang->uang_terkumpul / $barang->target_uang) * 100);
            if ($pct > 100) $pct = 100;
          }
        @endphp

        <div class="mt-4">
          <div class="w-full h-3 bg-gray-200/70 rounded-full overflow-hidden">
            <div class="h-full bg-green-400 rounded-full" style="width: {{ $pct }}%"></div>
          </div>
          <div class="flex justify-between text-sm text-gray-600 mt-2">
            <div>
              Rp {{ number_format($barang->uang_terkumpul,0,',','.') }}
              /
              Rp {{ number_format($barang->target_uang,0,',','.') }}
            </div>
            <div>{{ $pct }}%</div>
          </div>
        </div>

        <div class="mt-4 flex items-center gap-3">
          <a href="{{ route('barang.index') }}" class="px-4 py-2 rounded-md bg-green-50 text-green-700 border border-green-200">Kembali</a>
        </div>

      </div>
    </div>

  </div>
</div>
@endsection

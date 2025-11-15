@extends('layouts.app')
@section('title','Daftar Barang')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
  <div class="lg:col-span-2">
    <div class="flex items-center justify-between mb-4">
      <h2 class="text-2xl font-semibold text-[#556B2F]">Daftar Barang</h2>
      <a href="{{ route('barang.create') }}" class="px-4 py-2 rounded-md btn-green film-shadow">
        + Tambah Barang
      </a>
    </div>

    <div class="space-y-4">

      @forelse($barang as $b)
      <div class="p-4 rounded-md card-soft film-shadow flex gap-4 items-center">

        <div class="w-28 h-20 rounded-md overflow-hidden bg-[#F3E9D2] flex items-center justify-center">
          @if($b->foto)
            <img src="{{ asset('foto_barang/'.$b->foto) }}" alt="{{ $b->nama_barang }}" class="object-cover w-full h-full">
          @else
            <div class="text-sm muted">No Image</div>
          @endif
        </div>

        <div class="flex-1">
          <div class="flex items-start justify-between">
            <div>
              <h3 class="font-semibold text-lg text-[#556B2F]">{{ $b->nama_barang }}</h3>
              <div class="text-sm muted">
                Harga: Rp {{ number_format($b->harga_barang,0,',','.') }}
              </div>
            </div>

            <div class="text-right">
              @if($b->status === 'cukup')
                <span class="inline-block px-3 py-1 rounded-full text-xs badge-green">
                  Tercapai
                </span>
              @else
                <span class="inline-block px-3 py-1 rounded-full text-xs bg-[#FFF7E9] text-[#7A8F49]">
                  Belum
                </span>
              @endif
            </div>
          </div>

          {{-- progress --}}
          @php
            $pct = 0;
            if ($b->target_uang > 0) {
                $pct = min(100, round(($b->uang_terkumpul / $b->target_uang) * 100));
            }
          @endphp

          <div class="mt-3">
            <div class="w-full h-3 bg-white rounded-full overflow-hidden border border-[#C3B091]/20">
              <div class="h-full rounded-full" 
                style="width: {{ $pct }}%; background: linear-gradient(90deg, #BFD8A6, #7A8F49);">
              </div>
            </div>

            <div class="mt-2 flex items-center justify-between text-sm muted">
              <div>
                Rp {{ number_format($b->uang_terkumpul,0,',','.') }}
                /
                Rp {{ number_format($b->target_uang,0,',','.') }}
              </div>
              <div>{{ $pct }}%</div>
            </div>
          </div>

          {{-- actions --}}
          <div class="mt-3 flex items-center gap-2">

            <a href="{{ route('barang.edit', $b->id) }}" 
              class="px-3 py-1 rounded-md text-sm bg-[#E8F1D4] text-[#556B2F]">
              Edit
            </a>

            <form action="{{ route('barang.destroy', $b->id) }}" method="POST"
              onsubmit="return confirm('Yakin mau hapus?')">
              @csrf @method('DELETE')
              <button class="px-3 py-1 rounded-md text-sm bg-rose-100 text-rose-700">
                Hapus
              </button>
            </form>

            {{-- update progress small form --}}
            <form action="{{ route('barang.progress', $b->id) }}" method="POST"
              class="ml-auto flex items-center gap-2">
              @csrf
              <input type="number" name="uang_terkumpul" 
                value="{{ $b->uang_terkumpul }}" 
                min="0"
                class="w-36 px-2 py-1 rounded-md bg-[#FFF7E9] border border-[#C3B091]/30 text-sm" />

              <button class="px-3 py-1 rounded-md text-sm btn-green">
                Update
              </button>
            </form>

          </div>
        </div>

      </div>
      @empty

        <div class="p-6 rounded-md card-soft text-center muted">
          Belum ada barang. Tambah barang dulu yuk!
        </div>

      @endforelse

    </div>
  </div>

  {{-- bagian kanan --}}
  <aside class="p-4 card-soft film-shadow rounded-md">
    <h3 class="font-semibold mb-3 text-[#556B2F]">Ringkasan</h3>

    <div class="text-sm muted mb-3">
      Jumlah barang: <strong>{{ $barang->count() }}</strong>
    </div>

    @php
      $totalTarget = $barang->sum('target_uang');
      $totalSaved = $barang->sum('uang_terkumpul');
    @endphp

    <div class="text-sm muted">
      Total target: <strong>Rp {{ number_format($totalTarget,0,',','.') }}</strong>
    </div>

    <div class="text-sm muted mb-4">
      Total terkumpul: <strong>Rp {{ number_format($totalSaved,0,',','.') }}</strong>
    </div>

    <a href="{{ route('diary.create') }}" 
      class="block text-center px-3 py-2 rounded-md btn-green">
      Tulis Diary
    </a>
  </aside>

</div>
@endsection

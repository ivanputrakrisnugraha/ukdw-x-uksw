@extends('ADMIN.layouts.main')

@section('title', 'Nilai Aktuaria')

@section('artikel')

<h1 class="h4 font-weight-bold mb-4">NILAI AKTUARIA</h1>

<!-- Search -->
<form method="GET" action="{{ route('nilaiaktuariaadmin') }}" class="form-inline mb-3">
    <input 
        type="text" 
        name="search"
        placeholder="Masukkan Nama Mitra"
        value="{{ request('search') }}"
        class="form-control mr-2"
        style="flex:1;"
    >

    <button type="submit" class="btn btn-light border" title="Filter">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
             viewBox="0 0 24 24" stroke-width="1.5"
             stroke="currentColor" width="20" height="20">
            <path stroke-linecap="round" stroke-linejoin="round"
                  d="M3 4.5h18M6 9.75h12M9 15h6m-3 4.5v-4.5" />
        </svg>
    </button>
</form>

<!-- Table -->
<div class="table-responsive bg-white shadow rounded p-0">
    <table class="table table-bordered table-hover mb-0">
        <thead class="bg-info text-white">
            <tr>
                <th class="text-center">No</th>
                <th>Nama Mitra</th>
                <th class="text-center">Action</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($mitras as $index => $m)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $m->nama_um }}</td>
                    <td class="text-center">
                        <a href="{{ route('datanilaiaktuariaadmin') }}?idunit={{ $m->idunit }}"
                           class="btn btn-success btn-sm">
                            📂 Buka
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center text-muted py-4">
                        Belum ada data tersedia
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection

@extends('ADMIN.layouts.main')

@section('title', 'Mitra & Sekolah')

@section('artikel')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h4 font-weight-bold">MITRA & SEKOLAH</h1>

    <div class="d-flex flex-wrap">
        <a href="/inputmitraadmin"
           class="btn btn-success mr-2 d-flex align-items-center">
            <span class="mr-1">➕</span> Input Mitra
        </a>

        <a href="/inputsekolahadmin"
           class="btn btn-success d-flex align-items-center">
            <span class="mr-1">➕</span> Input Sekolah
        </a>
    </div>
</div>

<!-- Search -->
<form method="GET" action="/mitradansekolahadmin" class="form-inline mb-3 w-100">
    <input type="text"
           name="search"
           value="{{ request('search') }}"
           placeholder="Masukkan data mitra yang ingin dicari"
           class="form-control flex-grow-1 mr-2">

    <button type="submit" class="btn btn-light border" title="Cari">
        🔍
    </button>
</form>

<!-- Table -->
<div class="table-responsive bg-white shadow-sm rounded p-0">
    <table class="table table-bordered table-hover mb-0">
        <thead class="bg-info text-white">
            <tr>
                <th>Kode</th>
                <th>Nama Unit/Mitra</th>
                <th>Alamat Unit/Mitra</th>
                <th>Kelurahan</th>
                <th>Kecamatan</th>
                <th>Kota/Kabupaten</th>
                <th>Provinsi</th>
                <th>Status</th>
                <th>Iuran Peserta</th>
                <th>Iuran Pemberi Kerja</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody class="text-center">
            @forelse ($mitras as $m)
                <tr>
                    <td>{{ $m->idunit }}</td>
                    <td>{{ $m->nama_um }}</td>
                    <td>{{ $m->alamat_um }}</td>
                    <td>{{ $m->kelurahan }}</td>
                    <td>{{ $m->kecamatan }}</td>
                    <td>{{ $m->kotakab }}</td>
                    <td>{{ $m->provinsi }}</td>
                    <td>{{ $m->stat_um }}</td>
                    <td>{{ $m->nilaiaktuaria->ip ?? 'Belum Ada Data' }}%</td>
                    <td>{{ $m->nilaiaktuaria->ipk ?? 'Belum Ada Data' }}%</td>

                    <td>
                        <div class="d-flex justify-content-center">

                            <!-- Tombol Lihat -->
                            <a href="{{ url('/listmitraadmin/' . $m->idunit) }}"
                               class="btn btn-warning btn-sm mr-1">
                                Lihat
                            </a>

                            <!-- Tombol Hapus -->
                            <form action="{{ route('unit.destroy', $m->idunit) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus unit ini?')"
                                  class="mr-1">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="btn btn-danger btn-sm">
                                    Hapus
                                </button>
                            </form>

                            <!-- Tombol Edit -->
                            <a href="{{ route('unit.edit', ['idunit' => $m->idunit]) }}"
                               class="btn btn-primary btn-sm">
                                Edit
                            </a>

                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="11" class="text-muted p-3">
                        Belum ada data tersedia
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection

@extends('ADMIN.layouts.main')

@section('title', 'List Mitra Admin')

@section('artikel')

<h2 class="h4 font-weight-bold mb-4 text-info">
    Daftar Mitra untuk Unit: {{ $unit->nama_um }} ({{ $unit->idunit }})
</h2>

<div class="table-responsive bg-white shadow rounded border">
    <table class="table table-bordered table-hover mb-0">
        <thead class="bg-info text-white">
            <tr>
                <th class="text-left">ID Mitra</th>
                <th class="text-left">Nama Mitra</th>
                <th class="text-left">Alamat</th>
                <th class="text-left">Kecamatan</th>
                <th class="text-left">Kota/Kab</th>
                <th class="text-center">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($mitras as $m)
            <tr>
                <td>{{ $m->idmitra }}</td>
                <td>{{ $m->nama_um }}</td>
                <td>{{ $m->alamat_um }}</td>
                <td>{{ $m->kecamatan }}</td>
                <td>{{ $m->kotakab }}</td>

                <td class="text-center">
                    <div class="d-flex justify-content-center">
                        <!-- Edit -->
                        <a href="{{ route('mitra.edit', $m->idmitra) }}"
                            class="btn btn-warning btn-sm mr-2">
                            Edit
                        </a>

                        <!-- Delete -->
                        <form action="{{ route('mitra.destroy', $m->idmitra) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-danger btn-sm">
                                Delete
                            </button>
                        </form>
                    </div>
                </td>
            </tr>

            @empty
            <tr>
                <td colspan="6" class="text-center text-muted py-3">
                    Tidak ada mitra pada unit ini.
                </td>
            </tr>
            @endforelse
        </tbody>

    </table>
</div>

@endsection

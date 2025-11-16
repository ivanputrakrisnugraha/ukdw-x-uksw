@extends('ADMIN.layouts.main')

@section('title', 'Manfaat')

@section('breadcrumb')
<p class="text-muted" style="font-size: 14px;">
    <a href="/kepensiunanadmin" style="text-decoration:none; color:#555;">Kepensiunan</a> /
    <a href="/manfaatpensiunadmin" style="text-decoration:none; color:#2994A4;">Manfaat</a>
</p>
@endsection

@section('artikel')
<div class="container">

    <!-- Judul -->
    <h1 class="h4 font-weight-bold mb-4">Pemberian Manfaat</h1>

    <!-- Form Filter -->
    <form action="{{ route('manfaat.index') }}" method="GET" class="row mb-4">
        <div class="col-md-4 mb-3">
            <label class="font-weight-bold">Nama Peserta</label>
            <input type="text" name="nopeserta" value="{{ request('nopeserta') }}"
                   class="form-control"/>
        </div>

        <div class="col-md-4 mb-3">
            <label class="font-weight-bold">Mitra</label>
            <select name="mitra" class="form-control">
                <option value="">Pilih Mitra</option>
                @foreach($mitras as $m)
                    <option value="{{ $m->nama_um }}" {{ request('mitra') == $m->nama_um ? 'selected' : '' }}>
                        {{ $m->nama_um }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-4 d-flex align-items-end">
            <button type="submit" class="btn btn-primary mr-2">Cari</button>
            <a href="{{ route('manfaat.index') }}" class="btn btn-secondary">Clear</a>
        </div>
    </form>

    <!-- Tabel -->
    <div class="table-responsive">
        <table class="table table-bordered table-striped text-sm">
            <thead class="bg-info text-white">
                <tr>
                    <th class="text-center">No</th>
                    <th>No Pensiun</th>
                    <th>Nama</th>
                    <th>Mitra</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach($manfaat as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $item->nopensiun }}</td>
                    <td>{{ $item->peserta->nama ?? '-' }}</td>
                    <td>{{ $item->peserta->mitra->nama_um ?? '-' }}</td>
                    <td class="text-center">
                        <a href="/cekmanfaat/{{ $item->idpensiun }}"
                           class="btn btn-primary btn-sm">
                           Cek
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>

        </table>
    </div>
</div>
@endsection

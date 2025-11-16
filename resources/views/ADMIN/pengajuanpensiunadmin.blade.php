@extends('ADMIN.layouts.main')

@section('title', 'Pengajuan Pensiun')

@section('breadcrumb')
    <p class="text-muted" style="font-size: 14px;">
        Kepesertaan › <span style="color:#2994A4">Pengajuan Pensiun</span>
    </p>
@endsection

@section('artikel')
<div class="bg-white rounded-lg shadow p-6" 
     style="background:white; border-radius:8px; padding:24px; box-shadow:0 1px 3px rgba(0,0,0,0.1);">

    <h1 class="text-2xl font-bold mb-6 text-center" 
        style="font-size:24px; font-weight:700; margin-bottom:24px;">
        Daftar Peserta Aktif
    </h1>

    <!-- Filter -->
    <form method="GET" action="{{ url('/pengajuanpensiun') }}" 
          class="form-row mb-4" 
          style="display:flex; flex-wrap:wrap; gap:16px;">

        <div class="flex-1" style="min-width:250px; flex:1;">
            <label class="mb-1" style="color:#4b5563;">Nomor Peserta</label>
            <input type="text" name="search" value="{{ $search ?? '' }}"
                placeholder="Masukan nomor peserta..."
                class="form-control"
                style="padding:8px;">
        </div>

        <div class="flex-1" style="min-width:250px; flex:1;">
            <label class="mb-1" style="color:#4b5563;">Mitra</label>
            <select name="idmitra" class="form-control" style="padding:8px;">
                <option value="">Semua Mitra</option>
                @foreach ($mitraList as $m)
                    <option value="{{ $m->idmitra }}" {{ $idmitra == $m->idmitra ? 'selected' : '' }}>
                        {{ $m->nama_um }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="d-flex align-items-end" style="gap:8px;">
            <button type="submit"
                class="btn text-white"
                style="background:#0d9488; padding:8px 16px; border-radius:4px;">
                Cari
            </button>

            <a href="{{ url('/pengajuanpensiun') }}"
                class="btn text-white"
                style="background:#9ca3af; padding:8px 16px; border-radius:4px;">
                Clear
            </a>
        </div>
    </form>

    <!-- Tabel Peserta -->
    <div class="table-responsive bg-white shadow rounded-lg" 
         style="background:white; border-radius:8px; box-shadow:0 1px 3px rgba(0,0,0,0.1);">

        <table class="table table-bordered" style="width:100%; border-collapse:collapse;">
            <thead>
                <tr style="background:#0d9488; color:white;">
                    <th style="padding:8px;">No</th>
                    <th style="padding:8px;">No Peserta</th>
                    <th style="padding:8px;">Nama Peserta</th>
                    <th style="padding:8px;">Mitra</th>
                    <th class="text-center" style="padding:8px;">Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($peserta as $index => $p)
                    <tr onmouseover="this.style.background='#f9fafb'"
                        onmouseout="this.style.background=''"
                        style="border-bottom:1px solid #e5e7eb;">
                        <td style="padding:8px;">{{ $index + 1 }}</td>
                        <td style="padding:8px;">{{ $p->nopeserta }}</td>
                        <td style="padding:8px;">{{ $p->nama }}</td>
                        <td style="padding:8px;">{{ $p->mitra->nama_um ?? '-' }}</td>
                        <td class="text-center" style="padding:8px;">
                            <a href="{{ url('formpengajuanpensiunadmin/' . $p->idanggota) }}"
                               class="btn text-white text-sm"
                               style="background:#0d9488; padding:4px 12px; border-radius:4px;">
                                Pilih
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center" style="padding:12px; color:#6b7280;">
                            Tidak ada peserta ditemukan
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>
</div>
@endsection

@extends('ADMIN.layouts.main')

@section('title', 'Detail & Edit Manfaat Pensiun')

@section('artikel')
<div class="container bg-white rounded-lg shadow p-5 border">

    <h1 class="text-center mb-4 font-weight-bold" style="color:#0f766e; font-size:28px;">
        Detail & Edit Pemberian Manfaat Pensiun
    </h1>

    <form action="{{ route('cekmanfaat.update', $manfaat->idpensiun) }}" method="POST">
        @csrf
        @method('PUT')

        <!-- Informasi Peserta -->
        <div class="mb-4">

            <div class="form-group row">
                <label class="col-md-3 col-form-label font-weight-bold">No Peserta :</label>
                <div class="col-md-9">
                    <input type="text" name="idanggota"
                        value="{{ $manfaat->peserta->idanggota ?? '' }}" readonly
                        class="form-control bg-light">
                </div>
            </div>

            <div class="form-group row">
                <label class="col-md-3 col-form-label font-weight-bold">Nama :</label>
                <div class="col-md-9">
                    <input type="text" name="nama"
                        value="{{ $manfaat->peserta->nama ?? '' }}" readonly
                        class="form-control bg-light">
                </div>
            </div>

            <div class="form-group row">
                <label class="col-md-3 col-form-label font-weight-bold">Alamat :</label>
                <div class="col-md-9">
                    <input type="text" name="alamat"
                        value="{{ $manfaat->peserta->alamatterakhir ?? '' }}" readonly
                        class="form-control bg-light">
                </div>
            </div>

        </div>

        <hr>

        <!-- Data Manfaat -->
        <div class="mb-4">

            <div class="form-group row">
                <label class="col-md-3 col-form-label font-weight-bold">Jenis Manfaat :</label>
                <div class="col-md-9">
                    <select name="statusmanfaat" class="form-control bg-light">
                        <option value="">-- Pilih Jenis Manfaat --</option>
                        <option value="NORMAL" {{ $manfaat->statusmanfaat == 'NORMAL' ? 'selected' : '' }}>NORMAL</option>
                        <option value="SEKALIGUS" {{ $manfaat->statusmanfaat == 'SEKALIGUS' ? 'selected' : '' }}>SEKALIGUS</option>
                        <option value="80PCT" {{ $manfaat->statusmanfaat == '80PCT' ? 'selected' : '' }}>80PCT</option>
                        <option value="20PCT" {{ $manfaat->statusmanfaat == '20PCT' ? 'selected' : '' }}>20PCT</option>
                    </select>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-md-3 col-form-label font-weight-bold">Jumlah Manfaat Pensiun (Rp) :</label>
                <div class="col-md-9">
                    <input type="text" name="mpakhir"
                        value="{{ number_format($manfaat->mpakhir ?? 0, 0, ',', '.') }}"
                        class="form-control bg-light">
                </div>
            </div>

            <div class="form-group row">
                <label class="col-md-3 col-form-label font-weight-bold">Bulan Setor :</label>
                <div class="col-md-9">
                    <select name="bln_setor" class="form-control bg-light">
                        <option value="">-- Pilih Bulan --</option>
                        @php
                            $bulan = [
                                1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',
                                7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'
                            ];
                        @endphp
                        @foreach($bulan as $num => $nama)
                            <option value="{{ $num }}" {{ $manfaat->bln_setor == $num ? 'selected' : '' }}>
                                {{ $nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-md-3 col-form-label font-weight-bold">Tahun Setor :</label>
                <div class="col-md-9">
                    <input type="text" name="thn_setor"
                        value="{{ $manfaat->thn_setor ?? date('Y') }}"
                        class="form-control bg-light"
                        placeholder="Masukkan tahun setor (misal: 2025)">
                </div>
            </div>

            <div class="form-group row">
                <label class="col-md-3 col-form-label font-weight-bold">Tanggal Beri Manfaat :</label>
                <div class="col-md-9">
                    <input type="date" name="tglberimanfaat"
                        value="{{ isset($manfaat->tglberimanfaat) ? \Carbon\Carbon::parse($manfaat->tglberimanfaat)->format('Y-m-d') : '' }}"
                        class="form-control bg-light">
                </div>
            </div>

            <div class="form-group row">
                <label class="col-md-3 col-form-label font-weight-bold">Manfaat Untuk :</label>
                <div class="col-md-9">
                    <input type="number" name="manfaat_untuk"
                        value="{{ $manfaat->manfaat_untuk ?? 0 }}"
                        class="form-control bg-light">
                </div>
            </div>

            <div class="form-group row">
                <label class="col-md-3 col-form-label font-weight-bold">Keterangan :</label>
                <div class="col-md-9">
                    <textarea name="keterangan" rows="4" class="form-control bg-light"
                        placeholder="Tambahkan catatan atau keterangan tambahan di sini...">{{ $manfaat->keterangan ?? '' }}</textarea>
                </div>
            </div>

        </div>

        <!-- Tombol Simpan -->
        <div class="text-right">
            <button type="submit" class="btn btn-success px-4 py-2">
                Simpan
            </button>
        </div>

    </form>
</div>
@endsection

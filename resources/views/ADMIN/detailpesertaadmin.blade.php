@extends('ADMIN.layouts.main')

@section('title', 'Daftar Peserta')

@section('artikel')

<main class="flex-1 p-4">

    <!-- Container -->
    <div class="container mt-4">

        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">Peserta</li>
                <li class="breadcrumb-item">Lihat Detail</li>
                <li class="breadcrumb-item active text-info" aria-current="page">Detail</li>
            </ol>
        </nav>

        <!-- Judul -->
        <h1 class="text-center mb-4 fw-bold">Detail Peserta</h1>

        <!-- Tabs -->
        <div class="d-flex justify-content-center mb-4">
            <a href="{{ url('/detailpesertaadmin/' . $peserta->idanggota) }}"
                class="btn btn-secondary">Detail</a>

            <a href="{{ url('/tanggunganpesertaadmin/' . $peserta->idanggota) }}"
                class="btn btn-info text-white mr-2">Tanggungan</a>

            <a href="{{ url('/ahliwarispesertaadmin/' . $peserta->idanggota) }}"
                class="btn btn-info text-white mr-2">Ahli Waris</a>
        </div>

        <!-- FORM DETAIL -->
        <div class="card shadow-sm mx-auto" style="max-width: 750px;">
            <div class="card-body">

                <form>

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Nomor Peserta</label>
                            <input class="form-control" value="{{ $peserta->nopeserta }}" readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Nama Peserta</label>
                            <input class="form-control" value="{{ $peserta->nama }}" readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Tempat Lahir</label>
                            <input class="form-control" value="{{ $peserta->tempatlahir }}" readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">No KTP/Passport</label>
                            <input class="form-control" value="{{ $peserta->id_num }}" readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Jenis Kelamin</label>
                            <input class="form-control" value="{{ $peserta->jeniskelamin }}" readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Tanggal Lahir</label>
                            <input class="form-control" 
                                value="{{ \Carbon\Carbon::parse($peserta->tgllahir)->format('d-m-Y') }}" readonly>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Alamat Lengkap</label>
                            <input class="form-control" value="{{ $peserta->alamatterakhir }}" readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Kelurahan</label>
                            <input class="form-control" value="{{ $peserta->kelurahan }}" readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Kecamatan</label>
                            <input class="form-control" value="{{ $peserta->kecamatan }}" readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Kota/Kabupaten</label>
                            <input class="form-control" value="{{ $peserta->kotakab }}" readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Provinsi</label>
                            <input class="form-control" value="{{ $peserta->provinsi }}" readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Status Nikah</label>
                            <input class="form-control" value="{{ $peserta->statusnikah }}" readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Tanggal Perkawinan</label>
                            <input class="form-control" 
                                   value="{{ \Carbon\Carbon::parse($peserta->tglkawin)->format('d-m-Y') }}" readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Jumlah Anak</label>
                            <input class="form-control" value="{{ $peserta->jumlahanak }}" readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Tanggal Pertama Iuran</label>
                            <input class="form-control" 
                                   value="{{ \Carbon\Carbon::parse($peserta->tmtiuran)->format('d-m-Y') }}" readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Tanggal Disahkan</label>
                            <input class="form-control" 
                                   value="{{ \Carbon\Carbon::parse($peserta->tglsahpeserta)->format('d-m-Y') }}" readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Status Kartu</label>
                            <input class="form-control" value="{{ $peserta->statuspeserta }}" readonly>
                        </div>

                    </div>

                    <!-- Tombol -->
                    <div class="d-flex justify-content-between mt-4">
                        <a href="/daftarpesertaadmin" class="btn btn-secondary">Kembali</a>

                        <a href="{{ route('peserta.cetakKartu', $peserta->idanggota) }}" 
                           class="btn text-white" style="background:#0d9488">
                            Cetak Kartu Peserta
                        </a>
                    </div>

                </form>

            </div>
        </div>

    </div>

</main>

@endsection

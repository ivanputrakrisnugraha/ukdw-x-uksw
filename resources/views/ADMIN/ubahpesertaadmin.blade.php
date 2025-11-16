@extends('ADMIN.layouts.main')

@section('title', 'Ubah Peserta')

@section('breadcrumb')
    <p class="text-muted text-sm">
        Home / Peserta / <span class="text-primary">Ubah Peserta</span>
    </p>
@endsection

@section('artikel')

<div class="card shadow-sm p-4">

    <h1 class="text-center mb-4">Ubah Peserta</h1>

    <form action="{{ route('peserta.update', $peserta->idanggota) }}" method="POST">
        @csrf

        {{-- ================= IDENTITAS ================= --}}
        <h4 class="mb-3">Identitas</h4>

        <div class="row g-3 mb-4">

            <div class="col-md-4">
                <label class="form-label">Nomor Peserta</label>
                <input type="text" name="nopeserta" value="{{ $peserta->nopeserta }}" class="form-control">
            </div>

            <div class="col-md-4">
                <label class="form-label">No KTP/Passport</label>
                <input type="text" name="id_num" value="{{ $peserta->id_num }}" class="form-control">
            </div>

            <div class="col-md-4">
                <label class="form-label">Nama Peserta</label>
                <input type="text" name="nama" value="{{ $peserta->nama }}" class="form-control">
            </div>

            <div class="col-md-4">
                <label class="form-label">Tempat Lahir</label>
                <input type="text" name="tempatlahir" value="{{ $peserta->tempatlahir }}" class="form-control">
            </div>

            <div class="col-md-4">
                <label class="form-label">Jenis Kelamin</label>
                <div class="d-flex gap-3 mt-1">
                    <div class="form-check">
                        <input type="radio" class="form-check-input" name="jeniskelamin" value="Pria"
                            {{ $peserta->jeniskelamin == 'Pria' ? 'checked' : '' }}>
                        <label class="form-check-label">Pria</label>
                    </div>

                    <div class="form-check">
                        <input type="radio" class="form-check-input" name="jeniskelamin" value="Wanita"
                            {{ $peserta->jeniskelamin == 'Wanita' ? 'checked' : '' }}>
                        <label class="form-check-label">Wanita</label>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <label class="form-label">Tanggal Lahir</label>
                <input type="date" name="tgllahir"
                    value="{{ old('tgllahir', $peserta->tgllahir ? \Carbon\Carbon::parse($peserta->tgllahir)->format('Y-m-d') : '') }}"
                    class="form-control">
            </div>

        </div>

        {{-- ================= ALAMAT ================= --}}
        <h4 class="mb-3">Alamat</h4>

        <textarea name="alamatterakhir" class="form-control mb-4" rows="3">{{ $peserta->alamatterakhir }}</textarea>

        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <label class="form-label">Kelurahan</label>
                <input type="text" name="kelurahan" value="{{ $peserta->kelurahan }}" class="form-control">
            </div>

            <div class="col-md-3">
                <label class="form-label">Kecamatan</label>
                <input type="text" name="kecamatan" value="{{ $peserta->kecamatan }}" class="form-control">
            </div>

            <div class="col-md-3">
                <label class="form-label">Kota/Kabupaten</label>
                <input type="text" name="kotakab" value="{{ $peserta->kotakab }}" class="form-control">
            </div>

            <div class="col-md-3">
                <label class="form-label">Provinsi</label>
                <input type="text" name="provinsi" value="{{ $peserta->provinsi }}" class="form-control">
            </div>
        </div>


        {{-- ================= PEKERJAAN ================= --}}
        <h4 class="mb-3">Pekerjaan</h4>

        <div class="row g-3 mb-4">

            <div class="col-md-6">
                <label class="form-label">Pilih Unit Mitra</label>
                <select name="idunit" id="idunit" class="form-select">
                    <option value="">-- Pilih Unit Mitra --</option>
                    @foreach($unitmitra as $unit)
                        <option value="{{ $unit->idunit }}" {{ $peserta->idunit == $unit->idunit ? 'selected' : '' }}>
                            {{ $unit->idunit }} - {{ $unit->nama_um }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">Mitra Pemberi Kerja</label>
                <select name="idmitra" id="idmitra" class="form-select">
                    <option value="">-- Pilih Mitra Pemberi Kerja --</option>
                    @foreach($mitra as $m)
                        <option value="{{ $m->idmitra }}" data-idunit="{{ $m->idunit }}"
                            {{ $peserta->idmitra == $m->idmitra ? 'selected' : '' }}>
                            {{ $m->idmitra }} - {{ $m->nama_um }}
                        </option>
                    @endforeach
                </select>
            </div>

        </div>

        {{-- JS FILTER DROPDOWN --}}
        <script>
            document.addEventListener('DOMContentLoaded', () => {

                const unitSelect = document.getElementById('idunit');
                const mitraSelect = document.getElementById('idmitra');
                const allMitraOptions = Array.from(mitraSelect.options).slice(1).map(o => o.cloneNode(true));
                const selectedOld = "{{ $peserta->idmitra }}";

                function filterMitra() {
                    const selectedUnit = unitSelect.value;

                    mitraSelect.innerHTML = `<option value="">-- Pilih Mitra Pemberi Kerja --</option>`;

                    const filtered = selectedUnit
                        ? allMitraOptions.filter(opt => opt.dataset.idunit === selectedUnit)
                        : allMitraOptions;

                    filtered.forEach(opt => mitraSelect.appendChild(opt));

                    if (filtered.some(opt => opt.value === selectedOld)) {
                        mitraSelect.value = selectedOld;
                    }
                }

                filterMitra();
                unitSelect.addEventListener('change', filterMitra);
            });
        </script>


        {{-- ================= KELUARGA ================= --}}
        <h4 class="mb-3">Data Keluarga</h4>

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <label class="form-label">Status Nikah</label>
                <select name="statusnikah" class="form-select">
                    <option value="">-- Pilih Status --</option>
                    <option value="Sudah Nikah" {{ $peserta->statusnikah == 'Sudah Nikah' ? 'selected' : '' }}>Kawin</option>
                    <option value="Belum Nikah" {{ $peserta->statusnikah == 'Belum Nikah' ? 'selected' : '' }}>Tidak Kawin</option>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">Tanggal Pernikahan</label>
                <input type="date" name="tglkawin"
                    value="{{ old('tglkawin', $peserta->tglkawin ? \Carbon\Carbon::parse($peserta->tglkawin)->format('Y-m-d') : '') }}"
                    class="form-control">
            </div>

            <div class="col-md-4">
                <label class="form-label">Jumlah Anak</label>
                <input type="number" name="jumlahanak" value="{{ $peserta->jumlahanak }}" class="form-control">
            </div>
        </div>


        {{-- ================= KEANGGOTAAN ================= --}}
        <h4 class="mb-3">Keanggotaan</h4>

        <div class="row g-3 mb-4">

            <div class="col-md-4">
                <label class="form-label">Tanggal Pertama Iuran</label>
                <input type="date" name="tmtiuran"
                    value="{{ old('tmtiuran', $peserta->tmtiuran ? \Carbon\Carbon::parse($peserta->tmtiuran)->format('Y-m-d') : '') }}"
                    class="form-control">
            </div>

            <div class="col-md-4">
                <label class="form-label">Tanggal Disahkan</label>
                <input type="date" name="tglsahpeserta"
                    value="{{ old('tglsahpeserta', $peserta->tglsahpeserta ? \Carbon\Carbon::parse($peserta->tglsahpeserta)->format('Y-m-d') : '') }}"
                    class="form-control">
            </div>

            <div class="col-md-4">
                <label class="form-label">Status Kartu</label>
                <select name="statuspeserta" class="form-select">
                    <option value="">-- Pilih Status --</option>

                    <option value="1" {{ $peserta->statuspeserta == 1 ? 'selected' : '' }}>Sudah Tercetak</option>
                    <option value="0" {{ $peserta->statuspeserta == 0 ? 'selected' : '' }}>Belum Tercetak</option>
                </select>
            </div>

        </div>


        {{-- BUTTON --}}
        <div class="d-flex justify-content-between mt-4">
            <a href="/daftarpesertaadmin" class="btn btn-secondary">Kembali</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>

    </form>
</div>

@endsection

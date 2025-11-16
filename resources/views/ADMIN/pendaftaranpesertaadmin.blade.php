@extends('ADMIN.layouts.main')

@section('title', 'Pendaftaran Peserta')

@section('breadcrumb')
<p class="text-muted" style="font-size: 14px;">
    Peserta > <span style="color:#2994A4;">Pendaftaran Peserta</span>
</p>
@endsection

@section('artikel')

<h3 class="text-center mb-4">Pendaftaran Peserta</h3>

<div class="card shadow-sm p-4">

    <form action="{{ route('peserta.store') }}" method="POST">
        @csrf

        {{-- IDENTITAS --}}
        <h5 class="mb-3">Identitas Peserta</h5>
        <div class="form-row">

            <div class="form-group col-md-6">
                <label>Nomor Peserta <span class="text-danger">*</span></label>
                <input name="nopeserta" value="{{ old('nopeserta') }}"
                       class="form-control @error('nopeserta') is-invalid @enderror" required>
                @error('nopeserta') <div class="invalid-feedback">Wajib diisi.</div> @enderror
            </div>

            <div class="form-group col-md-6">
                <label>No KTP/Passport <span class="text-danger">*</span></label>
                <input name="id_num" value="{{ old('id_num') }}"
                       class="form-control @error('id_num') is-invalid @enderror" required>
                @error('id_num') <div class="invalid-feedback">Wajib diisi.</div> @enderror
            </div>

            <div class="form-group col-md-6">
                <label>Nama Peserta <span class="text-danger">*</span></label>
                <input name="nama" value="{{ old('nama') }}"
                       class="form-control @error('nama') is-invalid @enderror" required>
                @error('nama') <div class="invalid-feedback">Wajib diisi.</div> @enderror
            </div>

            <div class="form-group col-md-6">
                <label>Jenis Kelamin <span class="text-danger">*</span></label>
                <div class="mt-2">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio"
                               name="jeniskelamin" value="Pria"
                               {{ old('jeniskelamin') == 'Pria' ? 'checked' : '' }}>
                        <label class="form-check-label">Pria</label>
                    </div>

                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio"
                               name="jeniskelamin" value="Wanita"
                               {{ old('jeniskelamin') == 'Wanita' ? 'checked' : '' }}>
                        <label class="form-check-label">Wanita</label>
                    </div>
                </div>
                @error('jeniskelamin') <div class="text-danger small">Wajib diisi.</div> @enderror
            </div>

            <div class="form-group col-md-6">
                <label>Tempat Lahir <span class="text-danger">*</span></label>
                <input name="tempatlahir" value="{{ old('tempatlahir') }}"
                       class="form-control @error('tempatlahir') is-invalid @enderror" required>
                @error('tempatlahir') <div class="invalid-feedback">Wajib diisi.</div> @enderror
            </div>

            <div class="form-group col-md-6">
                <label>Tanggal Lahir <span class="text-danger">*</span></label>
                <input type="date" name="tgllahir" value="{{ old('tgllahir') }}"
                       class="form-control @error('tgllahir') is-invalid @enderror" required>
                @error('tgllahir') <div class="invalid-feedback">Wajib diisi.</div> @enderror
            </div>

            <div class="form-group col-md-12">
                <label>Alamat Lengkap <span class="text-danger">*</span></label>
                <input name="alamatterakhir" value="{{ old('alamatterakhir') }}"
                       class="form-control @error('alamatterakhir') is-invalid @enderror" required>
                @error('alamatterakhir') <div class="invalid-feedback">Wajib diisi.</div> @enderror
            </div>

            <div class="form-group col-md-6">
                <label>Kecamatan</label>
                <input name="kecamatan" class="form-control">
            </div>

            <div class="form-group col-md-6">
                <label>Kelurahan</label>
                <input name="kelurahan" class="form-control">
            </div>

            <div class="form-group col-md-6">
                <label>Kota/Kabupaten</label>
                <input name="kotakab" class="form-control">
            </div>

            <div class="form-group col-md-6">
                <label>Provinsi</label>
                <input name="provinsi" class="form-control">
            </div>

        </div>


        {{-- PEKERJAAN --}}
        <hr>
        <h5 class="mb-3">Pekerjaan</h5>

        <div class="form-group">
            <label>Tanggal Mulai Kerja (TMT Kerja)</label>
            <input type="date" name="tmtkeja" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Pilih Unit Mitra</label>
            <select id="idunit" name="idunit" class="form-control">
                <option value="">-- Pilih Unit Mitra --</option>
                @foreach($unitmitra as $unit)
                    <option value="{{ $unit->idunit }}">{{ $unit->idunit }} - {{ $unit->nama_um }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Pilih Mitra</label>
            <select id="idmitra_select" class="form-control" disabled>
                <option value="">-- Pilih Mitra --</option>
            </select>
        </div>

        <input type="hidden" name="idmitra" id="idmitra">
        <input type="hidden" name="namamitra" id="namamitra">

        <script>
            document.getElementById('idunit').addEventListener('change', function () {
                const idunit = this.value;
                const mitraSelect = document.getElementById('idmitra_select');

                mitraSelect.innerHTML = '<option value="">-- Pilih Mitra --</option>';
                mitraSelect.disabled = true;

                if (idunit) {
                    fetch(`/get-mitra/${idunit}`)
                        .then(res => res.json())
                        .then(data => {
                            data.forEach(mitra => {
                                mitraSelect.innerHTML += `<option value="${mitra.idmitra}">${mitra.idmitra} - ${mitra.nama_um}</option>`;
                            });
                            mitraSelect.disabled = false;
                        });
                }
            });

            document.getElementById('idmitra_select').addEventListener('change', function () {
                document.getElementById('idmitra').value = this.value;
                document.getElementById('namamitra').value = this.options[this.selectedIndex].text;
            });
        </script>

        <div class="form-group">
            <label>Pekerjaan</label>
            <input name="pekerjaanakhir" class="form-control">
        </div>


        {{-- KELUARGA --}}
        <hr>
        <h5 class="mb-3">Keluarga</h5>

        <div class="form-row">

            <div class="form-group col-md-6">
                <label>Status Nikah</label>
                <select name="statusnikah" class="form-control" required>
                    <option value="">-- Pilih Status --</option>
                    <option value="Kawin">Kawin</option>
                    <option value="Tidak Kawin">Tidak Kawin</option>
                </select>
            </div>

            <div class="form-group col-md-6">
                <label>Tanggal Perkawinan</label>
                <input type="date" name="tglkawin" class="form-control">
            </div>

            <div class="form-group col-md-12">
                <label>Jumlah Anak</label>
                <input type="number" name="jumlahanak" class="form-control">
            </div>

        </div>


        {{-- KEANGGOTAAN --}}
        <hr>
        <h5 class="mb-3">Keanggotaan</h5>

        <div class="form-row">

            <div class="form-group col-md-6">
                <label>Tanggal Pertama Iuran</label>
                <input type="date" name="tmtiuran" class="form-control">
            </div>

            <div class="form-group col-md-6">
                <label>Tanggal Disahkan Sebagai Peserta</label>
                <input type="date" name="tglsahpeserta" class="form-control">
            </div>

            <div class="form-group col-md-12">
                <label>Status Kartu</label>
                <select name="statuspeserta" class="form-control">
                    <option value="">-- Pilih Status Kartu --</option>
                    <option value="Belum">Belum</option>
                    <option value="Sudah">Sudah</option>
                </select>
            </div>

        </div>


        {{-- BUTTON --}}
        <div class="mt-4 d-flex gap-2">
            <a href="/daftarpesertaadmin" class="btn btn-secondary mr-2">Kembali</a>
            <button type="submit" class="btn btn-primary">Submit</button>
        </div>

    </form>
</div>

@endsection

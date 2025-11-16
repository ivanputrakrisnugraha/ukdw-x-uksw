@extends('ADMIN.layouts.main')

@section('title', 'Nilai Aktuaria')

@section('artikel')

<!-- Content -->
<main class="flex-1 bg-white p-6 overflow-auto">

  <h1 class="h3 font-weight-bold mb-3">DATA NILAI AKTUARIA</h1>

  <!-- Tombol Tambah Nilai Aktuaria -->
  <div class="mb-4">
    <a href="{{ route('nilaiaktuaria.create', ['idunit' => $mitra->idunit]) }}"
       class="btn btn-info d-inline-flex align-items-center">
       ➕ <span class="ml-2">Tambah Nilai Aktuaria</span>
    </a>
  </div>

  <!-- Search -->
  <div class="form-inline mb-3">
      <input type="text" class="form-control mr-2 flex-fill"
             placeholder="Masukkan data peserta yang ingin dicari">
      <button class="btn btn-light" title="Filter">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
            stroke-width="1.5" stroke="currentColor" width="22" height="22" class="text-info">
              <path stroke-linecap="round" stroke-linejoin="round"
                d="M3 4.5h18M6 9.75h12M9 15h6m-3 4.5v-4.5" />
          </svg>
      </button>
  </div>

  <!-- Table -->
  <div class="table-responsive bg-white shadow rounded p-2">
    <table class="table table-bordered table-hover text-center mb-0">
      <thead class="bg-info text-white">
        <tr>
          <th>No</th>
          <th>Tahun</th>
          <th>Nama Mitra</th>
          <th>Ip</th>
          <th>Ipk</th>
          <th>Nilai Tambah</th>
          <th>Action</th>
        </tr>
      </thead>

      <tbody>
        @forelse ($nilaiAktuarias as $index => $item)
        <tr>
          <td>{{ $index + 1 }}</td>
          <td>{{ $item->thnaktuaria }}</td>
          <td>{{ $mitra->nama_um ?? 'Tidak Diketahui' }}</td>
          <td>{{ $item->ip }}</td>
          <td>{{ $item->ipk }}</td>
          <td>{{ $item->nilaitambahan ?? '-' }}</td>

          <td>
            <div class="d-flex justify-content-center">

              <!-- Tombol Edit -->
              <a href="{{ route('nilaiaktuaria.edit', $item->idaktuaria) }}"
                 class="btn btn-success btn-sm mr-2">
                ✏️ Edit
              </a>

              <!-- Tombol Delete -->
              <form action="{{ route('nilaiaktuaria.destroy', $item->idaktuaria) }}"
                    method="POST"
                    onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-sm">
                    🗑️ Hapus
                  </button>
              </form>

            </div>
          </td>

        </tr>

        @empty
        <tr>
          <td colspan="7" class="text-muted" style="height:80px;">
            Belum ada data tersedia
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>

</main>

@endsection

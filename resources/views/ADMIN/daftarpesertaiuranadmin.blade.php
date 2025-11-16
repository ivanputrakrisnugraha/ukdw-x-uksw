@extends('ADMIN.layouts.main')

@section('title', 'Daftar Peserta')

@section('artikel')
    <!-- Konten -->
    <main class="flex-1 p-6 bg-gray-100 overflow-y-auto" style="background:#f3f4f6; padding:24px;">
      <div class="bg-white rounded-lg shadow p-6" style="background:white; border-radius:8px; padding:24px; box-shadow:0 1px 3px rgba(0,0,0,0.1);">
        <h2 class="text-2xl font-bold mb-4" style="font-size:24px; font-weight:700; margin-bottom:16px;">
          Daftar Peserta Mitra: {{ $mitra->nama_um }}
        </h2>

        <input type="text" placeholder="Silahkan Cari Nama/Kode"
               class="form-control mb-4" style="padding:8px; margin-bottom:24px;">

        <table class="table table-bordered mb-4" style="width:100%; border-collapse:collapse; box-shadow:0 1px 3px rgba(0,0,0,0.1);">
          <thead>
            <tr style="background:#0f766e; color:white;">
              <th class="border px-4 py-2" style="border:1px solid #ddd; padding:8px;">No</th>
              <th class="border px-4 py-2" style="border:1px solid #ddd; padding:8px;">No Peserta</th>
              <th class="border px-4 py-2" style="border:1px solid #ddd; padding:8px;">Nama</th>
              <th class="border px-4 py-2" style="border:1px solid #ddd; padding:8px;">Action</th>
            </tr>
          </thead>

          <tbody x-data="{ openId: null }">
            @foreach ($peserta as $index => $p)
              <tr @click="openId = (openId === {{ $p->idanggota }} ? null : {{ $p->idanggota }})"
                  style="cursor:pointer;" class="hover-bg" 
                  onmouseover="this.style.background='#e5e7eb'" 
                  onmouseout="this.style.background=''">
                <td class="border text-center" style="border:1px solid #ddd; padding:8px;">{{ $index + 1 }}</td>
                <td class="border" style="border:1px solid #ddd; padding:8px;">{{ $p->nopeserta }}</td>
                <td class="border" style="border:1px solid #ddd; padding:8px;">{{ $p->nama }}</td>
                <td class="border text-center" style="border:1px solid #ddd; padding:8px;">
                  <span x-text="openId === {{ $p->idanggota }} ? '▾' : 'Detail'" style="font-weight:bold;"></span>
                </td>
              </tr>

              <tr x-show="openId === {{ $p->idanggota }}" x-cloak style="background:#f9fafb;">
                <td colspan="4" style="padding:16px;">
                  <table class="table table-bordered text-sm" style="width:100%; border-collapse:collapse; font-size:14px; box-shadow:inset 0 1px 3px rgba(0,0,0,0.1);">
                    <tr>
                      <td class="border font-bold" style="width:33%; border:1px solid #ddd; padding:8px;">Nama</td>
                      <td class="border" style="border:1px solid #ddd; padding:8px;">{{ $p->nama }}</td>
                    </tr>
                    <tr>
                      <td class="border font-bold" style="border:1px solid #ddd; padding:8px;">Tanggal Lahir</td>
                      <td class="border" style="border:1px solid #ddd; padding:8px;">{{ $p->tgllahir?->format('d-m-Y') }}</td>
                    </tr>
                    <tr>
                      <td class="border font-bold" style="border:1px solid #ddd; padding:8px;">Alamat</td>
                      <td class="border" style="border:1px solid #ddd; padding:8px;">{{ $p->alamatterakhir }}</td>
                    </tr>
                    <tr>
                      <td class="border font-bold" style="border:1px solid #ddd; padding:8px;">Aksi</td>
                      <td class="border" style="border:1px solid #ddd; padding:8px;">
                        <div class="d-flex" style="display:flex; gap:8px;">
                          <a href="{{ route('admin.catatiuran', ['idanggota' => $p->idanggota, 'idunit' => $p->idunit]) }}" 
                             class="btn text-white"
                             style="background:#3b82f6; padding:4px 12px; border-radius:4px;">
                             Catat
                          </a>

                          <a href="{{ route('admin.editiuranpeserta', ['idanggota' => $p->idanggota]) }}" 
                             class="btn text-white"
                             style="background:#f59e0b; padding:4px 12px; border-radius:4px;">
                             Edit
                          </a>

                          <form action="{{ route('peserta.destroy', $p->idanggota) }}" method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn text-white"
                                    style="background:#dc2626; padding:4px 12px; border-radius:4px;">
                              Hapus
                            </button>
                          </form>
                        </div>
                      </td>
                    </tr>
                  </table>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </main>
  </div>
</body>
@endsection

<div class="row">
    @forelse ($data_buku as $buku)
        <div class="col-6 col-md-4 col-lg-3 mb-4">
            <div class="card h-100 shadow-sm">

                @if ($buku->cover)
                    <img src="{{ asset('storage/' . $buku->cover) }}"
                         class="card-img-top"
                         style="aspect-ratio: 2 / 3; object-fit: cover; width: 100%;"
                         alt="Cover {{ $buku->judul }}">
                @else
                    <div class="bg-secondary bg-opacity-25 text-muted d-flex align-items-center justify-content-center text-center"
                         style="aspect-ratio: 2 / 3;">
                        Tidak ada cover
                    </div>
                @endif

                <div class="card-body">
                    @if ($buku->kategori)
                        <span class="badge bg-primary mb-2">{{ $buku->kategori }}</span>
                    @endif
                    <h6 class="card-title">{{ $buku->judul }}</h6>
                    <p class="card-text text-muted small mb-1">{{ $buku->penulis }}</p>
                    <p class="card-text small text-muted mb-2">Terbit: {{ $buku->tgl_terbit->format('d/m/Y') }}</p>
                    <p class="card-text fw-bold mb-0">{{ "Rp. ".number_format($buku->harga, 0, ',', '.') }}</p>
                </div>

                @if (Auth::user()->level == 'admin')
                    <div class="card-footer bg-white d-flex gap-2">
                        <a href="{{ route('buku.edit', $buku->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('buku.destroy', $buku->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger"
                                    onclick="return confirm('Yakin mau di hapus?')">Hapus</button>
                        </form>
                    </div>
                @endif

            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-light text-center text-muted">Belum ada data buku</div>
        </div>
    @endforelse
</div>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>{{ $data_buku->links() }}</div>
    <div class="text-end">
        <div><strong>Jumlah Buku: {{ $jumlah_buku }}</strong></div>
        @isset($total_harga)
            <div>Total Harga: Rp. {{ number_format($total_harga, 0, ',', '.') }}</div>
        @endisset
    </div>
</div>
@php $buku = $buku ?? new \App\Models\Buku; @endphp

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-header bg-white"><h5 class="mb-0">{{ $judul_halaman }}</h5></div>
            <div class="card-body">

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="post" action="{{ $action }}" enctype="multipart/form-data">
                    @csrf
                    @if ($method !== 'POST') @method($method) @endif

                    <div class="mb-3">
                        <label class="form-label">Judul</label>
                        <input type="text" name="judul" class="form-control" value="{{ old('judul', $buku->judul) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Penulis</label>
                        <input type="text" name="penulis" class="form-control" value="{{ old('penulis', $buku->penulis) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="kategori" class="form-select">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach (\App\Models\Buku::KATEGORI as $k)
                                <option value="{{ $k }}" {{ old('kategori', $buku->kategori) == $k ? 'selected' : '' }}>{{ $k }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Harga</label>
                        <input type="text" name="harga" class="form-control" value="{{ old('harga', $buku->harga) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal Terbit</label>
                        <input type="text" id="tgl_terbit" name="tgl_terbit" class="form-control"
                               placeholder="yyyy/mm/dd" autocomplete="off"
                               value="{{ old('tgl_terbit', optional($buku->tgl_terbit)->format('Y/m/d')) }}">
                        <div id="kalender"></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Cover Buku</label>
                        @if ($buku->cover)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $buku->cover) }}" width="100" class="rounded">
                            </div>
                        @endif
                        <input type="file" name="cover" class="form-control">
                        <small class="text-muted">
                            {{ $buku->exists ? 'Kosongkan jika tidak ingin mengganti cover.' : 'jpg/png, maksimal 2 MB (opsional)' }}
                        </small>
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('buku.index') }}" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>
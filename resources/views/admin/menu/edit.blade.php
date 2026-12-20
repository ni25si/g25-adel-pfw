<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Laperin - Edit Menu</title>
    <link rel="icon" type="image/png" href="{{ asset('assets-guest/img/laperin.png') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="stylesheet" href="{{ asset('assets-admin/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets-admin/css/style.css') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white p-4">

    <div class="container" style="max-width: 650px;">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="text-white mb-0 fw-bold">Edit Data Menu</h3>
            <a href="{{ route('menu.index') }}" class="btn btn-outline-warning"><i class="fas fa-arrow-left me-1"></i> Kembali</a>
        </div>

        <!-- Kartu Form Warna Gelap Theme Laperin -->
        <div class="card text-white border-0 shadow p-4" style="background-color: #262f3d !important; border-radius: 12px;">
            <form action="{{ route('menu.update', $menu->id_menu) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label text-white fw-semibold">Nama Menu</label>
                    <input type="text" name="nama_menu" class="form-control bg-dark text-white border-secondary @error('nama_menu') is-invalid @enderror" value="{{ old('nama_menu', $menu->nama_menu) }}">
                    @error('nama_menu')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label text-white fw-semibold">Kategori</label>
                    <select name="kategori_id" class="form-select bg-dark text-white border-secondary @error('kategori_id') is-invalid @enderror">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $kat)
                            <option value="{{ $kat->id }}" {{ old('kategori_id', $menu->kategori_id) == $kat->id ? 'selected' : '' }}>
                                {{ $kat->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                    @error('kategori_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-white fw-semibold">Harga (Rp)</label>
                        <input type="number" name="harga" class="form-control bg-dark text-white border-secondary @error('harga') is-invalid @enderror" value="{{ old('harga', $menu->harga) }}">
                        @error('harga')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-white fw-semibold">Stok</label>
                        <input type="number" name="stok" class="form-control bg-dark text-white border-secondary @error('stok') is-invalid @enderror" value="{{ old('stok', $menu->stok) }}">
                        @error('stok')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label text-white fw-semibold">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control bg-dark text-white border-secondary @error('deskripsi') is-invalid @enderror" rows="3">{{ old('deskripsi', $menu->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Preview Gambar Saat Ini -->
                <div class="mb-3">
                    <label class="form-label text-white fw-semibold">Gambar Saat Ini</label>
                    @if($menu->images->count() > 0)
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($menu->images as $img)
                                <img src="{{ asset('storage/' . $img->image_path) }}" alt="{{ $menu->nama_menu }}" class="rounded border border-secondary" style="width: 90px; height: 90px; object-fit: cover;">
                            @endforeach
                        </div>
                    @else
                        <p class="text-white-50 mb-0 small">Belum ada gambar untuk menu ini.</p>
                    @endif
                </div>

                <!-- Upload Tambahan Gambar -->
                <div class="mb-3">
                    <label class="form-label text-white fw-semibold">Tambah Gambar Baru (Bisa pilih lebih dari 1)</label>
                    <input type="file" name="images[]" class="form-control bg-dark text-white border-secondary @error('images') is-invalid @enderror @error('images.*') is-invalid @enderror" accept="image/*" multiple>
                    <small class="text-white-50">Kosongkan jika tidak ingin menambah gambar. Format: jpg, jpeg, png, webp. Maksimal 2MB per file.</small>
                    @error('images')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    @error('images.*')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary text-white w-100 fw-bold py-2 mt-2">
                    <i class="fas fa-sync-alt me-1"></i> Perbarui Menu
                </button>
            </form>
        </div>
    </div>

</body>
</html>
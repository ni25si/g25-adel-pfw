<div class="col-md-4 mb-4">
    <div class="card h-100 shadow border rounded-3 overflow-hidden">
        <!-- Multiple Gambar Menu (Carousel) -->
        @if($menu->images && $menu->images->count() > 0)
            <div id="carouselMenu{{ $menu->id_menu }}" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    @foreach($menu->images as $index => $img)
                        <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                            <img src="{{ asset('storage/' . $img->image_path) }}"
                                 class="d-block w-100"
                                 alt="{{ $menu->nama_menu }}"
                                 style="height: 200px; object-fit: cover;">
                        </div>
                    @endforeach
                </div>
                @if($menu->images->count() > 1)
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselMenu{{ $menu->id_menu }}" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselMenu{{ $menu->id_menu }}" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                @endif
            </div>
        @else
            <div class="bg-light d-flex align-items-center justify-content-center text-muted" style="height: 200px;">
                <small><i class="fas fa-image me-1"></i> Belum ada gambar</small>
            </div>
        @endif

        <div class="card-body">
            <!-- Badge Nama Kategori dari Relasi Eloquent -->
            <span class="badge bg-warning text-dark mb-2">
                {{ $menu->kategori->nama_kategori ?? 'Umum' }}
            </span>
            <h5 class="card-title fw-bold">{{ $menu->nama_menu }}</h5>
            <p class="card-text text-muted">{{ $menu->deskripsi ?? '' }}</p>
            <div class="d-flex justify-content-between align-items-center mt-3">
                <span class="fw-bold text-success fs-5">
                    Rp {{ number_format($menu->harga ?? 0, 0, ',', '.') }}
                </span>
            </div>
        </div>
    </div>
</div>
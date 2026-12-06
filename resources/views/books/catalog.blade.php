
@extends('books.layout')

@section('title', 'Books | Katalog Buku')

@section('canonical', route('books.catalog'))

@section('content')
    <style>
        body { background: #f8f9fa; color: #212529; }
        .navbar { background: #0d6efd; }
        .eyebrow { color: #0d6efd; }
        .book-card { background: #fff; box-shadow: 0 .125rem .25rem rgba(0, 0, 0, .075); }
        .cover, .empty-cover { background: #e7f1ff; }
        .empty-cover, .muted { color: #6c757d; }
        .btn-primary { background: #0d6efd; border-color: #0d6efd; }
        .btn-primary:hover { background: #0b5ed7; border-color: #0a58ca; }
        footer { border-color: #dee2e6; }
    </style>

    <!-- Header Katalog -->
    <div class="eyebrow mb-3">
        Koleksi Pilihan / Katalog Buku
    </div>

    <div class="d-flex justify-content-between align-items-end mb-5 flex-wrap gap-3">

        <!-- Judul dan Deskripsi -->
        <div>
            <h1 class="page-title">
                Cerita baru, setiap halaman.
            </h1>

            <p class="muted">
                Temukan buku, kenali penulis, dan jelajahi galeri
                di balik setiap judul.
            </p>
        </div>

        <!-- Jumlah Buku -->
        <span class="badge bg-primary p-3">
            {{ $books->total() }} buku
        </span>

    </div>

    <!-- Daftar Buku -->
    <div class="row g-4">

        @forelse($books as $book)

            <div class="col-sm-6 col-lg-3">

                <article class="book-card h-100">

                    <!-- Sampul Buku -->
                    @if($book->cover || $book->foto)

                        <img
                            class="cover"
                            src="{{ asset('storage/'.($book->cover ?: $book->foto)) }}"
                            alt="Sampul {{ $book->judul }}"
                        >

                    @else

                        <div class="empty-cover">
                            Belum ada sampul
                        </div>

                    @endif

                    <!-- Informasi Buku -->
                    <div class="p-3">

                        <!-- Penulis -->
                        <p class="eyebrow">
                            {{ $book->penulis }}
                        </p>

                        <!-- Judul Buku -->
                        <h2 class="h5">
                            {{ $book->judul }}
                        </h2>

                        <!-- Harga dan Tahun Terbit -->
                        <p class="muted small">
                            Rp {{ number_format($book->harga, 0, ',', '.') }}
                            /
                            {{ $book->tgl_terbit->format('Y') }}
                        </p>

                        <!-- Tombol Detail Buku -->
                        <a
                            class="btn btn-primary w-100"
                            href="{{ route('galeri.buku', $book->buku_seo) }}"
                        >
                            Lihat buku & galeri
                        </a>

                    </div>

                </article>

            </div>

        @empty

            <!-- Kondisi Ketika Buku Kosong -->
            <p>Belum ada buku.</p>

        @endforelse

    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $books->links() }}
    </div>

@endsection

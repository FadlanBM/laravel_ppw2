
@extends('books.layout')

@section('title', 'Books | Galeri Foto Buku')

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


    <!-- Header Galeri -->
    <div class="eyebrow mb-3">
        Visual Stories
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">

        <!-- Judul dan Deskripsi -->
        <div>
            <h1 class="page-title">
                Galeri Buku
            </h1>

            <p class="muted">
                Sampul, detail halaman, dan cerita visual koleksi kami.
            </p>
        </div>

        <!-- Tombol Tambah Foto Khusus Admin -->
        @auth
            @if(auth()->user()->level === 'admin')

                <a
                    class="btn btn-primary"
                    href="{{ route('gallery.create') }}"
                >
                    Tambah Foto
                </a>

            @endif
        @endauth

    </div>

    <!-- Daftar Galeri Foto -->
    <div class="row g-4">

        @forelse($photos as $photo)

            <div class="col-md-4">

                <article class="book-card h-100">

                    <!-- Gambar Galeri -->
                    <a
                        href="{{ asset('storage/'.$photo->picture) }}"
                        data-lightbox="books-gallery"
                        data-title="{{ $photo->title }}"
                    >

                        <img
                            class="gallery-image"
                            src="{{ asset('storage/'.$photo->picture) }}"
                            alt="{{ $photo->title }}"
                        >

                    </a>

                    <!-- Informasi Foto -->
                    <div class="p-3">

                        <!-- Judul Buku -->
                        <div class="eyebrow mb-2">
                            {{ $photo->buku->judul }}
                        </div>

                        <!-- Judul Foto -->
                        <h2 class="h5">
                            {{ $photo->title }}
                        </h2>

                        <!-- Deskripsi Foto -->
                        <p class="muted">
                            {{ $photo->description }}
                        </p>

                        <!-- Link Detail Buku -->
                        <a href="{{ route('galeri.buku', $photo->buku->buku_seo) }}">
                            Detail buku
                        </a>

                        <!-- Aksi Khusus Admin -->
                        @auth
                            @if(auth()->user()->level === 'admin')

                                <div class="d-flex gap-2 mt-3">

                                    <!-- Tombol Edit -->
                                    <a
                                        class="btn btn-outline-dark btn-sm"
                                        href="{{ route('gallery.edit', $photo) }}"
                                    >
                                        Edit
                                    </a>

                                    <!-- Form Hapus Foto -->
                                    <form
                                        action="{{ route('gallery.destroy', $photo) }}"
                                        method="post"
                                        onsubmit="return confirm('Hapus foto ini?')"
                                    >

                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>

                                    </form>

                                </div>

                            @endif
                        @endauth

                    </div>

                </article>

            </div>

        @empty

            <!-- Kondisi Ketika Galeri Kosong -->
            <div class="alert alert-light">
                Tidak ada data.
            </div>

        @endforelse

    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $photos->links() }}
    </div>

@endsection

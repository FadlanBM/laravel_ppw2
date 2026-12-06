
@extends('books.layout')

@section('title', $book->judul.' | Books')

@section('description', 'Detail buku '.$book->judul.' karya '.$book->penulis.' dan koleksi galeri foto terkait.')

@section('canonical', route('galeri.buku', $book->buku_seo))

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


    <!-- Breadcrumb -->
    <a href="{{ route('books.catalog') }}" class="muted">
        Katalog / {{ $book->judul }}
    </a>

    <!-- Detail Buku -->
    <div class="row g-5 my-3 align-items-center">

        <!-- Sampul Buku -->
        <div class="col-md-4">

            @if($book->cover || $book->foto)

                <img
                    class="w-100 rounded"
                    style="max-height:400px;object-fit:contain"
                    src="{{ asset('storage/'.($book->cover ?: $book->foto)) }}"
                    alt="Sampul {{ $book->judul }}"
                >

            @else

                <div class="empty-cover rounded">
                    Belum ada sampul
                </div>

            @endif

        </div>

        <!-- Informasi Detail Buku -->
        <div class="col-md-8">

            <div class="eyebrow">
                Detail Buku
            </div>

            <!-- Judul Buku -->
            <h1 class="page-title">
                {{ $book->judul }}
            </h1>

            <!-- Penulis -->
            <p class="fs-5 muted">
                {{ $book->penulis }}
            </p>

            <!-- Tanggal Terbit -->
            <p>
                Terbit {{ $book->tgl_terbit->format('d/m/Y') }}
            </p>

            <!-- Harga Buku -->
            <p class="h4">
                Rp {{ number_format($book->harga, 0, ',', '.') }}
            </p>

            <!-- URL SEO Buku -->
            <code>
                /detail-buku/{{ $book->buku_seo }}
            </code>

        </div>

    </div>

    <!-- Header Galeri Buku -->
    <div class="d-flex justify-content-between align-items-center mt-5 mb-4">

        <h2 style="font-family:Georgia,serif">
            Galeri buku
        </h2>

        <!-- Jumlah Foto -->
        <span>
            {{ $photos->count() }} foto
        </span>

    </div>

    <!-- Daftar Galeri Foto -->
    <div class="row g-4">

        @forelse($photos as $photo)

            <div class="col-md-4">

                <article class="book-card">

                    <!-- Gambar Galeri -->
                    <a
                        href="{{ asset('storage/'.$photo->picture) }}"
                        data-lightbox="book-{{ $book->id }}"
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

                        <!-- Judul Foto -->
                        <h3 class="h5">
                            {{ $photo->title }}
                        </h3>

                        <!-- Deskripsi Foto -->
                        <p class="muted">
                            {{ $photo->description }}
                        </p>

                    </div>

                </article>

            </div>

        @empty

            <!-- Kondisi Ketika Galeri Kosong -->
            <div class="alert alert-light">
                Belum ada galeri foto untuk buku ini.
            </div>

        @endforelse

    </div>

@endsection

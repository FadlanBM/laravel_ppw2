@extends('layout.master')

@section('title', 'Edit Buku - Praktikum Pemrograman Web 2')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-warning text-dark py-3">
                <h4 class="mb-0 fw-bold"><i class="fa-solid fa-pen-to-square me-2"></i>Edit Buku</h4>
            </div>
            <div class="card-body p-4">
                {{-- Pesan Validasi Error (Latihan 4 & Tugas 2) --}}
                @if (count($errors) > 0)
                    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                        <div class="fw-bold mb-2"><i class="fa-solid fa-triangle-exclamation me-2"></i>Terjadi kesalahan pengisian form:</div>
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form action="{{ route('buku.update', $buku->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="judul" class="form-label fw-semibold">Judul Buku</label>
                        <input type="text" name="judul" id="judul" class="form-control @error('judul') is-invalid @enderror" value="{{ old('judul', $buku->judul) }}" placeholder="Masukkan judul buku">
                    </div>

                    <div class="mb-3">
                        <label for="penulis" class="form-label fw-semibold">Penulis</label>
                        <input type="text" name="penulis" id="penulis" class="form-control @error('penulis') is-invalid @enderror" value="{{ old('penulis', $buku->penulis) }}" placeholder="Masukkan nama penulis">
                    </div>

                    <div class="mb-3">
                        <label for="harga" class="form-label fw-semibold">Harga (Rp)</label>
                        <input type="text" name="harga" id="harga" class="form-control @error('harga') is-invalid @enderror" value="{{ old('harga', $buku->harga) }}" placeholder="Contoh: 85000">
                    </div>

                    {{-- Penerapan Datepicker (Latihan 2) --}}
                    <div class="mb-3">
                        <label for="tgl_terbit" class="form-label fw-semibold">Tanggal Terbit</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fa-solid fa-calendar-days"></i></span>
                            <input type="text" name="tgl_terbit" id="tgl_terbit" class="form-control datepicker @error('tgl_terbit') is-invalid @enderror" value="{{ old('tgl_terbit', $buku->tgl_terbit->format('Y-m-d')) }}" placeholder="Pilih tanggal (yyyy-mm-dd)" autocomplete="off">
                        </div>
                    </div>

                    {{-- Cover Buku & Pratinjau --}}
                    <div class="mb-4">
                        <label for="cover" class="form-label fw-semibold">Cover Buku</label>
                        @if ($buku->cover || $buku->foto)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . ($buku->cover ?: $buku->foto)) }}" alt="{{ $buku->judul }}" class="img-thumbnail rounded shadow-sm" style="max-height: 140px;">
                                <div class="form-text text-muted">Cover saat ini</div>
                            </div>
                        @endif
                        <input type="file" name="cover" id="cover" class="form-control @error('cover') is-invalid @enderror" accept="image/png, image/jpeg, image/jpg">
                        <small class="text-muted">Biarkan kosong jika tidak ingin mengubah cover. Format: JPG, JPEG, PNG (Maksimal 2 MB)</small>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('buku.index') }}" class="btn btn-outline-secondary">
                            <i class="fa-solid fa-arrow-left me-1"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-warning px-4 text-dark fw-semibold">
                            <i class="fa-solid fa-rotate me-1"></i> Perbarui Buku
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

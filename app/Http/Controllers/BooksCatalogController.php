<?php

namespace App\Http\Controllers;

use App\Models\Buku;

class BooksCatalogController extends Controller
{
    public function index()
    {
        $books = Buku::latest('id')->paginate(12);

        return view('books.catalog', compact('books'));
    }

    public function show(string $title)
    {
        $book = Buku::where('buku_seo', $title)->firstOrFail();
        $photos = $book->photos()->whereNotNull('picture')->where('picture', '!=', '')->latest('id')->get();

        return view('books.detail', compact('book', 'photos'));
    }
}

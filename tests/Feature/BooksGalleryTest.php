<?php

namespace Tests\Feature;

use App\Models\BookPhoto;
use App\Models\Buku;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BooksGalleryTest extends TestCase
{
    use RefreshDatabase;

    public function test_gallery_upload_replace_delete_and_book_relation(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['level' => 'admin']);
        $book = Buku::create(['judul' => 'Galeri Buku', 'penulis' => 'Fadlan', 'harga' => 50000, 'tgl_terbit' => '2026-01-01']);
        $file = fn () => UploadedFile::fake()->createWithContent('foto.png', file_get_contents(base_path('tests/Fixtures/logo.png')));
        $this->actingAs($admin)->post('/gallery', ['buku_id' => $book->id, 'title' => 'Foto Buku', 'description' => 'Sampul depan', 'picture' => $file()])->assertRedirect('/gallery');
        $photo = BookPhoto::firstOrFail();
        $original = $photo->picture;
        $this->assertSame($book->id, $photo->buku_id);
        Storage::disk('public')->assertExists($original);
        $this->get('/detail-buku/'.$book->buku_seo)->assertSee('Foto Buku');
        $this->put('/gallery/'.$photo->id, ['buku_id' => $book->id, 'title' => 'Foto Baru', 'description' => 'Sampul baru', 'picture' => $file()])->assertRedirect('/gallery');
        $photo->refresh();
        Storage::disk('public')->assertMissing($original);
        Storage::disk('public')->assertExists($photo->picture);
        $this->delete('/gallery/'.$photo->id)->assertRedirect('/gallery');
        Storage::disk('public')->assertMissing($photo->picture);
        $this->assertDatabaseMissing('book_photos', ['id' => $photo->id]);
    }

    public function test_gallery_validation_and_authorization(): void
    {
        $book = Buku::create(['judul' => 'Cover', 'penulis' => 'Fadlan', 'harga' => 10000, 'tgl_terbit' => '2026-01-01']);
        $this->post('/gallery', [])->assertRedirect('/login');
        $user = User::factory()->create(['level' => 'user']);
        $this->actingAs($user)->post('/gallery', [])->assertForbidden();
        $admin = User::factory()->create(['level' => 'admin']);
        $this->actingAs($admin)->post('/gallery', [])->assertSessionHasErrors(['buku_id', 'title', 'description', 'picture']);
        $this->post('/gallery', ['buku_id' => $book->id, 'title' => 'Invalid', 'description' => 'File bukan gambar', 'picture' => UploadedFile::fake()->create('test.pdf', 5)])->assertSessionHasErrors('picture');
    }

    public function test_books_get_unique_seo_slugs_and_public_detail(): void
    {
        $data = ['judul' => 'Buku Laravel', 'penulis' => 'Fadlan', 'harga' => 75000, 'tgl_terbit' => '2026-01-01'];
        $first = Buku::create($data);
        $second = Buku::create($data);
        $this->assertSame('buku-laravel', $first->buku_seo);
        $this->assertSame('buku-laravel-2', $second->buku_seo);
        $this->get('/list-buku')->assertOk()->assertSee('Buku Laravel');
        $this->get('/detail-buku/'.$first->buku_seo)->assertOk()->assertSee('Buku Laravel');
        $this->get('/detail-buku/tidak-ada')->assertNotFound();
    }
}

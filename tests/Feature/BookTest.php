<?php

namespace Tests\Feature;

use App\Models\Author;
use App\Models\Book;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookTest extends TestCase
{
    use RefreshDatabase;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->actingAs($this->user); // ✅ Authenticate for all tests
    }
    public function test_can_list_books(): void
    {
        Book::factory(5)->create();

        $this->getJson('/api/books')
            ->assertOk()
            ->assertJsonCount(5, 'data');
    }

    public function test_can_filter_books_by_genre(): void
    {
        Book::factory(3)->create(['genre' => 'Fiction']);
        Book::factory(2)->create(['genre' => 'Biography']);

        $this->getJson('/api/books?genre=Fiction')
            ->assertOk()
            ->assertJsonCount(3, 'data');
    }

    public function test_can_create_book(): void
    {
        $author = Author::factory()->create();

        $payload = [
            'author_id'    => $author->id,
            'title'        => 'Great Expectations',
            'isbn'         => '978-3-16-148410-0',
            'genre'        => 'Fiction',
            'published_at' => '1861-01-01',
        ];

        $this->postJson('/api/books', $payload)
            ->assertCreated()
            ->assertJsonFragment(['title' => 'Great Expectations']);

        $this->assertDatabaseHas('books', ['isbn' => '978-3-16-148410-0']);
    }

    public function test_create_book_fails_without_required_fields(): void
    {
        $this->postJson('/api/books', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['author_id', 'title', 'isbn']);
    }

    public function test_create_book_fails_if_author_does_not_exist(): void
    {
        $this->postJson('/api/books', [
            'author_id' => 9999,
            'title'     => 'Ghost Book',
            'isbn'      => '000-0-00-000000-0',
        ])->assertUnprocessable()->assertJsonValidationErrors(['author_id']);
    }

    public function test_can_show_book_with_author(): void
    {
        $book = Book::factory()->create();

        $this->getJson("/api/books/{$book->id}")
            ->assertOk()
            ->assertJsonStructure(['id', 'title', 'author' => ['id', 'name']]);
    }

    public function test_can_update_book(): void
    {
        $book = Book::factory()->create();

        $this->putJson("/api/books/{$book->id}", ['title' => 'New Title'])
            ->assertOk()
            ->assertJsonFragment(['title' => 'New Title']);
    }

    public function test_can_delete_book(): void
    {
        $book = Book::factory()->create();

        $this->deleteJson("/api/books/{$book->id}")->assertOk();

        $this->assertDatabaseMissing('books', ['id' => $book->id]);
    }

    public function test_can_list_books_by_author(): void
    {
        $author = Author::factory()->hasBooks(3)->create();
        Book::factory(2)->create(); // books for other authors

        $this->getJson("/api/authors/{$author->id}/books")
            ->assertOk()
            ->assertJsonCount(3, 'data');
    }
}
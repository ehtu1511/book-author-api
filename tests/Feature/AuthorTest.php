<?php

namespace Tests\Feature;

use App\Models\Author;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorTest extends TestCase
{
    use RefreshDatabase;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->actingAs($this->user); // ✅ Authenticate for all tests
    }
    public function test_can_list_authors(): void
    {
        Author::factory(3)->create();

        $this->getJson('/api/authors')
            ->assertOk()
            ->assertJsonCount(3, 'data');
    }
    public function test_can_create_author(): void
    {
        $payload = [
            'name'       => 'Jane Austen',
            'email'      => 'jane@example.com',
            'bio'        => 'English novelist.',
            'birth_date' => '1775-12-16',
        ];

        $this->postJson('/api/authors', $payload)
            ->assertCreated()
            ->assertJsonFragment(['name' => 'Jane Austen']);

        $this->assertDatabaseHas('authors', ['email' => 'jane@example.com']);
    }

    public function test_create_author_fails_without_required_fields(): void
    {
        $this->postJson('/api/authors', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email']);
    }

    public function test_create_author_fails_with_duplicate_email(): void
    {
        $author = Author::factory()->create();

        $this->postJson('/api/authors', ['name' => 'Other', 'email' => $author->email])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['email']);
    }

    public function test_can_show_author_with_books(): void
    {
        $author = Author::factory()->hasBooks(2)->create();

        $this->getJson("/api/authors/{$author->id}")
            ->assertOk()
            ->assertJsonFragment(['id' => $author->id])
            ->assertJsonCount(2, 'books');
    }

    public function test_can_update_author(): void
    {
        $author = Author::factory()->create();

        $this->putJson("/api/authors/{$author->id}", ['name' => 'Updated Name'])
            ->assertOk()
            ->assertJsonFragment(['name' => 'Updated Name']);
    }

    public function test_can_delete_author(): void
    {
        $author = Author::factory()->create();

        $this->deleteJson("/api/authors/{$author->id}")->assertOk();

        $this->assertDatabaseMissing('authors', ['id' => $author->id]);
    }

    public function test_deleting_author_cascades_to_books(): void
    {
        $author = Author::factory()->hasBooks(3)->create();

        $this->deleteJson("/api/authors/{$author->id}")->assertOk();

        $this->assertDatabaseCount('books', 0);
    }
}
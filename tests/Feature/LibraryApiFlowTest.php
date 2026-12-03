<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LibraryApiFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_full_library_api_workflow(): void
    {
        // 1. Register & Validation (422)
        $this->postJson('/api/auth/register', [])
            ->assertStatus(422)
            ->assertJsonStructure(['status', 'message', 'errors']);

        $registerRes = $this->postJson('/api/auth/register', [
            'name'                  => 'Mohamad Kotb',
            'email'                 => 'mohamad@test.com',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ])->assertStatus(201);

        $token = $registerRes->json('data.token');
        $headers = ['Authorization' => 'Bearer ' . $token];

        // 2. Auth Protection (401 & 200)
        $this->getJson('/api/auth/profile')
            ->assertStatus(401)
            ->assertJson(['status' => false]);

        $this->withHeaders($headers)
            ->getJson('/api/auth/profile')
            ->assertStatus(200);

        // 3. Categories CRUD & Unique Ignore
        $cat1 = $this->withHeaders($headers)->postJson('/api/categories', [
            'name'        => 'Hardware',
            'description' => 'Embedded & Electronics',
        ])->assertStatus(201)->json('data');

        $cat2 = $this->withHeaders($headers)->postJson('/api/categories', [
            'name'        => 'Software',
            'description' => 'Backend & Algorithms',
        ])->assertStatus(201)->json('data');

        // Duplicate category name should fail with 422
        $this->withHeaders($headers)->postJson('/api/categories', [
            'name' => 'Hardware',
        ])->assertStatus(422);

        // Updating the same category without changing its name should succeed (200)
        $this->withHeaders($headers)->putJson("/api/categories/{$cat1['id']}", [
            'name'        => 'Hardware',
            'description' => 'Updated Description',
        ])->assertStatus(200);

        // 404 Not Found & whereNumber route constraint check
        $this->withHeaders($headers)->getJson('/api/categories/999')->assertStatus(404);
        $this->withHeaders($headers)->getJson('/api/categories/abc')->assertStatus(404);

        // 4. Books CRUD, Search, Pagination & Validation
        $book1 = $this->withHeaders($headers)->postJson('/api/books', [
            'category_id' => $cat1['id'],
            'title'       => 'Computer Architecture',
            'author'      => 'Patterson',
            'price'       => 120.50,
        ])->assertStatus(201)->json('data');

        $this->withHeaders($headers)->postJson('/api/books', [
            'category_id' => $cat2['id'],
            'title'       => 'Clean Code',
            'author'      => 'Robert Martin',
            'price'       => 95.00,
        ])->assertStatus(201);

        // Updating the same book while keeping its title should succeed (200)
        $this->withHeaders($headers)->putJson("/api/books/{$book1['id']}", [
            'category_id' => $cat1['id'],
            'title'       => 'Computer Architecture',
            'author'      => 'Patterson & Hennessy',
            'price'       => 150.00,
        ])->assertStatus(200);

        // Test search, category filtering, and pagination metadata
        $this->withHeaders($headers)
            ->getJson("/api/books?search=Clean&category_id={$cat2['id']}&per_page=5")
            ->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonStructure(['status', 'message', 'data', 'meta']);

        // Invalid query parameters should fail with 422 via IndexBookRequest
        $this->withHeaders($headers)
            ->getJson('/api/books?per_page=500&category_id=999')
            ->assertStatus(422);

        // 5. Category Delete Protection (409 Conflict)
        $this->withHeaders($headers)
            ->deleteJson("/api/categories/{$cat1['id']}")
            ->assertStatus(409);

        // Deleting associated book first, then empty category should succeed (200)
        $this->withHeaders($headers)->deleteJson("/api/books/{$book1['id']}")->assertStatus(200);
        $this->withHeaders($headers)->deleteJson("/api/categories/{$cat1['id']}")->assertStatus(200);

        // 6. Logout & Token Revocation
        $this->withHeaders($headers)->postJson('/api/auth/logout')->assertStatus(200);

        // Reset auth guards to verify token is actually revoked in the database
        $this->app['auth']->forgetGuards();

        $this->withHeaders($headers)->getJson('/api/books')->assertStatus(401);
    }
}

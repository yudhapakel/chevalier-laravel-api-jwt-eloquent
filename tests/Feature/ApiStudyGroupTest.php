<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiStudyGroupTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_and_receive_jwt_token(): void
    {
        $response = $this->postJson('/api/auth/register', [
            'name' => 'Yudha Harwanto',
            'email' => 'yudha@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonStructure([
                'data' => ['access_token', 'token_type', 'expires_in', 'user'],
            ]);
    }

    public function test_protected_endpoint_requires_jwt_token(): void
    {
        $this->getJson('/api/products')
            ->assertUnauthorized()
            ->assertJsonPath('success', false);
    }

    public function test_authenticated_user_can_create_and_list_product_with_category(): void
    {
        $token = $this->registerAndGetToken();

        $category = Category::create([
            'name' => 'Electronics',
            'description' => 'Electronic devices',
        ]);

        $this->withToken($token)->postJson('/api/products', [
            'category_id' => $category->id,
            'name' => 'Mechanical Keyboard',
            'description' => 'RGB keyboard',
            'price' => 450000,
            'stock' => 12,
            'internal_note' => 'Promo item',
        ])->assertCreated()
            ->assertJsonPath('data.category.name', 'Electronics');

        $this->withToken($token)->getJson('/api/products?include=category&search=keyboard')
            ->assertOk()
            ->assertJsonPath('data.data.0.name', 'Mechanical Keyboard')
            ->assertJsonPath('data.data.0.category.name', 'Electronics');
    }

    public function test_product_not_found_returns_json_404(): void
    {
        $token = $this->registerAndGetToken();

        $this->withToken($token)->getJson('/api/products/999')
            ->assertNotFound()
            ->assertJsonPath('message', 'Resource not found');
    }

    private function registerAndGetToken(): string
    {
        $response = $this->postJson('/api/auth/register', [
            'name' => 'Tester',
            'email' => uniqid('tester').'@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        return $response->json('data.access_token');
    }
}

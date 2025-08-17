<?php

namespace App\Modules\CategoriesModule\Tests\Feature;

use App\Modules\CategoriesModule\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoriesControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_categories()
    {
        $categories = Category::factory()->active()->count(3)->create();

        $response = $this->getJson(route('api.categories.index'));

        $response->assertStatus(200);

        $response->assertJsonStructure([
            '*' => [
                'id',
                'name',
                'slug',
                'description',
                'image',
                'children',
            ],
        ]);

        $responseData = $response->json();

        $this->assertCount($categories->count(), $responseData);

        foreach ($categories as $category) {
            $found = false;
            foreach ($responseData as $item) {
                if ($item['id'] === $category->id) {
                    $this->assertEquals($category->name, $item['name']);
                    $this->assertEquals($category->slug, $item['slug']);
                    $this->assertEquals($category->description, $item['description']);
                    $this->assertEquals($category->image, $item['image']);
                    $found = true;

                    break;
                }
            }
            $this->assertTrue($found, "Category with ID {$category->id} not found in the response");
        }
    }

    public function test_show_category_by_id()
    {
        $category = Category::factory()->create();

        $response = $this->getJson(route('api.categories.show', $category->id));

        $response->assertStatus(200);

        $response->assertJsonStructure([
            'id',
            'name',
            'slug',
            'description',
            'image',
            'children',
        ]);

        $response->assertJsonFragment([
            'id' => $category->id,
            'name' => $category->name,
            'slug' => $category->slug,
            'description' => $category->description,
            'image' => $category->image,
        ]);
    }

    public function test_show_category_by_slug()
    {
        $category = Category::factory()->create();

        $response = $this->getJson(route('api.categories.show', $category->slug));

        $response->assertStatus(200);

        $response->assertJsonStructure([
            'id',
            'name',
            'slug',
            'description',
            'image',
            'children',
        ]);

        $response->assertJsonFragment([
            'id' => $category->id,
            'name' => $category->name,
            'slug' => $category->slug,
            'description' => $category->description,
            'image' => $category->image,
        ]);
    }

    public function test_show_not_found_category()
    {
        $response = $this->getJson(route('api.categories.show', 1));

        $response->assertStatus(404);
    }

    public function test_inactive_category_is_not_visible_in_index()
    {
        $active = Category::factory()->active()->count(2)->create();
        $inactive = Category::factory()->inactive()->create();

        $response = $this->getJson(route('api.categories.index'));

        $response->assertStatus(200);
        $responseData = $response->json();

        $this->assertCount($active->count(), $responseData);
        foreach ($responseData as $item) {
            $this->assertNotEquals($inactive->id, $item['id'], 'Inactive category should not be in the list');
        }
    }

    public function test_inactive_category_returns_404_on_show()
    {
        $inactive = Category::factory()->inactive()->create();

        $response = $this->getJson(route('api.categories.show', $inactive->id));
        $response->assertStatus(404);

        $response = $this->getJson(route('api.categories.show', $inactive->slug));
        $response->assertStatus(404);
    }
}

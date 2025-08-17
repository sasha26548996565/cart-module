<?php

namespace Tests\Unit\Traits\Models;

use App\Traits\Models\Sortable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SortableTraitTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('test_models', static function (Blueprint $table): void {
            $table->id();
            $table->string('name')->nullable();
            $table->addSortOrderColumn();
        });
    }

    public function test_sort_order_is_automatically_set()
    {
        $model = $this->createMockModel();

        $firstModel = $model->create([]);

        $this->assertEquals(1, $firstModel->sort_order);

        $secondModel = $model->create([]);
        $this->assertEquals(2, $secondModel->sort_order);

        $thirdModel = $model->create(['sort_order' => 10]);
        $this->assertEquals(10, $thirdModel->sort_order);
    }

    public function test_scopes()
    {
        $model = $this->createMockModel();

        $model->create(['sort_order' => 3]);
        $model->create(['sort_order' => 1]);
        $model->create(['sort_order' => 2]);

        $ordered = $model->orderBy('sort_order')->pluck('sort_order')->toArray();
        $this->assertEquals([1, 2, 3], $ordered);

        $orderedDesc = $model->orderByDesc('sort_order')->pluck('sort_order')->toArray();
        $this->assertEquals([3, 2, 1], $orderedDesc);
    }

    public function test_sort_order_not_changed_on_update()
    {
        $model = $this->createMockModel();
        $instance = $model->create(['sort_order' => 5]);

        $instance->update(['name' => 'Updated Name']);
        $this->assertEquals(5, $instance->fresh()->sort_order);
    }

    public function test_sort_order_added_to_fillable()
    {
        $model = $this->createMockModel();
        $this->assertContains('sort_order', $model->getFillable());
    }

    private function createMockModel(): Model
    {
        return new class () extends Model {
            use Sortable;

            protected $table = 'test_models';

            protected $fillable = ['name'];

            public $timestamps = false;
        };
    }
}

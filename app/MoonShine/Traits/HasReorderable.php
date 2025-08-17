<?php

namespace App\MoonShine\Traits;

use Illuminate\Support\Facades\DB;
use MoonShine\Contracts\UI\ComponentContract;
use MoonShine\Laravel\MoonShineRequest;

trait HasReorderable
{
    public function modifyListComponent(ComponentContract $component): ComponentContract
    {
        return $component->reorderable(
            $this->getAsyncMethodUrl('reorder')
        );
    }

    public function reorder(MoonShineRequest $request): void
    {
        if ($request->str('data')->isNotEmpty()) {
            // Получаем список ID из data
            $ids = collect($request->str('data')->explode(','))
                ->unique()
                ->values();

            DB::transaction(function () use ($ids): void {
                // Обновляем выбранные записи временными отрицательными значениями,
                // чтобы избежать конфликтов с уже существующими положительными индексами
                $ids->each(function ($id, $position): void {
                    $this->getModel()
                        ->where('id', $id)
                        ->update([
                            $this->sortColumn => -($position + 1),
                        ]);
                });

                // Получаем все записи, при этом записи с временными значениями окажутся первыми
                $items = $this->getModel()
                    ->orderByRaw("CASE WHEN {$this->sortColumn} < 0 THEN 0 ELSE 1 END, {$this->sortColumn}")
                    ->get();

                // Пересчитываем sort_order для всех записей последовательно
                $items->each(function ($item, $index): void {
                    $item->update([
                        $this->sortColumn => $index + 1,
                    ]);
                });
            });
        }
    }
}

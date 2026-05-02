<?php

namespace App\Support;

use App\Data\TodoItem;

final class TodoMockData
{
    /**
     * @return array<int, array{id: int, title: string, completed: bool}>
     */
    public static function initial(): array
    {
        return array_map(
            fn (TodoItem $item) => $item->toArray(),
            [
                new TodoItem(id: 1, title: 'Learn Livewire', completed: false),
                new TodoItem(id: 2, title: 'Build a Todo app', completed: false),
            ]
        );
    }
}

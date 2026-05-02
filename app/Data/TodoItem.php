<?php

namespace App\Data;

readonly class TodoItem
{
    public function __construct(
        public int $id,
        public string $title,
        public bool $completed = false,
    ) {}

    /**
     * @return array{id: int, title: string, completed: bool}
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'completed' => $this->completed,
        ];
    }
}

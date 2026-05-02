<?php

use App\Support\TodoMockData;
use Flux\Flux;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Todos')] class extends Component
{
    /**
     * @var array<int, array{id: int, title: string, completed: bool}>
     */
    public array $items = [];

    public string $newTitle = '';

    public function mount(): void
    {
        $this->items = TodoMockData::initial();
    }

    public function add(): void
    {
        $validated = $this->validate([
            'newTitle' => ['required', 'string', 'max:255'],
        ]);

        $ids = array_column($this->items, 'id');
        $nextId = $ids === [] ? 1 : max($ids) + 1;

        $this->items[] = [
            'id' => $nextId,
            'title' => $validated['newTitle'],
            'completed' => false,
        ];

        $this->reset('newTitle');

        Flux::toast(variant: 'success', text: __('Task added.'));
    }

    public function toggle(int $id): void
    {
        $this->items = array_map(function (array $item) use ($id): array {
            if ($item['id'] === $id) {
                $item['completed'] = ! $item['completed'];
            }

            return $item;
        }, $this->items);
    }

    public function remove(int $id): void
    {
        $this->items = array_values(array_filter(
            $this->items,
            fn (array $item): bool => $item['id'] !== $id
        ));

        Flux::toast(variant: 'success', text: __('Task removed.'));
    }
}; ?>

<div class="flex h-full w-full flex-1 flex-col gap-6">
    <div>
        <flux:heading size="xl">{{ __('Todos') }}</flux:heading>
        <flux:text class="mt-1">{{ __('Mock data — refreshing the page resets the list.') }}</flux:text>
    </div>

    <form wire:submit="add" class="flex flex-col gap-4 sm:flex-row sm:items-end">
        <flux:field class="min-w-0 flex-1">
            <flux:label>{{ __('New task') }}</flux:label>
            <flux:input wire:model="newTitle" type="text" :placeholder="__('What needs to be done?')" />
            <flux:error name="newTitle" />
        </flux:field>

        <flux:button type="submit" variant="primary" icon="plus">
            {{ __('Add') }}
        </flux:button>
    </form>

    <flux:separator />

    <ul class="flex flex-col gap-2" role="list">
        @forelse ($items as $item)
            <li
                wire:key="todo-{{ $item['id'] }}"
                class="flex items-center gap-3 rounded-lg border border-zinc-200 bg-white px-3 py-2 dark:border-zinc-700 dark:bg-zinc-900"
            >
                <flux:checkbox
                    wire:click.prevent="toggle({{ $item['id'] }})"
                    :checked="$item['completed']"
                />

                <span
                    @class([
                        'flex-1 text-sm',
                        'text-zinc-500 line-through' => $item['completed'],
                        'text-zinc-900 dark:text-zinc-100' => ! $item['completed'],
                    ])
                >
                    {{ $item['title'] }}
                </span>

                <flux:button
                    wire:click="remove({{ $item['id'] }})"
                    variant="ghost"
                    size="sm"
                    icon="trash"
                    class="shrink-0"
                />
            </li>
        @empty
            <flux:text>{{ __('No tasks yet. Add one above.') }}</flux:text>
        @endforelse
    </ul>
</div>

<div class="grid gap-4 md:grid-cols-3 mb-6">
    @foreach ($resumen as $item)
        <div class="rounded-lg border border-zinc-200 p-4 dark:border-zinc-700">
            <flux:text>{{ $item['titulo'] }}</flux:text>
            <flux:heading size="xl">{{ $item['valor'] }}</flux:heading>
        </div>
    @endforeach
</div>

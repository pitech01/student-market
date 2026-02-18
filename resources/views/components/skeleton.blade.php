@props(['lines' => 1])

<div class="animate-pulse space-y-4">
    @for ($i = 0; $i < $lines; $i++)
        <div class="h-4 bg-gray-200 rounded w-{{ $i === $lines - 1 ? '2/3' : 'full' }}"></div>
    @endfor
</div>

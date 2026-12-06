@props(['status' => 'sepi'])

@php
    $map = [
        'sepi' => ['label' => 'Sepi', 'class' => 'bg-aqua-soft text-aqua-dark border-aqua/30'],
        'sedang' => ['label' => 'Sedang', 'class' => 'bg-amber-100 text-amber-800 border-amber-200'],
        'penuh' => ['label' => 'Penuh', 'class' => 'bg-berry-soft text-berry-dark border-berry/30'],
    ];
    $current = $map[$status] ?? $map['sepi'];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold border ' . $current['class']]) }}>
    <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
    {{ $current['label'] }}
</span>

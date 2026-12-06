@props(['status' => 'sepi'])

@php
    $map = [
        'sepi' => ['label' => 'Sepi', 'class' => 'bg-sage-100 text-sage-800 border-sage-300'],
        'sedang' => ['label' => 'Sedang', 'class' => 'bg-coffee-100 text-coffee-800 border-coffee-300'],
        'penuh' => ['label' => 'Penuh', 'class' => 'bg-warm-100 text-warm-800 border-warm-300'],
    ];
    $current = $map[$status] ?? $map['sepi'];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold border ' . $current['class']]) }}>
    <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
    {{ $current['label'] }}
</span>

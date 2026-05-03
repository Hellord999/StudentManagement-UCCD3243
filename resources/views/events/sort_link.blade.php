@php
    $isActive  = $sort === $field;
    $newDir    = ($isActive && $direction === 'asc') ? 'desc' : 'asc';
    $arrow     = $isActive ? ($direction === 'asc' ? 'bi-arrow-up' : 'bi-arrow-down') : 'bi-arrow-down-up';
    $color     = $isActive ? 'var(--primary)' : 'inherit';

    $params = array_merge($filters, [
        'sort'      => $field,
        'direction' => $newDir,
    ]);
@endphp

<a href="{{ route('events.index', $params) }}"
   class="sort-link"
   style="color:{{ $color }}">
    {{ $label }}
    <i class="bi {{ $arrow }}"></i>
</a>
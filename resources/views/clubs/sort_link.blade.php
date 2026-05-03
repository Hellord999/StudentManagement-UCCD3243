@php
    $isActive  = $sort === $field;
    $newDir    = ($isActive && $direction === 'asc') ? 'desc' : 'asc';
    $arrow     = $isActive ? ($direction === 'asc' ? 'bi-arrow-up' : 'bi-arrow-down') : 'bi-arrow-down-up';
    $color     = $isActive ? 'var(--primary)' : 'inherit';
    
    // Merge existing filters to ensure we don't lose them when sorting
    $params = array_merge($filters ?? [], [
        'sort'      => $field,
        'direction' => $newDir,
    ]);
@endphp

<a href="{{ route('clubs.index', $params) }}"
   class="sort-link"
   style="color:{{ $color }}; text-decoration: none; transition: color 0.2s;">
    {{ $label }}
    <i class="bi {{ $arrow }}"></i>
</a>
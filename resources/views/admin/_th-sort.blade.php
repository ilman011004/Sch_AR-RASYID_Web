@php
    $type = $type ?? 'text';
    $firstDir = $firstDir ?? (in_array($type, ['date', 'docs', 'bool'], true) ? 'desc' : 'asc');
    $isActive = ($activeSort ?? null) === $col;
    $currentDir = ($activeDir ?? 'asc') === 'desc' ? 'desc' : 'asc';
    $nextDir = $isActive ? ($currentDir === 'asc' ? 'desc' : 'asc') : $firstDir;
    $url = \App\Support\TableQuery::sortUrl(request(), $col, (string) ($activeSort ?? ''), $currentDir, $firstDir);
    $nextHint = \App\Support\TableQuery::directionBadge($type, $nextDir);
    $activeBadge = $isActive ? \App\Support\TableQuery::directionBadge($type, $currentDir) : null;
@endphp
<th class="th-sortable {{ $class ?? '' }} {{ $isActive ? 'is-sorted' : '' }}"
    aria-sort="{{ $isActive ? ($currentDir === 'asc' ? 'ascending' : 'descending') : 'none' }}">
    <a href="{{ $url }}" class="th-sort-link" title="Urutkan berdasarkan {{ $label }} ({{ $nextHint }})">
        <span class="th-sort-text">{{ $label }}</span>
        <span class="th-sort-indicator" aria-hidden="true">
            @if ($isActive)
                <span class="sort-pill">{{ $currentDir === 'asc' ? '▲' : '▼' }} {{ $activeBadge }}</span>
            @else
                <span class="sort-arrows">⇅</span>
            @endif
        </span>
    </a>
</th>

@props(['label', 'value', 'icon', 'tone' => 'teal', 'note' => null, 'href' => null])
<div class="card h-100">
    @if ($href)<a href="{{ $href }}" class="stretched-link" aria-label="{{ $label }}"></a>@endif
    <div class="stat-card">
        <div class="stat-icon tone-{{ $tone }}"><i class="bi {{ $icon }}"></i></div>
        <div>
            <div class="stat-label">{{ $label }}</div>
            <div class="stat-value">{{ number_format($value, 0, ',', '.') }}</div>
            @if ($note)<div class="stat-note">{{ $note }}</div>@endif
        </div>
    </div>
</div>

@php
    $badgeClass = match($status) {
        'Aman' => 'badge-aman',
        'Segera' => 'badge-segera',
        'Overdue' => 'badge-overdue',
        default => 'badge-nodata',
    };
@endphp
<span class="badge {{ $badgeClass }}">{{ $status }}</span>

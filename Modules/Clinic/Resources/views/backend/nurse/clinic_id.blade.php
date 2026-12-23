@php
$clinicName = optional(optional($data->nurse)->clinic)->name ?? '--';
@endphp

<span class="badge bg-primary-subtle text-primary">{{ $clinicName }}</span>
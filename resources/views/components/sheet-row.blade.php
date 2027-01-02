@props(['datasheet'])

<div class="sheet-row">
    <div>
        <div class="title">{{ $datasheet->client_name }} - {{ $datasheet->project_name }}</div>
        <div class="detail">{{ collect([$datasheet->product_model?->modal_name, $datasheet->position])->filter()->implode(' · ') }}@if ($datasheet->date) · <span class="nowrap">{{ $datasheet->date }}</span>@endif</div>
    </div>
    {{ $slot }}
</div>

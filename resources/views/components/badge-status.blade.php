@props(['status'])

@php
    $normalized = strtolower(trim($status));
@endphp

@if($normalized === 'tersedia')
    <span class="badge-perskull badge-perskull-green">
        <span class="badge-dot"></span>
        Tersedia
    </span>
@elseif($normalized === 'dikembalikan')
    <span class="badge-perskull badge-perskull-green">
        <span class="badge-dot"></span>
        Dikembalikan
    </span>
@elseif($normalized === 'dipinjam')
    <span class="badge-perskull badge-perskull-yellow">
        <span class="badge-dot"></span>
        Dipinjam
    </span>
@elseif($normalized === 'terlambat')
    <span class="badge-perskull badge-perskull-red">
        <span class="badge-dot"></span>
        Terlambat
    </span>
@elseif($normalized === 'habis')
    <span class="badge-perskull badge-perskull-red">
        <span class="badge-dot"></span>
        Habis
    </span>
@else
    <span class="badge-perskull badge-perskull-neutral">{{ $status }}</span>
@endif

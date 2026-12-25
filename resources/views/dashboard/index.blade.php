@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', $isGudangDashboard ?? false ? 'Dashboard Gudang' : ($isFullDashboard ? ($role === 'manajer' ? 'Dashboard Outlet' : 'Dashboard') : 'Dashboard Kasir'))
@section('page-subtitle', 'Selamat datang kembali, '.($user->nama ?? '').' — berikut ringkasan operasional hari ini.')

@section('page-actions')
    <button type="button" onclick="window.location.reload()" class="btn-ghost">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
        </svg>
        Muat ulang
    </button>

    @if ($role === 'manajer')
        <a href="{{ route('laporan.export') }}" class="btn-ghost">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 15V3"/>
            </svg>
            Export PDF
        </a>
    @endif

    @if (in_array($role, ['manajer', 'kasir'], true))
        <a href="{{ route('pos.kasir') }}" class="btn-primary">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Transaksi Baru
        </a>
    @elseif ($role === 'gudang')
        <a href="{{ route('gudang.permintaan.create') }}" class="btn-primary">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Permintaan Baru
        </a>
    @endif
@endsection

@section('content')
    @if ($isGudangDashboard ?? false)
        @include('dashboard.partials.gudang')
    @elseif ($isFullDashboard)
        @include('dashboard.partials.analytics')
    @else
        @include('dashboard.partials.kasir')
    @endif
@endsection

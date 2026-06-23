@extends('layouts.app')

@section('title', 'Home - SafeTicket')

@section('content')
<div class="jumbotron bg-light p-5 rounded">
    <h1 class="display-4">Welcome to SafeTicket</h1>
    <p class="lead">Marketplace jual beli tiket konser bekas yang aman dengan sistem escrow sederhana.</p>
    <hr class="my-4">
    <p>Beli dan jual tiket konser dengan aman. Sistem escrow melindungi transaksi Anda.</p>
    <a class="btn btn-primary btn-lg" href="{{ route('marketplace.index') }}" role="button">Browse Marketplace</a>
    @guest
        <a class="btn btn-outline-primary btn-lg" href="{{ route('register') }}" role="button">Register Now</a>
    @endguest
</div>

<div class="row mt-5">
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="bi bi-shield-check text-primary" style="font-size: 3rem;"></i>
                <h5 class="card-title mt-3">Aman & Terpercaya</h5>
                <p class="card-text">Sistem escrow melindungi pembeli dan penjual dari penipuan.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="bi bi-ticket-perforated text-primary" style="font-size: 3rem;"></i>
                <h5 class="card-title mt-3">Banyak Pilihan</h5>
                <p class="card-text">Temukan tiket konser favorit Anda dengan harga terbaik.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="bi bi-speedometer2 text-primary" style="font-size: 3rem;"></i>
                <h5 class="card-title mt-3">Proses Cepat</h5>
                <p class="card-text">Transaksi mudah dan cepat dengan verifikasi admin.</p>
            </div>
        </div>
    </div>
</div>
@endsection

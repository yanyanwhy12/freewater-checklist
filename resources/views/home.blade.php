@extends('layouts.app')

@section('title', 'Free Water Checklist')

@section('content')

<div class="row justify-content-center">

    <div class="col-lg-6 col-md-8">

        <div class="card shadow-lg border-0 rounded-4">

            <div class="card-body text-center p-5">

                <img src="{{ asset('images/LOGO.PNG') }}"
                     width="130"
                     class="mb-4">

                <h2 class="fw-bold text-primary">
                    FREE WATER CHECKLIST
                </h2>

                <p class="text-muted mb-4">
                    Fuel Terminal Maos
                </p>

                <div class="d-grid gap-3">

                    <a href="{{ route('pemeriksaan.create') }}"
                       class="btn btn-primary btn-lg rounded-3">

                        📝 Pemeriksaan Baru

                    </a>

                    <a href="{{ route('history') }}"
                       class="btn btn-success btn-lg rounded-3">

                        📋 Riwayat Pemeriksaan

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
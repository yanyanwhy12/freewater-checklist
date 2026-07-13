@extends('layouts.app')

@section('content')

<div class="text-center">

<img src="{{ asset('logo.png') }}" width="120">

<h2 class="mt-4">

FREE WATER CHECKLIST

</h2>

<p>

Fuel Terminal Maos

</p>

<div class="mt-5">

<a href="{{ route('pemeriksaan.create') }}"
class="btn btn-primary btn-lg">

Pemeriksaan Baru

</a>

<a href="{{ route('history') }}"
class="btn btn-success btn-lg">

Riwayat Pemeriksaan

</a>

</div>

</div>

@endsection
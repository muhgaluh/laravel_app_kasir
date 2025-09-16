@extends('layouts.app')
@section('content_title', 'Dashboard')
@section('content')
<div class="card">
    <div class="card-body">
        Selamat Datang di Aplikasi Kasir, <strong class="capitilize">{{ auth()->user()->name }}</strong>
    </div>    
</div>
@endsection
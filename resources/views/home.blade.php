<?php

@extends('layouts.main')

@section('content')
<div class="text-center mb-4">
    <h1>Selamat Datang di Halaman Home</h1>
    <p>Total penulis terdaftar: <strong>{{ $count }}</strong></p>
</div>

<div class="row justify-content-center">
@foreach($authors as $author)
    <div class="col-md-4 mb-4">
        <div class="card text-center shadow-sm">
            <img src="{{ asset('images/'.$author->image) }}" class="card-img-top" alt="{{ $author->name }}">
            <div class="card-body">
                <h5 class="card-title">{{ $author->name }}</h5>
                <p class="card-text">{{ $author->nim }}</p>
                <p>{{ $author->bio }}</p>
            </div>
        </div>
    </div>
@endforeach
</div>
@endsection

<?php

@extends('layouts.main')

@section('content')
<div class="text-center mb-4">
    <h1>Tentang Kami</h1>
    <p>Project ini dibuat oleh pasangan mix ganjil & genap.</p>
</div>

<div class="row justify-content-center">
@foreach($authors as $author)
    <div class="col-md-5 mb-4">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <img src="{{ asset('images/'.$author->image) }}" class="rounded-circle mb-3" width="120" height="120">
                <h5>{{ $author->name }}</h5>
                <p><strong>{{ $author->nim }}</strong></p>
                <p>{{ $author->bio }}</p>
            </div>
        </div>
    </div>
@endforeach
</div>
@endsection

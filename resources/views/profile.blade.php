@extends('layouts.app')

@section('content')

<div class="container mt-4">
    <h4>{{ $pageTitle }}</h4>

    <hr>

    <div class="card">
        <div class="card-body">

            <div class="text-center mb-4">
                <i class="bi-person-circle display-1"></i>
            </div>

            <div class="mb-3">
                <label class="fw-bold">Name</label>
                <p>{{ Auth::user()->name }}</p>
            </div>

            <div class="mb-3">
                <label class="fw-bold">Email</label>
                <p>{{ Auth::user()->email }}</p>
            </div>

        </div>
    </div>
</div>

@endsection

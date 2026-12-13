@extends('layouts.app')
@section('title', 'Nuevo usuario')

@section('content')
<h2 class="mb-3">Nuevo usuario</h2>
<div class="card card-body">
    <form action="{{ route('users.store') }}" method="POST">
        @csrf
        @include('users._form')
    </form>
</div>
@endsection
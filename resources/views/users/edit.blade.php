@extends('layouts.app')
@section('title', 'Editar usuario')

@section('content')
<h2 class="mb-3">Editar usuario</h2>
<div class="card card-body">
    <form action="{{ route('users.update', $user) }}" method="POST">
        @csrf
        @method('PUT')
        @include('users._form')
    </form>
</div>
@endsection
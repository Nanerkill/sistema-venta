@extends('layouts.app')
@section('title', 'Editar cliente')

@section('content')
<h2 class="mb-3">Editar cliente</h2>
<div class="card card-body">
    <form action="{{ route('clients.update', $client) }}" method="POST">
        @csrf
        @method('PUT')
        @include('clients._form')
    </form>
</div>
@endsection
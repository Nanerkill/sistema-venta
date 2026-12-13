@extends('layouts.app')
@section('title', 'Nuevo cliente')

@section('content')
<h2 class="mb-3">Nuevo cliente</h2>
<div class="card card-body">
    <form action="{{ route('clients.store') }}" method="POST">
        @csrf
        @include('clients._form')
    </form>
</div>
@endsection
@extends('layouts.app')
@section('title', 'Nuevo producto')

@section('content')
<h2 class="mb-3">Nuevo producto</h2>
<div class="card card-body">
    <form action="{{ route('products.store') }}" method="POST">
        @csrf
        @include('products._form')
    </form>
</div>
@endsection
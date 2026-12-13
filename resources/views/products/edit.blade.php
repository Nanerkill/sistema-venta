@extends('layouts.app')
@section('title', 'Editar producto')

@section('content')
<h2 class="mb-3">Editar producto</h2>
<div class="card card-body">
    <form action="{{ route('products.update', $product) }}" method="POST">
        @csrf
        @method('PUT')
        @include('products._form')
    </form>
</div>
@endsection
@extends('layouts.app')
@section('title', 'Editar categoría')

@section('content')
<h2 class="mb-3">Editar categoría</h2>
<div class="card card-body">
    <form action="{{ route('categories.update', $category) }}" method="POST">
        @csrf
        @method('PUT')
        @include('categories._form')
    </form>
</div>
@endsection
@extends('layouts.app')
@section('title', 'Nueva categoría')

@section('content')
<h2 class="mb-3">Nueva categoría</h2>
<div class="card card-body">
    <form action="{{ route('categories.store') }}" method="POST">
        @csrf
        @include('categories._form')
    </form>
</div>
@endsection
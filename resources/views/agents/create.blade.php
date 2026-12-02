@extends('layouts.app')

@section('title', 'Ajouter un agent')

@section('content')

<h2>Ajouter un agent</h2>

<div class="card shadow-sm mt-3">
    <div class="card-body">

        <form action="{{ route('agents.store') }}" method="POST">

            @csrf

            @include('agents._form')

        </form>

    </div>
</div>

@endsection
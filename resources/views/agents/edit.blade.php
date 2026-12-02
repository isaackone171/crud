@extends('layouts.app')

@section('title', 'Modifier un agent')

@section('content')

<h2>Modifier un agent</h2>

<div class="card shadow-sm mt-3">
    <div class="card-body">

        <form action="{{ route('agents.update', $agent) }}" method="POST">

            @csrf

            @method('PUT')

            @include('agents._form')

        </form>

    </div>
</div>

@endsection
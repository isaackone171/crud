@extends('layouts.app')

@section('title', 'Ajouter un équipement')

@section('content')

<h2>Ajouter un équipement</h2>

<div class="card mt-3">

    <div class="card-body">

        <form action="{{ route('equipements.store') }}" method="POST">

            @csrf

            @include('equipements._form')

        </form>

    </div>

</div>

@endsection
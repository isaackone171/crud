@extends('layouts.app')

@section('title', 'Modifier un équipement')

@section('content')

<h2>Modifier un équipement</h2>

<div class="card mt-3">

    <div class="card-body">

        <form action="{{ route('equipements.update', $equipement) }}"
              method="POST">

            @csrf

            @method('PUT')

            @include('equipements._form')

        </form>

    </div>

</div>

@endsection
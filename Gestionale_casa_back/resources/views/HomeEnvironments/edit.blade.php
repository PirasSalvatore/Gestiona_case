@extends('layouts.master')

@section('title', config('app.name', 'Laravel') . ' - Creazione Nuovo Ambiente Domestico')

@section('content')

    <div class="container">
        <h1 class="text-center">Modifica un nuovo ambiente domestico</h1>


        <form method="POST" action="{{ route('home-environments.update', $homeEnvironment) }}">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="name" class="form-label">Nome Ambiente</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ $homeEnvironment->name }}"
                    required>
            </div>
            <div class="mb-3">
                <label for="acronym" class="form-label">Acronimo</label>
                <input type="text" class="form-control" id="acronym" name="acronym"
                    value="{{ $homeEnvironment->acronym }}" required>
            </div>
            <div class="mb-3">
                <label for="location" class="form-label">Posizione</label>
                <input type="text" class="form-control" id="location" name="location"
                    value="{{ $homeEnvironment->location }}" required>
            </div>
            <button type="submit" class="btn btn-primary">Modifica Ambiente</button>


        </form>
    </div>

@endsection

@extends('layouts.master')


@section('title', config('app.name', 'Laravel') . ' - ' . $homeEnvironment->name)

@section('content')
    <div class="container text-center">
        <div class="d-flex justify-content-center align-items-center my-4">

            <div class="col-4 mb-4 text-start">
                <a class="btn btn-primary" href="{{ route('home-environments.index') }}">
                    {{ "Torna all'elenco" }}
                </a>
            </div>

            <div class="col-4 mb-4">
                <h1 class="my-5">{{ $homeEnvironment->name }}</h1>
                <p class="lead">Dettagli dell'ambiente domestico</p>
            </div>

            <div class="col-4 mb-4 text-end">
                <a href="{{ route('home-environments.edit', $homeEnvironment) }}">Modifica Ambiente</a>
                <a href="{{ route('home-environments.destroy', $homeEnvironment) }}">Cancella Ambiente</a>
            </div>

        </div>

        <div class="row row-cols-1 justify-content-center align-items-center">
            <x-cardEnv>
                <x-slot:name>{{ $homeEnvironment->name }}</x-slot>
                <x-slot:acronym>{{ $homeEnvironment->acronym }}</x-slot>
                <x-slot:location>{{ $homeEnvironment->location }}</x-slot>
            </x-cardEnv>
        </div>
    </div>

@endsection

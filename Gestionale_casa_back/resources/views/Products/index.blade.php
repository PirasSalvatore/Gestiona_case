@extends('layouts.master')

@section('title', config('app.name', 'Laravel') . ' - Gestione Prodotti')

@section('content')
    <div class="container my-4 text-center">
        <div class="d-flex justify-content-center align-items-center my-4 flex-wrap">

            <div class="col-12">
                <h1 class="mb-4 ">Gestione Prodotti</h1>
                <p class="lead">Visualizza e gestisci i tuoi prodotti</p>
            </div>
            <div class="col-12">
                <p class="lead">Clicca su un prodotto per vedere i dettagli</p>
            </div>
            <div class="col-12 mb-3 d-flex justify-content-center align-items-center gap-2">
                <a class="btn btn-primary" href="/">Torna alla Home</a>
                <a href="{{ route('products.create') }}" class="btn btn-primary">Aggiungi Nuovo Prodotto</a>
            </div>
        </div>


        @if ($products->isEmpty())
            <p>Nessun prodotto disponibile.</p>
        @else
            <x-table :items="$products">
                <x-slot:location>{{ 'products' }}</x-slot>
            </x-table>
        @endif
    </div>

@endsection

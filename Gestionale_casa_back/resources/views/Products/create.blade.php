@extends('layouts.master')

@section('title', config('app.name', 'Laravel') . ' - Aggiungi Prodotto')

@section('content')
    <div class="container my-4 text-center">


        <div class="text-center ">
            <h1 class="mb-4 ">Aggiungi Prodotto</h1>
            <p class="lead">Completa il form per aggiungere un nuovo prodotto</p>
        </div>

        <form action="{{ route('products.store') }}" method="POST" class="mx-auto" style="max-width: 600px;">
            @csrf

            <div class="mb-3 text-start">
                <label for="name" class="form-label">Nome Prodotto:</label>
                <input type="text" id="name" name="name" class="form-control" required>
            </div>
            <div class="mb-3 text-start">
                <label for="price" class="form-label">Prezzo Prodotto:</label>
                <input type="text" id="price" name="price" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary">Aggiorna Prodotto</button>
        </form>
    @endsection

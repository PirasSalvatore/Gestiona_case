@extends('layouts.master')

@section('title', config('app.name', 'Laravel') . ' - Modifica Prodotto')

@section('content')
    <div class="container my-4 text-center">


        <div class="text-center ">
            <h1 class="mb-4 ">Modifica Prodotto</h1>
            <p class="lead">Completa il form per modificare il prodotto esistente</p>
        </div>

        <form action="{{ route('products.update', $product) }}" method="POST" class="mx-auto" style="max-width: 600px;">
            @csrf
            @method('PUT')

            <div class="mb-3 text-start">
                <label for="name" class="form-label">Nome Prodotto:</label>
                <input type="text" id="name" name="name" class="form-control"
                    value="{{ old('name', $product->name) }}" required>
            </div>
            <div class="mb-3 text-start">
                <label for="price" class="form-label">Prezzo Prodotto:</label>
                <input type="text" id="price" name="price" class="form-control"
                    value="{{ old('price', $product->price) }}" required>
            </div>

            <button type="submit" class="btn btn-primary">Aggiorna Prodotto</button>
        </form>
    @endsection

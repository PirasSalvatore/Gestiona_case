@extends('layouts.master')

@section('title', config('app.name', 'Laravel') . ' - {{ $product->name }}')

@section('content')
    <div class="container text-center">
        <div class="d-flex justify-content-center align-items-center my-4">

            <div class="col-4 mb-4 text-start">
                <a class="btn btn-primary" href="{{ route('products.index') }}">
                    {{ "Torna all'elenco" }}
                </a>
            </div>

            <div class="col-4 mb-4">
                <h1 class="my-5">{{ $product->name }}</h1>
                <p class="lead">Dettagli del prodotto</p>
            </div>

            <div class="col-4 mb-4 text-end">
                <a class="btn btn-outline-warning" href="{{ route('products.edit', $product) }}">
                    <i class="bi bi-pencil-fill"></i>
                </a>
                <button type="button" class="btn btn-outline-danger ms-3" data-bs-toggle="modal"
                    data-bs-target="#deleteProductModal">
                    <i class="bi bi-trash3-fill"></i>
                </button>
            </div>

        </div>

        <div class="row row-cols-1 justify-content-center align-items-center">
            <div class="col-6 mb-3 text-start">
                <strong>Nome Prodotto:</strong>
                <p>{{ $product->name }}</p>
            </div>
            <div class="col-6 mb-3 text-start">
                <strong>Prezzo Prodotto:</strong>
                <p>{{ $product->price }}</p>
            </div>
        </div>
    </div>

    <!-- Modal di conferma eliminazione -->
    <div class="modal fade" id="deleteProductModal" tabindex="-1" aria-labelledby="deleteProductLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteProductLabel">Conferma eliminazione</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Chiudi"></button>
                </div>
                <div class="modal-body">
                    Vuoi davvero eliminare questo prodotto?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annulla</button>
                    <form action="{{ route('products.destroy', $product) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Elimina</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

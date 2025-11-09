@extends('layouts.master')

@section('title', config('app.name', 'Laravel') . ' - {{ $consumer->name }}')

@section('content')
    <div class="container text-center">
        <div class="d-flex justify-content-center align-items-center my-4">

            <div class="col-4 mb-4 text-start">
                <a class="btn btn-primary" href="{{ route('consumers.index') }}">
                    {{ "Torna all'elenco" }}
                </a>
            </div>

            <div class="col-4 mb-4">
                <h1 class="my-5">{{ $consumer->name }}</h1>
                <p class="lead">Dettagli del consumatore</p>
            </div>

            <div class="col-4 mb-4 text-end">
                <a class="btn btn-outline-warning" href="{{ route('consumers.edit', $consumer) }}">
                    <i class="bi bi-pencil-fill"></i>
                </a>
                <button type="button" class="btn btn-outline-danger ms-3" data-bs-toggle="modal"
                    data-bs-target="#deleteConsumersModal">
                    <i class="bi bi-trash3-fill"></i>
                </button>
            </div>

        </div>

        <div class="row row-cols-1 justify-content-center align-items-center">
            <div class="col-4 mb-3 text-start d-flex flex-wrap fs-4">
                <div class="col-12 mb-3 text-start">
                    <p><strong>User: </strong>{{ $consumer->user->name }}</p>
                </div>

                <div class="col-12 mb-3 text-start">
                    <p><strong>Quantità: </strong>{{ $consumer->quantity }}</p>
                </div>

            </div>

            <div class="col-4 mb-3 text-start d-flex flex-wrap fs-4">
                <div class="col-12 mb-3 text-start">
                    <p><strong>Utenza: </strong>{{ $consumer->name }}</p>
                </div>
                <div class="col-12 mb-3 text-start">
                    <p><strong>Prezzo Prodotto: </strong>{{ $consumer->price }}</p>
                </div>
            </div>

            <div class="col-4 mb-3 text-start fs-4 align-self-start">
                <p><strong>Data Scadenza: </strong>{{ $consumer->deadline }}</p>
            </div>
        </div>
    </div>

    <!-- Modal di conferma eliminazione -->
    <div class="modal fade" id="deleteConsumersModal" tabindex="-1" aria-labelledby="deleteConsumersLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteConsumersLabel">Conferma eliminazione</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Chiudi"></button>
                </div>
                <div class="modal-body">
                    Vuoi davvero eliminare questo consumatore?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annulla</button>
                    <form action="{{ route('consumers.destroy', $consumer) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Elimina</button>
                    </form>
                </div>
            </div>
        </div>
    </div>+
@endsection

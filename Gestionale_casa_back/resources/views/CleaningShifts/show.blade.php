@extends('layouts.master')

@section('title', config('app.name', 'Laravel') . ' - ' . $cleaningShift->name)

@section('content')
    <div class="container text-center">
        <div class="d-flex justify-content-center align-items-center my-5">

            <div class="col-4 mb-4 text-start">
                <a class="btn btn-primary" href="{{ route('cleaning-shifts.index') }}">
                    <i class="bi bi-arrow-left"></i>
                </a>
            </div>

            <div class="col-4 mb-4">
                <h3 class="">Dettagli del turno di pulizia</h3>
            </div>

            <div class="col-4 mb-4 text-end">
                <a class="btn btn-outline-warning" href="{{ route('cleaning-shifts.edit', $cleaningShift) }}">
                    <i class="bi bi-pencil-fill"></i>
                </a>
                <button type="button" class="btn btn-outline-danger ms-3" data-bs-toggle="modal"
                    data-bs-target="#deleteCleaningShiftModal">
                    <i class="bi bi-trash3-fill"></i>
                </button>
            </div>

        </div>

        <div class="row justify-content-center align-items-center">
            <div class="col-12 mb-3 d-flex card p-4 shadow flex-wrap">
                <div class="col-12 mb-3 d-flex justify-content-between">
                    <div class="d-flex">
                        <p class="card-text fs-4"><strong>Nome: </strong></p>
                        <p class="card-text ps-2 fs-4">{{ $cleaningShift->user->name }}</p>
                    </div>
                    <div class="d-flex">
                        <p class="card-text fs-4"><strong>Ambiente: </strong></p>
                        <p class="card-text ps-2 fs-4">{{ optional($cleaningShift->homeEnvironment)->name }} </p>
                    </div>
                </div>
                <div class="col-12 mb-3 d-flex justify-content-between">
                    <div class="d-flex">
                        <p class="card-text fs-4"><strong>Data di esecuzione: </strong></p>
                        <p class="card-text ps-2 fs-4">
                            {{ $cleaningShift->date_execution ? $cleaningShift->date_execution->format('d/m/Y') : 'Da Fare' }}
                        </p>
                    </div>
                    <div class="d-flex">
                        <p class="card-text fs-4"><strong>Data di scadenza: </strong></p>
                        <p class="card-text ps-2 fs-4">{{ $cleaningShift->deadline->format('d/m/Y') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="deleteCleaningShiftModal" tabindex="-1" aria-labelledby="deleteCleaningShiftLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="deleteCleaningShiftLabel">Conferma eliminazione</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Chiudi"></button>
                    </div>
                    <div class="modal-body">
                        Vuoi davvero eliminare questo turno di pulizia?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annulla</button>
                        <form action="{{ route('cleaning-shifts.destroy', $cleaningShift) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Elimina</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    @endsection

@extends('layouts.master')

@section('title', config('app.name', 'Laravel') . ' - {{ $newhome->name }}')

@section('content')
    <div class="mx-5 px-5 text-center">
        <div class="d-flex justify-content-center align-items-center my-4">

            <div class="col-4 mb-4 text-start">
                <a class="btn btn-primary" href="{{ route('homes.index') }}">
                    {{ "Torna all'elenco" }}
                </a>
            </div>

            <div class="col-4 mb-4">
                <h1 class="my-5">{{ $newhome->name }}</h1>
                <p class="lead">Dettagli dell'abitazione</p>
            </div>

            <div class="col-4 mb-4 text-end">
                <a class="btn btn-outline-warning" href="{{ route('homes.edit', $newhome) }}">
                    <i class="bi bi-pencil-fill"></i>
                </a>
                <button type="button" class="btn btn-outline-danger ms-3" data-bs-toggle="modal"
                    data-bs-target="#deletehomesModal">
                    <i class="bi bi-trash3-fill"></i>
                </button>
            </div>

        </div>

        <div class="row row-cols-1 justify-content-center align-items-start">
            <div class="col-12 mb-3 text-center">
                <h5><strong>Proprietario: </strong>
                    <h3>{{ $newhome->user->name }}</h3>
                </h5>
            </div>
            <div class="col-6 mb-3 text-center">
                <h5><strong>Indirizzo:</strong><small>{{ $newhome->address }}</small></h5>
            </div>
            <div class="col-6 mb-3 text-center">
                <h5><strong>numero occupanti:</strong><small>{{ $newhome->number_of_occupants }}</small></h5>
            </div>

            <div class="col-md-12 col-lg-6 mb-3 text-center">
                <h5><strong>Utenze</strong></h5>
                @if ($newhome['consumers']->isEmpty())
                    <p>Nessuna utenza disponibile.</p>
                @else
                    <x-table :items="$newhome['consumers']" :action="false">
                        <x-slot:location>{{ 'consumers' }}</x-slot>
                    </x-table>
                @endif
            </div>

            <div class="col-md-12 col-lg-6 mb-3 text-center">
                <h5><strong>Spese comuni</strong></h5>
                @if ($newhome['commonExpenses']->isEmpty())
                    <p>Nessuna spesa comune disponibile.</p>
                @else
                    <x-table :items="$newhome['commonExpenses']" :action="false">
                        <x-slot:location>{{ 'common-expenses' }}</x-slot>
                    </x-table>
                @endif
            </div>

            <div class="col-md-12 col-lg-6 mb-3 text-center">
                <h5><strong>Turni di pulizia</strong></h5>
                @if ($newhome['cleaningShifts']->isEmpty())
                    <p>Nessun turno di pulizia disponibile.</p>
                @else
                    <x-table :items="$newhome['cleaningShifts']" :action="false">
                        <x-slot:location>{{ 'cleaning-shifts' }}</x-slot>
                    </x-table>
                @endif
            </div>

            <div class="col-md-12 col-lg-6 mb-3 text-center">
                <h5><strong>Ambienti domestici</strong></h5>
                @if ($newhome['homeEnvironments']->isEmpty())
                    <p>Nessun ambiente disponibile.</p>
                @else
                    <x-table :items="$newhome['homeEnvironments']" :action="false">
                        <x-slot:location>{{ 'home-environments' }}</x-slot>
                    </x-table>
                @endif
            </div>
        </div>
    </div>

    <!-- Modal di conferma eliminazione -->
    <div class="modal fade" id="deletehomesModal" tabindex="-1" aria-labelledby="deletehomesLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deletehomesLabel">Conferma eliminazione</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Chiudi"></button>
                </div>
                <div class="modal-body">
                    Vuoi davvero eliminare questa abitazione?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annulla</button>
                    <form action="{{ route('homes.destroy', $newhome) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Elimina</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- {{ dd($newhome) }} --}}


@endsection

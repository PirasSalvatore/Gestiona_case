@extends('layouts.master')

@section('title', config('app.name', 'Laravel') . ' - Modifica Turno Pulizie')

@section('content')

    <div class="container">

        <h1 class="my-5 text-center">Aggiungi un nuovo turno di pulizie</h1>

        <form action="{{ route('cleaning-shifts.update', $cleaningShift->id) }}" method="POST" class="mx-auto"
            style="max-width: 600px;">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="user" class="form-label">Nome:</label>
                <input type="text" class="form-control" id="user" name="user" value="{{ Auth::user()->name }}"
                    disabled>
                <input type="hidden" id="user_id" name="user_id" value="{{ Auth::user()->id }}">
            </div>
            <div class="mb-3">
                <label for="home_environment_id" class="form-label">Ambiente della casa:</label>
                <select class="form-select" id="home_environment_id" disabled>
                    <option value="{{ $cleaningShift->home_environment_id }}" selected>
                        {{ optional($cleaningShift->homeEnvironment)->name }}
                    </option>
                </select>
                <input type="hidden" name="home_environment_id" value="{{ $cleaningShift->home_environment_id }}">
            </div>
            <div class="mb-3">
                <label for="date_execution" class="form-label">Data di esecuzione: </label>
                <input type="date" id="date_execution" name="date_execution" class="form-control"
                    value="{{ old('date_execution', date('Y-m-d')) }}" required>
            </div>
            <div class="mb-3">
                <label for="deadline" class="form-label">Scadenza: </label>
                <input type="date" id="deadline" name="deadline" value="{{ $cleaningShift->deadline->format('Y-m-d') }}"
                    class="form-control" readonly>
            </div>

            <button type="submit" class="btn btn-primary">Modifica Turno</button>
        </form>
    </div>

@endsection

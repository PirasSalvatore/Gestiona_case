@extends('layouts.master')

@section('title', config('app.name', 'Laravel') . ' - Aggiungi Turno Pulizie')

@section('content')

    <div class="container">

        <h1 class="my-5 text-center">Aggiungi un nuovo turno di pulizie</h1>

        <form action="{{ route('cleaning-shifts.store') }}" method="POST" class="mx-auto" style="max-width: 600px;">
            @csrf

            <div class="mb-3">
                <label for="user" class="form-label">Nome:</label>
                <input type="text" class="form-control" id="user" name="user" value="{{ Auth::user()->name }}"
                    disabled>
                <input type="hidden" id="user_id" name="user_id" value="{{ Auth::user()->id }}">
            </div>
            <div class="mb-3">
                <label for="home_environment_id" class="form-label">Ambiente della casa:</label>
                <select class="form-select" id="home_environment_id" name="home_environment_id" required>
                    <option value="" disabled selected>Seleziona un ambiente</option>
                    @foreach ($homeEnvironments as $environment)
                        <option value="{{ $environment->id }}">{{ $environment->name }}</option>
                    @endforeach
                </select>
            </div>

            <input type="hidden" id="deadline" name="deadline" value="{{ now()->addWeek()->format('Y-m-d') }}">

            <button type="submit" class="btn btn-primary">Aggiungi Turno</button>
        </form>
    </div>

@endsection

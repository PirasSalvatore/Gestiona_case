@extends('layouts.master')

@section('title', config('app.name', 'Laravel') . ' - Aggiungi Utenza')

@section('content')
    <div class="container my-4 text-center">


        <div class="text-center ">
            <h1 class="mb-4 ">Aggiungi Utenza</h1>
            <p class="lead">Completa il form per aggiungere un nuovo utenza</p>
        </div>

        <form action="{{ route('consumers.store') }}" method="POST" class="mx-auto" style="max-width: 600px;">
            @csrf

            <div class="mb-3 text-start">
                <label for="user" class="form-label">Utente:</label>
                <input type="text" id="user" name="user" class="form-control" value="{{ Auth::user()->name }}"
                    disabled>
                <input type="hidden" name="user_id" value="{{ Auth::user()->id }}">
            </div>

            <div class="mb-3 text-start">
                <label for="name" class="form-label">Nome Utenza:</label>
                <input type="text" id="name" name="name" class="form-control" required>
            </div>

            <div class="mb-3 text-start">
                <label for="price" class="form-label">Prezzo Utenza:</label>
                <input type="text" id="price" name="price" class="form-control" required>
            </div>

            <div class="mb-3 text-start">
                <label for="quantity" class="form-label">Quantità Utenza:</label>
                <input type="text" id="quantity" name="quantity" class="form-control" required>
            </div>

            <div class="mb-3 text-start">
                <label for="deadline" class="form-label">Scadenza Utenza:</label>
                <input type="date" id="deadline" name="deadline" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary">Aggiungi Utenza</button>
        </form>
    </div>
@endsection

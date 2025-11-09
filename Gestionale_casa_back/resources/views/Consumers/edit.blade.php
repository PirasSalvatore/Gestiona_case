@extends('layouts.master')

@section('title', config('app.name', 'Laravel') . ' - Aggiorna utenza')

@section('content')
    <div class="container my-4 text-center">


        <div class="text-center ">
            <h1 class="mb-4 ">Aggiorna utenza</h1>
            <p class="lead">Completa il form per aggiornare l'utenza</p>
        </div>

        <form action="{{ route('consumers.update', $consumer) }}" method="POST" class="mx-auto" style="max-width: 600px;">
            @csrf
            @method('PUT')

            <div class="mb-3 text-start">
                <label for="user" class="form-label">Utente:</label>
                <input type="text" id="user" name="user" class="form-control" value="{{ Auth::user()->name }}"
                    disabled>
                <input type="hidden" name="user_id" value="{{ Auth::user()->id }}">
            </div>

            <div class="mb-3 text-start">
                <label for="name" class="form-label">Nome Utenza:</label>
                <input type="text" id="name" name="name" class="form-control"
                    value="{{ old('name', $consumer->name) }}" required>
            </div>

            <div class="mb-3 text-start">
                <label for="price" class="form-label">Prezzo Utenza:</label>
                <input type="text" id="price" name="price" class="form-control"
                    value="{{ old('price', $consumer->price) }}" required>
            </div>

            <div class="mb-3 text-start">
                <label for="quantity" class="form-label">Quantità Utenza:</label>
                <input type="text" id="quantity" name="quantity" class="form-control"
                    value="{{ old('quantity', $consumer->quantity) }}" required>
            </div>

            <div class="mb-3 text-start">
                <label for="deadline" class="form-label">Scadenza Utenza:</label>
                <input type="date" id="deadline" name="deadline" class="form-control"
                    value="{{ old('deadline', $consumer->deadline) }}" required>
            </div>

            <button type="submit" class="btn btn-primary">Aggiorna Utenza</button>
        </form>
    </div>
@endsection

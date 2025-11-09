@extends('layouts.master')

@section('title', config('app.name', 'Laravel') . ' - Gestione Spese Comuni')

<?php
$countProducts = 0;
?>
@section('content')
    <div class="container text-center">
        <div class="d-flex justify-content-center align-items-center my-5">

            <div class="col-4 mb-4 text-start">
                <a class="btn btn-primary" href="{{ route('common-expenses.index') }}">
                    <i class="bi bi-arrow-left"></i>
                </a>
            </div>

            <div class="col-4 mb-4">
                <h3 class="">Dettagli della spesa comune</h3>
            </div>

            <div class="col-4 mb-4 text-end">
                <a class="btn btn-outline-warning" href="{{ route('common-expenses.edit', $commonExpense) }}">
                    <i class="bi bi-pencil-fill"></i>
                </a>
                <button type="button" class="btn btn-outline-danger ms-3" data-bs-toggle="modal"
                    data-bs-target="#deleteCommonExpenseModal">
                    <i class="bi bi-trash3-fill"></i>
                </button>
            </div>

        </div>

        <div class="d-flex justify-content-between align-items-center my-4">
            <h4 class="my-4"><strong>User: </strong> {{ $commonExpense['user']->name }}</h4>
            <h4 class="my-4"><strong>Data: </strong> {{ $commonExpense['purchase_date'] }}</h4>
        </div>

        {{-- {{ dd($commonExpense->products[1]->pivot->quantity) }} --}}

        <table class="table table-bordered">
            <tr>
                <th class="text-start">Prodotti</th>
                <th class="text-start">Prezzo</th>
                <th class="text-start">Quantità</th>
            </tr>

            <tbody>

                @foreach ($commonExpense->products as $product)
                    <tr>
                        <td class="text-start">{{ $product->name }}</td>
                        <td class="text-start">{{ $product->price . '€' }}</td>
                        <td class="text-start">{{ $product->pivot->quantity }}</td>
                    </tr>
                    <?php
                    $countProducts += $product->pivot->quantity;
                    ?>
                @endforeach

                <tr>
                    <td class="text-start">Totale</td>
                    <td class="text-start">{{ $commonExpense['amount'] . '€' }}</td>
                    <td class="text-start">{{ $countProducts }}</td>
                </tr>
            </tbody>
        </table>

    </div>



    <div class="modal fade" id="deleteCommonExpenseModal" tabindex="-1" aria-labelledby="deleteCommonExpenseLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteCommonExpenseLabel">Conferma eliminazione</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Chiudi"></button>
                </div>
                <div class="modal-body">
                    Vuoi davvero eliminare questa spesa comune?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annulla</button>
                    <form action="{{ route('common-expenses.destroy', $commonExpense) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Elimina</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

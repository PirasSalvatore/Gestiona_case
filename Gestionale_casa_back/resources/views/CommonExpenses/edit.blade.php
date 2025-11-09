@extends('layouts.master')

@section('title', config('app.name', 'Laravel') . ' - Gestione Spese Comuni')

@section('content')
    <div class="container">

        <h1 class="my-5 text-center">Aggiungi una spesa in comune</h1>

        <form action="{{ route('common-expenses.update', $commonExpense) }}" method="POST" class="mx-auto"
            style="max-width: 600px;">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="user" class="form-label">Nome:</label>
                <input type="text" class="form-control" id="user" name="user" disabled
                    value="{{ auth()->user()->name }}">
                <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">
            </div>

            <div class="mb-3">
                <label for="purchase_date" class="form-label">Data di acquisto:</label>
                <input type="date" class="form-control" id="purchase_date" name="purchase_date"
                    value="{{ $commonExpense->purchase_date }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Prodotti:</label>
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Seleziona</th>
                            <th>Prodotto</th>
                            <th class="text-end">Prezzo</th>
                            <th>Quantità</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $product)
                            <tr>
                                <td class="text-center">
                                    <input type="checkbox" name="products[{{ $product->id }}][selected]"
                                        class="product-check" data-target="qty-{{ $product->id }}"
                                        {{ $commonExpense->products->contains($product->id) ? 'checked' : '' }}>
                                </td>
                                <td>{{ $product->name }}</td>
                                <td class="text-end">{{ number_format($product->price, 2, ',', '.') }} €</td>
                                <td>
                                    <input type="number" class="form-control form-control-sm product-qty"
                                        id="qty-{{ $product->id }}" name="products[{{ $product->id }}][quantity]"
                                        min="1"
                                        value="{{ $commonExpense->products->find($product->id)->pivot->quantity ?? 1 }}"
                                        {{ $commonExpense->products->contains($product->id) ? '' : 'disabled' }}>
                                    <input type="hidden" class="product-price" id="price-{{ $product->id }}"
                                        name="products[{{ $product->id }}][price]" value="{{ $product->price }}"
                                        {{ $commonExpense->products->contains($product->id) ? '' : 'disabled' }}>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <button type="submit" class="btn btn-primary">Aggiungi Spesa</button>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.product-check').forEach(function(checkbox) {
                const qty = document.getElementById(checkbox.dataset.target);
                const price = document.getElementById('price-' + checkbox.dataset.target.split('-')[1]);
                checkbox.addEventListener('change', function() {
                    const enabled = this.checked;
                    if (qty) qty.disabled = !enabled;
                    if (price) price.disabled = !enabled;
                });
            });
        });
    </script>
@endpush

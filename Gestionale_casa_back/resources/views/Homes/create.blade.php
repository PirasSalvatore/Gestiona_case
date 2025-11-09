@extends('layouts.master')

@section('title', config('app.name', 'Laravel') . ' - Nuova Abitazione')

@section('content')

    <div class="container my-4 text-center">
        <div class="d-flex justify-content-center align-items-center my-4 flex-wrap">

            <div class="col-12">
                <h1 class="mb-4 ">Aggiungi una nuova abitazione</h1>
                <p class="lead">Compila il modulo sottostante per creare una nuova abitazione</p>
            </div>
            <div class="col-12 mb-3 d-flex justify-content-center align-items-center gap-2">
                <a class="btn btn-primary" href="{{ route('homes.index') }}">Torna all'elenco delle abitazioni</a>
            </div>
        </div>

        <form method="POST" action="{{ route('homes.store') }}">
            @csrf

            <div class="row">
                <div class="col-4 mb-3 text-start">
                    <label for="owner_name" class="form-label">Proprietario Abitazione</label>
                    <input type="text" class="form-control" id="owner_name" name="owner_name"
                        value="{{ Auth::user()->name }}" disabled>
                    <input type="hidden" name="owner_id" value="{{ Auth::user()->id }}">
                </div>

                <div class="col-4 mb-3 text-start">
                    <label for="name" class="form-label">Nome Abitazione</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}"
                        required>
                </div>

                <div class="col-4 mb-3 text-start">
                    <label for="address" class="form-label">Indirizzo</label>
                    <input type="text" class="form-control" id="address" name="address" value="{{ old('address') }}"
                        required>
                </div>

                {{--                 <div class="col-11 mb-3 text-start">
                    <label class="form-label">Iserisci l'email dell'inquilino!</label>
                    <!-- Contenitore che ospita dinamicamente tutti gli input email -->
                    <div id="emails-wrapper">
                        <input type="email" class="form-control mb-2" name="user_emails[]" placeholder="email@example.com"
                            required>
                    </div>
                    <!-- Pulsante per aggiungere un nuovo campo email al wrapper -->
                    <button type="button" class="btn btn-sm btn-outline-secondary" id="add-email">Aggiungi
                        persona</button>
                    <small class="form-text text-muted">Il numero di email non può superare i posti letto.</small>
                </div> --}}

                <div class="col-12 mt-3 text-start d-flex flex-wrap">
                    <label class="form-label d-block col-6">Seleziona gli ambienti della casa:</label>
                    <div class='col-6 d-flex justify-content-end mb-3'>
                        <button type="button" class="btn btn-sm btn-outline-secondary" id="add-environment-wrapper">
                            Aggiungi Ambiente
                        </button>
                    </div>

                    @foreach ($homeEnvironments as $environment)
                        <div class="col-2 form-check">
                            <input class="form-check-input" type="checkbox" id="home_environment:{{ $environment->id }}"
                                name="home_environments[]" value="{{ $environment->id }}">
                            <label class="form-check-label" for="home_environment:{{ $environment->id }}">
                                {{ $environment->name }}
                            </label>
                        </div>
                    @endforeach

                    <div class="col-12 hidden" id="new-environments-wrapper">
                        <div class="mb-3">
                            <label for="environment_name" class="form-label">Nome Ambiente</label>
                            <input type="text" class="form-control" id="environment_name">
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-secondary" id="add-environment">Aggiungi
                            Ambiente</button>
                    </div>
                </div>



            </div>

            <button type="submit" class="btn btn-success mt-3">Crea Abitazione</button>

        </form>
    </div>

@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Recupera gli elementi principali: input posti letto, wrapper degli input email e bottone
            /* const bedsInput = document.getElementById('number_of_beds');
            const wrapper = document.getElementById('emails-wrapper');
            const addBtn = document.getElementById('add-email'); */
            const envBtn = document.getElementById('add-environment-wrapper');
            const envWrapper = document.getElementById('new-environments-wrapper');
            const envAddBtn = document.getElementById('add-environment');

            /* addBtn.addEventListener('click', () => {
                // Converte in intero il numero di posti letto (default 0 se vuoto)
                const max = parseInt(bedsInput.value || 0, 10);
                // Conta quanti input email sono già presenti
                const current = wrapper.querySelectorAll('input[type="email"]').length;
                if (!max || current >= max) return; // Evita di superare il limite consentito

                // Crea e configura un nuovo campo email quindi lo aggiunge al wrapper
                const input = document.createElement('input');
                input.type = 'email';
                input.name = 'user_emails[]';
                input.className = 'form-control mb-2';
                input.placeholder = 'email@example.com';
                input.required = true;
                wrapper.appendChild(input);
            });

            bedsInput.addEventListener('input', () => {
                // Aggiorna il limite quando varia il numero di posti letto
                const max = parseInt(bedsInput.value || 0, 10);
                const inputs = Array.from(wrapper.querySelectorAll('input[type="email"]'));
                if (max && inputs.length > max) {
                    // Rimuove gli input in eccesso se il nuovo limite è inferiore
                    inputs.slice(max).forEach(input => wrapper.removeChild(input));
                }
            }); */

            envBtn.addEventListener('click', () => {
                // Mostra il wrapper per aggiungere un nuovo ambiente
                envWrapper.classList.toggle('hidden');
            });

            envAddBtn.addEventListener('click', () => {
                // Recupera il nome dell'ambiente dal campo di input
                const envNameInput = document.getElementById('environment_name');
                const envName = envNameInput.value.trim();
                if (!envName) return; // Evita di aggiungere ambienti vuoti

                // Crea il nuovo checkbox per l'ambiente
                const colDiv = document.createElement('div');
                colDiv.className = 'col-2 form-check';

                const checkbox = document.createElement('input');
                checkbox.type = 'checkbox';
                checkbox.className = 'form-check-input';
                checkbox.id = `home_environment:${envName}`;
                checkbox.name = 'home_environments[]';
                checkbox.value = envName;
                checkbox.checked = true; // Seleziona automaticamente il nuovo ambiente

                const label = document.createElement('label');
                label.className = 'form-check-label';
                label.htmlFor = `home_environment:${envName}`;
                label.textContent = envName;

                colDiv.appendChild(checkbox);
                colDiv.appendChild(label);

                // Aggiunge il nuovo ambiente alla lista esistente
                envWrapper.before(colDiv);

                // Resetta il campo di input e nasconde il wrapper
                envNameInput.value = '';
                envWrapper.classList.toggle('hidden');
            });
        });
    </script>
@endpush

<table class="table table-striped">
    <thead>
        <tr class="text-center">
            {{-- @dd($items) --}}
            @foreach ($items[0]->getAttributes() as $key => $value)
                @if ($key === 'id' || $key === 'created_at' || $key === 'updated_at' || $key === 'home_id')
                    @continue
                @endif

                @if ($key === 'home_environment_id')
                    <th class="text-center">{{ 'Home Environment' }}</th>
                @elseif($key === 'user_id')
                    <th class="text-center">{{ 'Username' }}</th>
                @elseif($key === 'owner_id')
                    <th class="text-center">{{ 'Owner' }}</th>
                @else
                    <th>{{ ucfirst($key) }}</th>
                @endif
            @endforeach

            @if ($action)
                <th class="col-4">Azioni</th>
            @endif
        </tr>
    </thead>

    <tbody>
        @foreach ($items as $item)
            <tr>
                @foreach ($item->getAttributes() as $key => $value)
                    {{-- @dd($key, $value) --}}
                    @if ($key === 'id' || $key === 'created_at' || $key === 'updated_at' || $key === 'home_id')
                        @continue
                    @endif

                    @if (str_ends_with($key, '_id'))
                        @if ($key === 'home_environment_id')
                            <td class="text-center">{{ optional($item->homeEnvironment)->name }}</td>
                        @elseif($key === 'user_id')
                            <td class="text-center">{{ optional($item->user)->name }}</td>
                        @elseif($key === 'owner_id')
                            <td class="text-center">{{ optional($item->user)->name }}</td>
                        @endif
                    @elseif ($value === null)
                        <td class="text-center">DA INSERIRE</td>
                    @else
                        <td class="text-center">{{ $value }}</td>
                    @endif
                @endforeach

                @if ($action)
                    <td class="text-center">
                        <a class="btn btn-info btn-sm" href="{{ route($location . '.show', $item) }}">Visualizza</a>
                        <a class="btn btn-warning btn-sm" href="{{ route($location . '.edit', $item) }}">Modifica</a>
                        <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal"
                            data-bs-target="#deleteModal-{{ $item->id }}">
                            Elimina
                        </button>
                    </td>
                @endif
            </tr>

            <!-- Modal di conferma eliminazione -->
            <div class="modal fade" id="deleteModal-{{ $item->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Conferma Eliminazione</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p>Sei sicuro di voler eliminare questo ambiente?</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Chiudi</button>
                            <form method="POST" action="{{ route($location . '.destroy', $item) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Elimina</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </tbody>

</table>

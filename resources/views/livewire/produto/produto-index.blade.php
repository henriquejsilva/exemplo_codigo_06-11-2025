<div>
    <div class="mb-3">
        <input type="text" wire:model.live='search' class="form-control">
    </div>

    <div class="mt-5">
        <div class="card">
            <div class="card-body">
                <table class="table table-houver">
                    <thead>
                        <tr>
                            <th>id</th>
                            <th>nome</th>
                            <th>quantidade</th>
                            <th>valor</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($produtos as $p)
                            <tr>
                                <td>{{ $p->id }}</td>
                                <td>{{ $p->name }}</td>
                                <td>{{ $p->email }}</td>
                                <td>
                                    <a href="{{ route('produto.edit', $p->id) }}" class="btn bt-sm btn-info">Editar</a>
                                    <button wire:click='delete({{ $p->id }})'
                                        class="btn btn-danger btn-sm">Excluir</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

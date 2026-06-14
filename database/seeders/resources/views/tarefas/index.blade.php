@extends('layouts.app')

@section('content')

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Tarefas</h2>
    <a href="{{ route('tarefas.create') }}" class="btn btn-primary">Nova Tarefa</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">

        <form method="GET" action="{{ route('tarefas.index') }}" class="mb-3">
            <div class="row">
                <div class="col-md-4">
                    <select name="status" class="form-control" onchange="this.form.submit()">
                        <option value="">Todos os Status</option>
                        <option value="pendente" {{ request('status') == 'pendente' ? 'selected' : '' }}>
                            Pendente
                        </option>
                        <option value="em_andamento" {{ request('status') == 'em_andamento' ? 'selected' : '' }}>
                            Em Andamento
                        </option>
                        <option value="concluida" {{ request('status') == 'concluida' ? 'selected' : '' }}>
                            Concluída
                        </option>
                    </select>
                </div>
            </div>
        </form>

        <table class="table table-striped">

            <thead>
                <tr>
                    <th>Título</th>
                    <th>Descrição</th>
                    <th>Status</th>
                    <th>Prioridade</th>
                    <th>Data Limite</th>
                    <th width="180">Ações</th>
                </tr>
            </thead>

            <tbody>

            @foreach($tarefas as $tarefa)

                <tr>

                    <td>{{ $tarefa->titulo }}</td>

                    <td>{{ $tarefa->descricao }}</td>

                    <td>

                        @if($tarefa->status == 'pendente')
                            <span class="badge bg-secondary">Pendente</span>
                        @elseif($tarefa->status == 'em_andamento')
                            <span class="badge bg-primary">Em Andamento</span>
                        @else
                            <span class="badge bg-success">Concluída</span>
                        @endif

                    </td>

                    <td>

                        @if($tarefa->prioridade == 'alta')
                            <span class="badge bg-danger">Alta</span>
                        @elseif($tarefa->prioridade == 'media')
                            <span class="badge bg-warning text-dark">Média</span>
                        @else
                            <span class="badge bg-success">Baixa</span>
                        @endif

                    </td>

                    <td>
                        {{ $tarefa->data_limite ? \Carbon\Carbon::parse($tarefa->data_limite)->format('d/m/Y') : '-' }}
                    </td>

                    <td>

                        <a href="{{ route('tarefas.edit', $tarefa->id) }}"
                           class="btn btn-warning btn-sm">
                            Editar
                        </a>

                        <form action="{{ route('tarefas.destroy', $tarefa->id) }}"
                              method="POST"
                              class="d-inline"
                              onsubmit="return confirm('Deseja realmente excluir esta tarefa?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-danger btn-sm">
                                Excluir
                            </button>

                        </form>

                    </td>

                </tr>

            @endforeach

            </tbody>

        </table>

    </div>
</div>

@endsection
@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Tarefas</h2>

    <a href="{{ route('tarefas.create') }}" class="btn btn-primary">
        Nova Tarefa
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Título</th>
                    <th>Status</th>
                    <th>Prioridade</th>
                    <th>Data Limite</th>
                    <th>Ações</th>
                </tr>
            </thead>

            <tbody>
            @foreach($tarefas as $tarefa)
                <tr>
                    <td>{{ $tarefa->titulo }}</td>
                    <td>{{ $tarefa->status }}</td>
                    <td>{{ $tarefa->prioridade }}</td>
                    <td>{{ $tarefa->data_limite }}</td>

                    <td>
                        <a href="{{ route('tarefas.edit', $tarefa->id) }}"
                           class="btn btn-warning btn-sm">
                            Editar
                        </a>

                        <form action="{{ route('tarefas.destroy', $tarefa->id) }}"
                              method="POST"
                              class="d-inline">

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
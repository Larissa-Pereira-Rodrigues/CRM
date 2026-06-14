@extends('layouts.app')

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-body">

        <h1 class="mb-4">Nova Tarefa</h1>

        <form action="{{ route('tarefas.store') }}" method="POST">

            @csrf

            <div class="mb-3">
                <label>Título</label>
                <input type="text"
                       name="titulo"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label>Descrição</label>
                <textarea name="descricao"
                          class="form-control"
                          rows="4"></textarea>
            </div>

            <div class="mb-3">
                <label>Status</label>

                <select name="status" class="form-control">
                    <option value="pendente">Pendente</option>
                    <option value="em_andamento">Em andamento</option>
                    <option value="concluida">Concluída</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Prioridade</label>

                <select name="prioridade" class="form-control">
                    <option value="baixa">Baixa</option>
                    <option value="media">Média</option>
                    <option value="alta">Alta</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Data Limite</label>

                <input type="date"
                       name="data_limite"
                       class="form-control">
            </div>

            <button type="submit" class="btn btn-success">
                Salvar
            </button>

        </form>

    </div>
</div>

@endsection
<div class="mt-5">
    @if(session()->has('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{session('success')}}
        <button type="button" class="btn-close" data-bs-dismis="alert" 
        aria-label="close">
        </button>
    </div>

    @endif

    <div class="card">
        <div class="card-body">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nome</th>
                        <th>CPF</th>
                        <th>Email</th>
                        <th>Senha</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($funcionarios as $f)
                    <tr>
                        <td>{{$f->id}}</td>
                        <td>{{$f->nome}}</td>
                        <td>{{$f->cpf}}</td>
                        <td>{{$f->email}}</td>
                        <td>{{$f->senha}}</td>
                        <td>
                            <a href="{{route('Funcionario.editar', ['id'=> $f->id])}}"
                                class="btn btn-primary btn-sm">Editar</a>

                                

                                <button wire:click="delete({{$f->id}})"
                                    class="btn btn-danger btn-sm">
                                        Excluir
                                </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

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
                        <th>Endereço</th>
                        <th>Telefone</th>
                        <th>CPF</th>
                        <th>Email</th>
                        <th>Senha</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($clientes as $c)
                    <tr>
                        <td>{{$c->id}}</td>
                        <td>{{$c->nome}}</td>
                        <td>{{$c->endereco}}</td>
                        <td>{{$c->telefone}}</td>
                        <td>{{$c->cpf}}</td>
                        <td>{{$c->email}}</td>
                        <td>{{$c->senha}}</td>
                        <td>
                            <a href="{{route('Cliente.editar', ['id'=> $c->id])}}"
                                class="btn btn-primary btn-sm">Editar</a>

                                

                                <button wire:click="delete({{$c->id}})"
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

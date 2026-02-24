<div class="mt-5">
    <div class="card">
        <h5 class="card-header"> Cadastro de Cliente</h5>
        <div class="card-body">
            <form wire.submit.prevent="update">
                <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Nome</label>
           <input type="text" class="form-control" id="nome" name="nome" placeholder="Nome..."
            wire:model="nome">
                </div>
                <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label">Endereço</label>
                <input type="text" class="form-control" id="endereco" name="endereco"
                wire:model="endereco">
                </div>
                <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label">Telefone</label>
                <input type="text" class="form-control" id="telefone"
                name="telefone" wire:model="telefone">
                    </div>
                    <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label">CPF</label>
                <input type="text" class="form-control" id="CPF"
                name="CPF" wire:model="cpf">
                    </div>
                    <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label">Email</label>
                <input type="text" class="form-control" id="email" name="email"
                wire:model="email">
                    </div>
                    <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label">Senha</label>
                <input type="password" class="form-control" id="senha"
                name="senha" wire:model="senha">
                    </div>
               
                 <button type="submit" class="btn btn-primary">Salvar</button>
            </form>
        </div>
    </div>
</div>
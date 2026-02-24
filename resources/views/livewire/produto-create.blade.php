<div class="mt-5">
    <div class="card">
        <h5 class="card-header"> Cadastro de Produtos</h5>
        <div class="card-body">
            <form wire.submit.prevent="store">
                <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Nome</label>
            <input type="text" class="form-control" id="nome" name="nome" placeholder="Nome..."
            wire:model="nome">
                </div>
                <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label">Ingredientes</label>
                <input type="text" class="form-control" id="ingredientes" name="ingredientes" placeholder=""
            wire:model="ingredientes">
                </div>
                <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label">Valor</label>
                <input type="text" class="form-control" id="valor" name="Valor" placeholder=""
            wire:model="valor">
                    </div>
               
                 <button type="submit" class="btn btn-primary">Salvar</button>
            </form>
        </div>
    </div>
</div>
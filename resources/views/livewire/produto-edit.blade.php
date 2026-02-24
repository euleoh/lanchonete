<div class="mt-5">
    <div class="card">
        <h5 class="card-header"> Cadastro de Produtos</h5>
        <div class="card-body">
            <form wire.submit.prevent="update">
                <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Nome</label>
            <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
            <div id="emailHelp" class="form-text"></div>
                </div>
                <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label">Ingredientes</label>
                <input type="password" class="form-control" id="exampleInputPassword1">
                </div>
                <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label">Valor</label>
                <input type="password" class="form-control" id="exampleInputPassword1">
                    </div>
               
                 <button type="submit" class="btn btn-primary">Salvar</button>
            </form>
        </div>
    </div>
</div>
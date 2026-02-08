<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card-custom">

                <h2 class="mb-4 text-center">Novo Usuário</h2>

                <form action="?page=salvar" method="POST">
                    <input type="hidden" name="acao" value="cadastrar">

                    <div class="mb-3">
                        <label class="form-label">Nome</label>
                        <input type="text" name="nome" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">E-mail</label>
                        <input type="email" name="email" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Senha</label>
                        <input type="password" name="senha" class="form-control">
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Data de Nascimento</label>
                        <input type="date" name="data_nasc" class="form-control">
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            Cadastrar
                        </button>
                    </div>
                </form>

            </div>

        </div>
    </div>
</div>

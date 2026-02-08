<div class="container">
    <h1 class="text-center mb-4">Editar Usuário</h1>

    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">

            <?php
                $sql = "SELECT * FROM usuarios WHERE id=".$_REQUEST["id"];
                $res = $conn->query($sql);
                $row = $res->fetch_object();
            ?>

            <div class="card-custom p-4">
                <form action="?page=salvar" method="POST">
                    <input type="hidden" name="acao" value="editar">
                    <input type="hidden" name="id" value="<?php print $row->id; ?>">

                    <div class="mb-3">
                        <label class="form-label">Nome</label>
                        <input type="text" name="nome" 
                               value="<?php print $row->nome; ?>" 
                               class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" 
                               value="<?php print $row->email; ?>" 
                               class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Senha</label>
                        <input type="password" name="senha" 
                               class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Data de Nascimento</label>
                        <input type="date" name="data_nasc" 
                               value="<?php print $row->data_nasc; ?>" 
                               class="form-control">
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-primary">
                            Enviar
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

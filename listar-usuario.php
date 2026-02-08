<h1 class="text-center mb-4">Lista de Usuários</h1>

<div class="row justify-content-center">
    <div class="col-md-10 col-lg-8">

<?php
    $sql = "SELECT * FROM usuarios ORDER BY id ASC";
    $res = $conn->query($sql);
    $qtd = $res->num_rows;

    if($qtd > 0){

        print "<div class='card-custom'>";
        print "<table class='table table-hover table-striped table-bordered text-center align-middle'>";
        print "<thead>";
        print "<tr>";
        print "<th>#</th>";
        print "<th>Nome</th>";
        print "<th>E-mail</th>";
        print "<th>Data de Nascimento</th>";
        print "<th>Ações</th>";
        print "</tr>";
        print "</thead>";
        print "<tbody>";

        $contador = 1;

        while($row = $res->fetch_object()){
            print "<tr>";
            print "<td>".$contador++."</td>";
            print "<td>".$row->nome."</td>";
            print "<td>".$row->email."</td>";
            print "<td>".$row->data_nasc."</td>";
            print "<td>
                <button 
                    onclick=\"location.href='?page=editar&id=".$row->id."'\" 
                    class='btn btn-success btn-sm'>
                    Editar
                </button>

                <button 
                    onclick=\"if(confirm('Tem certeza que deseja excluir?')){
                        location.href='?page=salvar&acao=excluir&id=".$row->id."';
                    }\" 
                    class='btn btn-danger btn-sm'>
                    Excluir
                </button>
            </td>";
            print "</tr>";
        }

        print "</tbody>";
        print "</table>";
        print "</div>";

    } else {
        print "<p class='alert alert-danger text-center'>Não encontrou resultados!</p>";
    }
?>

    </div>
</div>

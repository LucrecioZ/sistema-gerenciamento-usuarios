<?php
switch ($_REQUEST["acao"]) {

    case 'cadastrar':
        $nome = $_POST['nome'];
        $email = $_POST['email'];
        $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);
        $data_nasc = $_POST['data_nasc'];

        $sql = "INSERT INTO usuarios (nome, email, senha, data_nasc) 
                VALUES ('{$nome}', '{$email}', '{$senha}', '{$data_nasc}')";

        $res = $conn->query($sql);

        if ($res) {
            echo "<script>alert('Cadastro com sucesso');</script>";
        } else {
            echo "<script>alert('Não foi possível cadastrar');</script>";
        }

        echo "<script>location.href='?page=listar';</script>";
        break;

    case 'editar':
        $nome = $_POST['nome'];
        $email = $_POST['email'];
        $data_nasc = $_POST['data_nasc'];

        // Atualiza senha só se foi informada
        if (!empty($_POST['senha'])) {
            $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);
            $sql = "UPDATE usuarios 
                    SET nome='{$nome}', email='{$email}', senha='{$senha}', data_nasc='{$data_nasc}'
                    WHERE id=".$_REQUEST["id"];
        } else {
            $sql = "UPDATE usuarios 
                    SET nome='{$nome}', email='{$email}', data_nasc='{$data_nasc}'
                    WHERE id=".$_REQUEST["id"];
        }

        $res = $conn->query($sql);

        if ($res) {
            echo "<script>alert('Editado com sucesso');</script>";
        } else {
            echo "<script>alert('Não foi possível editar');</script>";
        }

        echo "<script>location.href='?page=listar';</script>";
        break;

    case 'excluir':
        $sql = "DELETE FROM usuarios WHERE id=".$_REQUEST["id"];

        $res = $conn->query($sql);

        if ($res) {
            echo "<script>alert('Excluído com sucesso');</script>";
        } else {
            echo "<script>alert('Não foi possível excluir');</script>";
        }

        echo "<script>location.href='?page=listar';</script>";
        break;

    default:
        echo "<script>alert('Ação inválida');</script>";
        break;
}

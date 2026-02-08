<!doctype html>
<html lang="pt-BR">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cadastro</title>
   <link href="css/bootstrap.min.css" rel="stylesheet">
   <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
   <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
   <link href="css/style.css" rel="stylesheet">
  

  </head>

  <body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Cadastro</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
             <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="?page=novo">Novo Usuário</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="?page=listar">Listar Usuários</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

   <div class="container">
    <div class="row">
      <div class="col mt-5">
        <?php
          include("config.php");
      switch(@$_REQUEST["page"]){
        case "novo":
          include("novo-usuario.php");
        break;
        case "listar":
          include("listar-usuario.php");
        break;
        case "salvar":
         include("salvar-usuario.php");
         break;
         case "editar":
         include("editar-usuario.php");
         break;
        default:
          print '
            <div class="home-box">
               <h1>Sistema de Cadastro de Usuários</h1>
                 <p>
                     Este projeto foi desenvolvido com o objetivo de praticar a criação
                     de um CRUD completo, usei as tecnologias PHP, MySQL, CSS, Bootstrap e XAMPP(Apache e SQL), seguindo a ideia do professor Eliel e tambem os conhecimentos que eu ja tinha de HTML, CSS e Banco de Dados.
                 </p>
                  <p>
                     A aplicação permite cadastrar, listar, editar e excluir usuários,
                     aplicando conceitos fundamentais de desenvolvimento web,
                     organização de código e integração com banco de dados.
                  </p>
             </div>';
        break;

          
      }
      ?>
      </div> 
    </div> 
  </div> 

    <script src="js/bootstrap.bundle.min.js"></script>
  </body>
</html>
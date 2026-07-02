<?php
//iniciando sessão
session_start();
//incluindo conexão com o banco de dados
include 'connection.php';
//verificando se o ID do dono_app foi passado como parâmetro
$id_dono_app = $_GET['id_dono_app'];
//verificando se o ID do dono_app existe
if(isset($id_dono_app)){
    //excluir o dono_app do banco de dados
    $sql = "DELETE FROM dono_app WHERE id_dono_app = :id_dono_app";
    //preparando a consulta SQL
    $stmt = $pdo->prepare($sql);
    //vinculando o parâmetro ID do dono_app
    $stmt->bindParam(':id_dono_app', $id_dono_app);
    //executando a consulta SQL
    if($stmt->execute()){
        echo"
        <script>
            alert('Usuário excluído com sucesso.');
            window.location.href = 'adm_logado.php';
        </script>";
    }else{ 
        echo"
        <script>
            alert('Usuário não excluído.');
            window.location.href = 'adm_logado.php';
        </script>";
    }
}

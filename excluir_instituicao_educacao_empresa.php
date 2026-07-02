<?php
//iniciando sessão
session_start();
//incluindo conexão com o banco de dados
include 'connection.php';
//verificando se o ID do dono_app foi passado como parâmetro
$id_instituicao_educacao = $_GET['id_instituicao_educacao'];
//verificando se o ID do dono_app existe
if(isset($id_instituicao_educacao)){
    //excluir o dono_app do banco de dados
    $sql = "DELETE FROM instituicao_educacao WHERE id_instituicao_educacao = :id_instituicao_educacao";
    //preparando a consulta SQL
    $stmt = $pdo->prepare($sql);
    //vinculando o parâmetro ID do dono_app
    $stmt->bindParam(':id_instituicao_educacao', $id_instituicao_educacao);
    //executando a consulta SQL
    if($stmt->execute()){
        echo"
        <script>
            alert('Instituição de Educação excluída com sucesso.');
            window.location.href = 'gerenciar_instituicao_educacao_empresa.php';
        </script>";
    }else{ 
        echo"
        <script>
            alert('Instituição de Educação não excluída.');
            window.location.href = 'gerenciar_instituicao_educacao_empresa.php';
        </script>";
    }
}

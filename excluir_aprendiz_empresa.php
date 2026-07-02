<?php
//iniciando sessão
session_start();
//incluindo conexão com o banco de dados
include 'connection.php';
//verificando se o ID do aluno foi passado como parâmetro
$id_aluno = $_GET['id_aluno'];
//verificando se o ID do aluno existe
if(isset($id_aluno)){
    //excluir o aluno do banco de dados
    $sql = "DELETE FROM aluno WHERE id_aluno = :id_aluno";
    //preparando a consulta SQL
    $stmt = $pdo->prepare($sql);
    //vinculando o parâmetro ID do aluno
    $stmt->bindParam(':id_aluno', $id_aluno);
    //executando a consulta SQL
    if($stmt->execute()){
        echo"
        <script>
            alert('Aprendiz excluído com sucesso.');
            window.location.href = 'gerenciar_aprendiz_empresa.php';
        </script>";
    }else{ 
        echo"
        <script>
            alert('Aprendiz não excluído.');
            window.location.href = 'gerenciar_aprendiz_empresa.php';
        </script>";
    }
}

<?php
//iniciando sessão
session_start();
//incluindo conexão com o banco de dados
include 'connection.php';
//verificando se o ID da empresa foi passado como parâmetro
$id_empresa = $_GET['id_empresa'];
//verificando se o ID da empresa existe
if(isset($id_empresa)){
    //excluir a empresa do banco de dados
    $sql = "DELETE FROM empresa WHERE id_empresa = :id_empresa";
    //preparando a consulta SQL
    $stmt = $pdo->prepare($sql);
    //vinculando o parâmetro ID da empresa
    $stmt->bindParam(':id_empresa', $id_empresa);
    //executando a consulta SQL
    if($stmt->execute()){
        echo"
        <script>
            alert('Empresa excluída com sucesso.');
            window.location.href = 'gerenciar_empresa.php';
        </script>";
    }else{ 
        echo"
        <script>
            alert('Empresa não excluída.');
            window.location.href = 'gerenciar_empresa.php';
        </script>";
    }
}

<?php
    //iniciando sessão
    session_start(); 
    //incluindo conexão com o banco de dados
    include 'connection.php';
    //verificando se o método de requisição é POST
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        //Recebendo os dados do formulário
        $nome_empresa = $_POST['nome_empresa'];
        $cnpj = $_POST['cnpj'];
        $email = $_POST['email']; 
        $id_empresa = $_POST['id_empresa'];
        //atualizando os dados no banco de dados
        $sql = "UPDATE empresa SET nome_empresa = :nome_empresa, cnpj = :cnpj, email = :email WHERE id_empresa = :id_empresa";
        //preparando a consulta SQL
        $stmt = $pdo->prepare($sql);
        //vinculando os parâmetros da consulta SQL
        $stmt->bindParam(':nome_empresa', $nome_empresa);
        $stmt->bindParam(':cnpj', $cnpj);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':id_empresa', $id_empresa);
        //executando a consulta SQL
        $stmt->execute();
        //verificando se a atualização foi bem sucedida
        if($stmt->rowCount() == 1){
            echo "  <script>
                        alert('Empresa atualizada com sucesso.'); 
                        window.location.href = 'gerenciar_empresa_logada.php';
                    </script>
                ";
        }else{
            echo "  <script>
                        alert('Erro ao atualizar empresa.'); 
                        window.location.href = 'gerenciar_empresa_logada.php';
                    </script>
                ";
        }
    }
?>

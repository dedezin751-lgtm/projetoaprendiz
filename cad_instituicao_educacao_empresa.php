<?php
    //iniciando sessão
    session_start();
    //incluindo conexão com o banco de dados
    include 'connection.php';
    //verificando se o método de requisição é POST
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        //Recebendo os dados do formulário
        $nome_instituicao = $_POST['nome_instituicao'];
        $cnpj_instituicao = $_POST['cnpj_instituicao'];
        $cod_turma = $_POST['cod_turma'];
        $id_empresa = $_POST['id_empresa']; 
        $id_empresa = $_SESSION['id_empresa']; 
        //inserindo os dados no banco de dados
        $sql = "INSERT INTO instituicao_educacao (nome_instituicao,cnpj_instituicao,cod_turma,id_empresa) VALUES (:nome_instituicao,:cnpj_instituicao,:cod_turma,:id_empresa)";
        //preparando a consulta SQL
        $stmt = $pdo->prepare($sql);
        //vinculando os parâmetros da consulta SQL
        $stmt->bindParam(':nome_instituicao', $nome_instituicao);
        $stmt->bindParam(':cnpj_instituicao', $cnpj_instituicao);
        $stmt->bindParam(':cod_turma', $cod_turma);
        $stmt->bindParam(':id_empresa', $id_empresa);
        //executando a consulta SQL
        $stmt->execute();
        //verificando se a inserção foi bem sucedida
        if($stmt->rowCount() == 1){
            echo "  <script>
                        alert('Instituição de Educação cadastrado com sucesso.'); 
                        window.location.href = 'gerenciar_instituicao_educacao_empresa.php';
                    </script>
                ";
        }else{
            echo "  <script>
                        alert('Erro ao cadastrar Instituição de Educação.'); 
                        window.location.href = 'gerenciar_instituicao_educacao_empresa.php';
                    </script>
                ";
        }

    }
?>
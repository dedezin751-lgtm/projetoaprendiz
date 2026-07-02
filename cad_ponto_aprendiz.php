<?php
    //iniciando sessão
    session_start();
    //incluindo conexão com o banco de dados
    include 'connection.php';
    //verificando se o método de requisição é POST
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        //Recebendo os dados do formulário
        $id_aluno = $_POST['id_aluno'];
        $nome = $_POST['nome'];
        $nome_empresa = $_POST['nome_empresa'];
        $id_empresa = $_POST['id_empresa']; 
        $nome_instituicao = $_POST['nome_instituicao']; 
        $localizacao = $_POST['localizacao']; 
        //inserindo os dados no banco de dados
        $sql = "INSERT INTO ponto (id_aluno,nome,nome_empresa,id_empresa,nome_instituicao,localizacao) VALUES (:id_aluno,:nome,:nome_empresa,:id_empresa,:nome_instituicao,:localizacao)";
        //preparando a consulta SQL
        $stmt = $pdo->prepare($sql);
        //vinculando os parâmetros da consulta SQL
        $stmt->bindParam(':id_aluno', $id_aluno);
        $stmt->bindParam(':nome', $nome);
        $stmt->bindParam(':nome_empresa', $nome_empresa);
        $stmt->bindParam(':id_empresa', $id_empresa);
        $stmt->bindParam(':nome_instituicao', $nome_instituicao);
        $stmt->bindParam(':localizacao', $localizacao);
        //executando a consulta SQL
        $stmt->execute();
        //verificando se a inserção foi bem sucedida
        if($stmt->rowCount() == 1){
            echo "  <script>
                        alert('Ponto registrado com sucesso.'); 
                        window.location.href = 'aprendiz.php';
                    </script>
                ";
        }else{
            echo "  <script>
                        alert('Ponto não registrado, tente novamente'); 
                        window.location.href = 'aprendiz.php';
                    </script>
                ";
        }

    }
?>
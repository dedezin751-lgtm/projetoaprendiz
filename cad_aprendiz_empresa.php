<?php
    //iniciando sessão
    session_start();
    //incluindo conexão com o banco de dados
    include 'connection.php';
    //verificando se o método de requisição é POST
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        //Recebendo os dados do formulário
        $nome_aluno = $_POST['nome_aluno'];
        $cpf = $_POST['cpf'];
        $email = $_POST['email'];
        $senha_aluno = $_POST['senha_aluno']; 
        $id_empresa = $_SESSION['id_empresa'];
        $id_instituicao_educacao = $_POST['id_instituicao_educacao']; 
        $senha_cripto = sha1($senha_aluno); 
        //inserindo os dados no banco de dados
        $sql = "INSERT INTO aluno (nome_aluno,cpf,email,senha_aluno,id_empresa,id_instituicao_educacao) 
        VALUES (:nome_aluno,:cpf,:email,:senha_aluno,:id_empresa,:id_instituicao_educacao)";
        //preparando a consulta SQL
        $stmt = $pdo->prepare($sql);
        //vinculando os parâmetros da consulta SQL
        $stmt->bindParam(':nome_aluno', $nome_aluno);
        $stmt->bindParam(':cpf', $cpf);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':senha_aluno', $senha_cripto);
        $stmt->bindParam(':id_empresa', $id_empresa);
        $stmt->bindParam(':id_instituicao_educacao', $id_instituicao_educacao);
        //executando a consulta SQL
        $stmt->execute();
        //verificando se a inserção foi bem sucedida
        if($stmt->rowCount() == 1){
            echo "  <script>
                        alert('Aprendiz cadastrado com sucesso.'); 
                        window.location.href = 'gerenciar_aprendiz_empresa.php';
                    </script>
                ";
        }else{
            echo "  <script>
                        alert('Erro ao cadastrar Aprendiz.'); 
                        window.location.href = 'gerenciar_aprendiz_empresa.php';
                    </script>
                ";
        }

    }
?>
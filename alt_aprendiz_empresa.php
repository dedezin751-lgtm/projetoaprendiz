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
        $id_aluno = $_POST['id_aluno'];
        $id_empresa = $_POST['id_empresa'];
        $id_instituicao_educacao = $_POST['id_instituicao_educacao'];
        //atualizando os dados no banco de dados
        $sql = "UPDATE aluno 
        SET 
        nome_aluno = :nome_aluno, 
        cpf = :cpf,
        email = :email,
        id_empresa = :id_empresa,
        id_instituicao_educacao = :id_instituicao_educacao
        WHERE id_aluno = :id_aluno";
        //preparando a consulta SQL
        $stmt = $pdo->prepare($sql);
        //vinculando os parâmetros da consulta SQL
        $stmt->bindParam(':nome_aluno', $nome_aluno);
        $stmt->bindParam(':cpf', $cpf);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':id_aluno', $id_aluno);
        $stmt->bindParam(':id_empresa', $id_empresa);
        $stmt->bindParam(':id_instituicao_educacao', $id_instituicao_educacao);
        //executando a consulta SQL
        $stmt->execute();
        //verificando se a atualização foi bem sucedida
        if($stmt->rowCount() == 1){
            echo "  <script>
                        alert('Aprendiz atualizado com sucesso.'); 
                        window.location.href = 'gerenciar_aprendiz_empresa.php';
                    </script>
                ";
        }else{
            echo "  <script>
                        alert('Erro ao atualizar Aprendiz.'); 
                        window.location.href = 'gerenciar_aprendiz_empresa.php';
                    </script>
                ";
        }
    }
?>

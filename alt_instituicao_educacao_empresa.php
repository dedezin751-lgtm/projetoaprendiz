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
        $id_instituicao_educacao = $_POST['id_instituicao_educacao']; 
        $id_empresa = $_POST['id_empresa']; 
        //atualizando os dados no banco de dados
        $sql = "UPDATE instituicao_educacao SET nome_instituicao = :nome_instituicao, cnpj_instituicao = :cnpj_instituicao, cod_turma = :cod_turma, id_empresa = :id_empresa WHERE id_instituicao_educacao = :id_instituicao_educacao";
        //preparando a consulta SQL
        $stmt = $pdo->prepare($sql);
        //vinculando os parâmetros da consulta SQL
        $stmt->bindParam(':nome_instituicao', $nome_instituicao);
        $stmt->bindParam(':cnpj_instituicao', $cnpj_instituicao);
        $stmt->bindParam(':cod_turma', $cod_turma);
        $stmt->bindParam(':id_instituicao_educacao', $id_instituicao_educacao);
        $stmt->bindParam(':id_empresa', $id_empresa);
        //executando a consulta SQL
        $stmt->execute();
        //verificando se a atualização foi bem sucedida
        if($stmt->rowCount() == 1){
            echo "  <script>
                        alert('Instituição de Educação atualizada com sucesso.'); 
                        window.location.href = 'gerenciar_instituicao_educacao_empresa.php';
                    </script>
                ";
        }else{
            echo "  <script>
                        alert('Erro ao atualizar Instituição de Educação.'); 
                        window.location.href = 'gerenciar_instituicao_educacao_empresa.php';
                    </script>
                ";
        }
    }
?>

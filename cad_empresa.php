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
        $senha_empresa = $_POST['senha_empresa']; 
        $id_dono_app = $_POST['id_dono_app']; 
        $senha_hash = sha1($senha_empresa);
        //inserindo os dados no banco de dados
        $sql = "INSERT INTO empresa (nome_empresa,cnpj,email,senha_empresa,id_dono_app) VALUES (:nome_empresa,:cnpj,:email,:senha_empresa,:id_dono_app)";
        //preparando a consulta SQL
        $stmt = $pdo->prepare($sql);
        //vinculando os parâmetros da consulta SQL
        $stmt->bindParam(':nome_empresa', $nome_empresa);
        $stmt->bindParam(':cnpj', $cnpj);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':senha_empresa', $senha_hash);
        $stmt->bindParam(':id_dono_app', $id_dono_app);
        //executando a consulta SQL
        $stmt->execute();
        //verificando se a inserção foi bem sucedida
        if($stmt->rowCount() == 1){
            echo "  <script>
                        alert('Empresa cadastrado com sucesso.'); 
                        window.location.href = 'gerenciar_empresa.php';
                    </script>
                ";
        }else{
            echo "  <script>
                        alert('Erro ao cadastrar empresa.'); 
                        window.location.href = 'gerenciar_empresa.php';
                    </script>
                ";
        }

    }
?>
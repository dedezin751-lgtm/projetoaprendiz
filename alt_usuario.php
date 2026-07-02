<?php
    //iniciando sessão
    session_start(); 
    //incluindo conexão com o banco de dados
    include 'connection.php';
    //verificando se o método de requisição é POST
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        //Recebendo os dados do formulário
        $nome = $_POST['nome_usuario'];
        $email = $_POST['email']; 
        $id_dono_app = $_POST['id_dono_app'];
        //atualizando os dados no banco de dados
        $sql = "UPDATE dono_app SET nome_usuario = :nome_usuario, email = :email WHERE id_dono_app = :id_dono_app";
        //preparando a consulta SQL
        $stmt = $pdo->prepare($sql);
        //vinculando os parâmetros da consulta SQL
        $stmt->bindParam(':nome_usuario', $nome);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':id_dono_app', $id_dono_app);
        //executando a consulta SQL
        $stmt->execute();
        //verificando se a atualização foi bem sucedida
        if($stmt->rowCount() == 1){
            echo "  <script>
                        alert('Usuário atualizado com sucesso.'); 
                        window.location.href = 'adm_logado.php';
                    </script>
                ";
        }else{
            echo "  <script>
                        alert('Erro ao atualizar usuário.'); 
                        window.location.href = 'adm_logado.php';
                    </script>
                ";
        }
    }
?>

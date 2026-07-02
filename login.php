<?php
    //iniciando sessão
    session_start();
    //incluindo conexão com o banco de dados
    include 'connection.php';
    //verificando se o método de requisição é POST
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        //echo "Método de requisição POST recebido.";
        //recebendo os dados do formulário
        $tipo = $_POST['tipo'];
        if($tipo==2){
            $email = $_POST['email'];
            $senha = $_POST['senha'];
            //hash da senha usando sha1
            $senha_hash = sha1($senha);
            //verificando se o usuário existe no banco de dados
            $sql = "SELECT * FROM empresa WHERE email = :email AND senha_empresa = :senha";
            //preparando a consulta SQL
            $stmt = $pdo->prepare($sql);
            //vinculando os parâmetros da consulta SQL
            $stmt->bindParam(':email', $email); 
            $stmt->bindParam(':senha', $senha_hash);
            //executando a consulta SQL
            $stmt->execute();
            //verificando se o usuário existe
            if($stmt->rowCount() == 1){
                $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
                //armazenar os dados do usuário na sessão
                $_SESSION['id_empresa'] = $usuario['id_empresa'];
                $_SESSION['nome_empresa'] = $usuario['nome_empresa'];
                $_SESSION['email'] = $usuario['email'];
                $_SESSION['nome'] = $usuario['nome_empresa'];
                $_SESSION['tipo'] = 2;
                header('Location: logado.php');
                exit();
            }else{
                echo "  <script>
                            alert('E-mail ou senha inválidos.'); 
                            window.location.href = 'index.php';
                        </script>
                    ";
            }
        }else if($tipo==1){
            $email_aluno = $_POST['email'];
            $senha_aluno = $_POST['senha'];

            $senha_hash = sha1($senha_aluno);

            $sql = "SELECT 
                        a.id_aluno,
                        a.nome_aluno,
                        a.email AS email_aluno,
                        a.senha_aluno,
                        e.nome_empresa,
                        ie.nome_instituicao,
                        ie.cod_turma,
                        ie.id_empresa, 
                        ie.id_instituicao_educacao
                    FROM aluno a
                    LEFT JOIN empresa e 
                        ON e.id_empresa = a.id_empresa
                    LEFT JOIN instituicao_educacao ie 
                        ON ie.id_instituicao_educacao = a.id_instituicao_educacao
                    WHERE a.email = :email_aluno 
                    AND a.senha_aluno = :senha_aluno
            ";

            $stmt = $pdo->prepare($sql);

            $stmt->bindParam(':email_aluno', $email_aluno);
            $stmt->bindParam(':senha_aluno', $senha_hash);

            $stmt->execute();

            if($stmt->rowCount() == 1){

                $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

                $_SESSION['id_empresa'] = $usuario['id_empresa'];
                $_SESSION['nome_empresa'] = $usuario['nome_empresa'];
                $_SESSION['id_instituicao_educacao'] = $usuario['id_instituicao_educacao'];
                $_SESSION['nome_instituicao'] = $usuario['nome_instituicao'];
                $_SESSION['id_aluno'] = $usuario['id_aluno'];
                $_SESSION['nome_aluno'] = $usuario['nome_aluno'];
                $_SESSION['email_aluno'] = $usuario['email_aluno'];
                $_SESSION['email'] = $usuario['email_aluno'];
                $_SESSION['nome'] = $usuario['nome_aluno'];
                $_SESSION['cod_turma'] = $usuario['cod_turma'];
                $_SESSION['tipo'] = 1;

                header('Location: aprendiz.php');
                exit();

            }else{
                echo "  <script>
                            alert('E-mail ou senha inválidos.'); 
                            window.location.href = 'index.php';
                        </script>
                    ";
                
            }
            
        }else if($tipo==3){
            //echo "Método de requisição POST recebido.";
            //recebendo os dados do formulário
            $email = $_POST['email'];
            $senha = $_POST['senha'];
            //hash da senha usando sha1
            $senha_hash = sha1($senha);
            //verificando se o usuário existe no banco de dados
            $sql = "SELECT * FROM dono_app WHERE email = :email AND senha = :senha";
            //preparando a consulta SQL
            $stmt = $pdo->prepare($sql);
            //vinculando os parâmetros da consulta SQL
            $stmt->bindParam(':email', $email); 
            $stmt->bindParam(':senha', $senha_hash);
            //executando a consulta SQL
            $stmt->execute();
            //verificando se o usuário existe
            if($stmt->rowCount() == 1){
                $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
                //armazenar os dados do usuário na sessão
                $_SESSION['id_dono_app'] = $usuario['id_dono_app'];
                $_SESSION['nome'] = $usuario['nome_usuario'];
                $_SESSION['email'] = $usuario['email'];
                $_SESSION['tipo'] = 3;
                header('Location: adm_logado.php');
            }else{
                echo "  <script>
                            alert('E-mail ou senha inválidos.'); 
                            window.location.href = 'index.php';
                        </script>
                    ";
            }
        }
        
    }else{
        echo "  <script>
                    alert('Erro, procure o administrador do sistema.'); 
                    window.location.href = 'index.php';
                </script>
            ";
    }
?>

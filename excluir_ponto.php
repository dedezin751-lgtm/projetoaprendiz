<?php
    // iniciando sessão
    session_start();

    // incluindo conexão com o banco de dados
    include 'connection.php';

    // verificando se o método é POST
    if ($_SERVER['REQUEST_METHOD'] == 'GET') {

        // recebendo dados do formulário
        $id_ponto = $_GET['id_ponto'];
        $status = 2;

        // SQL
        $sql = "UPDATE ponto 
                SET status = :status 
                WHERE id_ponto = :id_ponto";

        // preparando
        $stmt = $pdo->prepare($sql);

        // bind dos parâmetros
        $stmt->bindParam(':status', $status, PDO::PARAM_INT);
        $stmt->bindParam(':id_ponto', $id_ponto, PDO::PARAM_INT);

        // executando
        if ($stmt->execute()) {

            echo "
                <script>
                    alert('Recusa realizada com sucesso.');
                    window.location.href = 'ponto_aprendiz_empresa.php';
                </script>
            ";

        } else {

            echo "
                <script>
                    alert('Ponto não aprovado.');
                    window.location.href = 'ponto_aprendiz_empresa.php';
                </script>
            ";
        }
    }
?>
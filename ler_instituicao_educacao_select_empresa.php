<?php
    //iniciando sessão
    //session_start();
    //incluindo conexão com o banco de dados
    include 'connection.php';
    //selecionando os cargos do banco de dados
    $sql = "SELECT * FROM instituicao_educacao where id_empresa = :id_empresa";
    //preparando a consulta SQL
    $stmt = $pdo->prepare($sql);
    //executando a consulta SQL
    $stmt->bindParam(':id_empresa', $_SESSION['id_empresa']);
    $stmt->execute();
    //armazenando os cargos em um array associativo
    $instituicao_educacaos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    //verificando se a consulta SQL retornou resultados
    if($stmt->rowCount() > 0){
        //exibindo os instituicao_educacaos
        echo"<select name='id_instituicao_educacao' class='form-control select2' style='width: 100%;'>";
        echo"<option value=''>Selecione Instituição de Educação</option>";
        foreach($instituicao_educacaos as $instituicao_educacao){
            echo"
                <option value='". $instituicao_educacao['id_instituicao_educacao'] . "'>" . $instituicao_educacao['nome_instituicao'] . "</option>
            ";           
        }
    echo"</select>";
}
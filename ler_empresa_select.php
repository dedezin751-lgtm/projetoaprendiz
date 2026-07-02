<?php
    //iniciando sessão
    //session_start();
    //incluindo conexão com o banco de dados
    include 'connection.php';
    //selecionando os cargos do banco de dados
    $sql = "SELECT * FROM empresa";
    //preparando a consulta SQL
    $stmt = $pdo->prepare($sql);
    //executando a consulta SQL
    $stmt->execute();
    //armazenando os cargos em um array associativo
    $empresas = $stmt->fetchAll(PDO::FETCH_ASSOC);
    //verificando se a consulta SQL retornou resultados
    if($stmt->rowCount() > 0){
        //exibindo os empresas
        echo"<select name='id_empresa' class='form-control select2' style='width: 100%;'>";
        echo"<option value=''>Selecione a Empresa</option>";
        foreach($empresas as $empresa){
            echo"
                <option value='". $empresa['id_empresa'] . "'>" . $empresa['nome_empresa'] . "</option>
            ";           
        }
    echo"</select>";
}
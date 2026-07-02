<?php
    //iniciando sessão
    //session_start();
    //incluindo conexão com o banco de dados
    include 'connection.php';
    //selecionando os empresas do banco de dados
    $sql = "SELECT * from empresa";
    //preparando a consulta SQL
    $stmt = $pdo->prepare($sql);
    //executando a consulta SQL
    $stmt->execute();
    //armazenando os empresas em um array associativo
    $empresas = $stmt->fetchAll(PDO::FETCH_ASSOC);
    //verificando se a consulta SQL retornou resultados
    if($stmt->rowCount() > 0){
        //exibindo os empresas
        echo"<tr>";
        foreach($empresas as $empresa){
            echo"
                <td>" . $empresa['id_empresa'] . "</td>
                <td>" . $empresa['nome_empresa'] . "</td>
                <td>" . $empresa['cnpj'] . "</td>
                <td>" . $empresa['email'] . "</td>
                
                    <td>
                        <a href='editar_empresa.php?id_empresa=".$empresa['id_empresa']."' class='btn btn-warning'>Editar</a>
                        <a href='excluir_empresa.php?id_empresa=".$empresa['id_empresa']."' class='btn btn-danger'>Excluir</a>
                    </td>
                </tr>
            ";           
        } 
}else{
    echo "<tr>
        <td colspan='4'>Nenhum empresa encontrado.</td>
    </tr>";
}
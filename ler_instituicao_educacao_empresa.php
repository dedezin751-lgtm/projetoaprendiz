<?php
    //iniciando sessão
    //session_start();
    //incluindo conexão com o banco de dados
    include 'connection.php';
    //selecionando os instituicao_educacao do banco de dados
    $sql = "SELECT * from instituicao_educacao where id_empresa = :id_empresa";
    //preparando a consulta SQL
    $stmt = $pdo->prepare($sql);
    //executando a consulta SQL
    $stmt->bindParam(':id_empresa', $_SESSION['id_empresa']);

    $stmt->execute();
    //armazenando os instituicao_educacao em um array associativo
    $instituicao_educacao = $stmt->fetchAll(PDO::FETCH_ASSOC);
    //verificando se a consulta SQL retornou resultados
    if($stmt->rowCount() > 0){
        //exibindo os instituicao_educacaos
        echo"<tr>";
        foreach($instituicao_educacao as $ie){
            echo"
                <td>" . $ie['id_instituicao_educacao'] . "</td>
                <td>" . $ie['nome_instituicao'] . "</td>
                <td>" . $ie['cnpj_instituicao'] . "</td>
                <td>" . $ie['cod_turma'] . "</td>
                
                    <td>
                        <a href='editar_instituicao_educacao_empresa.php?id_instituicao_educacao=".$ie['id_instituicao_educacao']."' class='btn btn-warning'>Editar</a>
                        <a href='excluir_instituicao_educacao_empresa.php?id_instituicao_educacao=".$ie['id_instituicao_educacao']."' class='btn btn-danger'>Excluir</a>
                    </td>
                </tr>
            ";           
        } 
}else{
    echo "<tr>
        <td colspan='4'>Nenhum instituicao_educacao encontrado.</td>
    </tr>";
}
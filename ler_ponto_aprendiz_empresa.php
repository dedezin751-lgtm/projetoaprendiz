<?php
    //iniciando sessão
    //session_start();
    //incluindo conexão com o banco de dados
    include 'connection.php';
    //selecionando os pontos do banco de dados
    $sql = "SELECT * from ponto";
    //preparando a consulta SQL
    $stmt = $pdo->prepare($sql);
    //executando a consulta SQL
    $stmt->execute();
    //armazenando os pontos em um array associativo
    $pontos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    //verificando se a consulta SQL retornou resultados
    if($stmt->rowCount() > 0){
        //exibindo os pontos
        echo"<tr>";
        foreach($pontos as $ponto){
            // pegando status da linha atual
            $status1 = $ponto['status'];

            // verificando status
            if($status1 == 0){
                $status = "Aguardando aprovação";
            }else if($status1 == 1){
                $status = "Aprovado";
            }elseif($status1 == 2){
                $status = "Recusado";
            }
            echo"
                <td>" . $ponto['id_ponto'] . "</td>
                <td>" . $ponto['nome'] . "</td>
                <td>" . $ponto['nome_empresa'] . "</td>
                <td>" . $ponto['nome_instituicao'] . "</td>
                <td>" . $ponto['data_hora'] . "</td>
                <td>" . $status . "</td>
                <td>
                    <iframe
                        width='100'
                        height='100'
                        style='border:0'
                        loading='lazy'
                        allowfullscreen
                        src='https://www.google.com/maps?q=".$ponto['localizacao']."&output=embed'>
                    </iframe>
                </td>

                <td>
                    <a href='aprovar_ponto.php?id_ponto=".$ponto['id_ponto']."' class='btn btn-success'>Aprovar</a>
                    <a href='excluir_ponto.php?id_ponto=".$ponto['id_ponto']."' class='btn btn-danger'>Recusar</a>
                </td>
                
                </tr>
            ";           
        } 
}else{
    echo "<tr>
        <td colspan='4'>Nenhum ponto encontrado.</td>
    </tr>";
}


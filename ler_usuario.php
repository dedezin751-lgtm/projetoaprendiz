<?php
    //iniciando sessão
    //session_start();
    //incluindo conexão com o banco de dados
    include 'connection.php';
    //selecionando os usuarios do banco de dados
    $sql = "SELECT 
	        da.id_dono_app, da.nome_usuario, da.email
        FROM dono_app da
        WHERE da.id_dono_app <> 1
        ";
    //preparando a consulta SQL
    $stmt = $pdo->prepare($sql);
    //executando a consulta SQL
    $stmt->execute();
    //armazenando os usuarios em um array associativo
    $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
    //verificando se a consulta SQL retornou resultados
    if($stmt->rowCount() > 0){
        //exibindo os usuarios
        echo"<tr>";
        foreach($usuarios as $usuario){
            echo"
                <td>" . $usuario['id_dono_app'] . "</td>
                <td>" . $usuario['nome_usuario'] . "</td>
                <td>" . $usuario['email'] . "</td>
                
                    <td>
                        <a href='editar_usuario.php?id_dono_app=".$usuario['id_dono_app']."' class='btn btn-warning'>Editar</a>
                        <a href='excluir_usuario.php?id_dono_app=".$usuario['id_dono_app']."' class='btn btn-danger'>Excluir</a>
                    </td>
                </tr>
            ";           
        } 
}else{
    echo "<tr>
        <td colspan='4'>Nenhum usuario encontrado.</td>
    </tr>";
}
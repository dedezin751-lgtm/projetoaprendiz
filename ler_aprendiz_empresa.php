<?php
    //iniciando sessão
    //session_start();
    //incluindo conexão com o banco de dados
    include 'connection.php';
    //selecionando os alunos do banco de dados
    $sql = "SELECT 
                a.id_aluno,
                a.nome_aluno,
                a.cpf,
                a.email,
                a.id_empresa,
                a.id_instituicao_educacao,
                e.id_empresa,
                i.id_instituicao_educacao,
                e.nome_empresa,
                i.nome_instituicao
            FROM aluno a
            Inner JOIN empresa e ON a.id_empresa = e.id_empresa
            Inner JOIN instituicao_educacao i ON a.id_instituicao_educacao = i.id_instituicao_educacao
            WHERE e.id_empresa = :id_empresa ";
    //preparando a consulta SQL
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id_empresa', $_SESSION['id_empresa']);
    //executando a consulta SQL
    $stmt->execute();
    //armazenando os alunos em um array associativo
    $alunos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    //verificando se a consulta SQL retornou resultados
    if($stmt->rowCount() > 0){
        //exibindo os alunos
        echo"<tr>";
        foreach($alunos as $aluno){
            echo"
                <td>" . $aluno['id_aluno'] . "</td>
                <td>" . $aluno['nome_aluno'] . "</td>
                <td>" . $aluno['cpf'] . "</td>
                <td>" . $aluno['email'] . "</td>
                <td>" . $aluno['nome_empresa'] . "</td>
                <td>" . $aluno['nome_instituicao'] . "</td>
                
                    <td>
                        <a href='editar_aprendiz_empresa.php?id_aluno=".$aluno['id_aluno']."' class='btn btn-warning'>Editar</a>
                        <a href='excluir_aprendiz_empresa.php?id_aluno=".$aluno['id_aluno']."' class='btn btn-danger'>Excluir</a>
                    </td>
                </tr>
            ";           
        } 
}else{
    echo "<tr>
        <td colspan='4'>Nenhum aluno encontrado.</td>
    </tr>";
}
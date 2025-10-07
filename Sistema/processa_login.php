<?php
    session_start();
    include_once 'conexao.php';

    $email = $_POST['email'];  
    $senha = $_POST['senha'];

    $consulta = 'SELECT * FROM usuarios WHERE email = :email AND senha = :senha';
    $stmt = $pdo->prepare($consulta);

    $stmt->bindParam(':senha', $senha);
    $stmt->bindParam(':email', $email);

    $stmt->execute();
    $registros = $stmt->rowCount();

    $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);

    var_dump($resultado);   

    if($registros > 0){
        $_SESSION['id'] = $resultado['id'];
        $_SESSION['nome'] = $resultado['nome'];
        $_SESSION['email'] = $resultado['email'];
        header('Location: restrita.php');

    } 
    else {
        header('location: index.php');
    }   


?>
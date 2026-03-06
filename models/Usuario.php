<?php
require_once __DIR__ . '/../app/config/conexao.php';


function listarUsuarios() {
    $con = conectar();
    $sql = "SELECT * FROM usuarios";
    $result = mysqli_query($con, $sql);

    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}


function inserirUsuario($nome, $email, $imagem) {
    $con = conectar();

    $nome   = mysqli_real_escape_string($con, $nome);
    $email  = mysqli_real_escape_string($con, $email);
    $imagem = mysqli_real_escape_string($con, $imagem);

    $sql = "INSERT INTO usuarios (nome, email, imagem)
            VALUES ('$nome', '$email', '$imagem')";

    mysqli_query($con, $sql);
}


function buscarUsuario($id) {
    $con = conectar();

    $id = (int) $id;

    $sql = "SELECT * FROM usuarios WHERE id = $id";
    $resultado = mysqli_query($con, $sql);

    return mysqli_fetch_assoc($resultado);
}


function atualizarUsuario($id, $nome, $email, $imagem) {
    $con = conectar();

    $id     = (int) $id;
    $nome   = mysqli_real_escape_string($con, $nome);
    $email  = mysqli_real_escape_string($con, $email);
    $imagem = mysqli_real_escape_string($con, $imagem);

    $sql = "UPDATE usuarios
            SET nome='$nome',
                email='$email',
                imagem='$imagem'
            WHERE id = $id";

    mysqli_query($con, $sql);
}


function excluirUsuario($id) {
    $con = conectar();

    $id = (int) $id;

    $sql = "DELETE FROM usuarios WHERE id = $id";
    mysqli_query($con, $sql);
}
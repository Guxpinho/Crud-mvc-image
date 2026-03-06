<?php
require_once __DIR__ . '/../models/Usuario.php';

$acao = $_GET['acao'] ?? 'listar';


/* ===========================
   LISTAR
=========================== */
if ($acao == 'listar') {

    $usuarios = listarUsuarios();
    include __DIR__ . '/../views/listar.php';
}



/* ===========================
   CRIAR
=========================== */
if ($acao == 'criar') {

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $nome  = $_POST['nome']  ?? '';
        $email = $_POST['email'] ?? '';
        $imagem = '';

        if (!empty($_FILES['imagem']['name'])) {

            $imagem = 'img/' . $_FILES['imagem']['name'];

            move_uploaded_file(
                $_FILES['imagem']['tmp_name'],
                __DIR__ . '/../' . $imagem
            );
        }

        inserirUsuario($nome, $email, $imagem);

        header("Location: index.php");
        exit;
    }

    include __DIR__ . '/../views/criar.php';
}



/* ===========================
   EDITAR
=========================== */
if ($acao == 'editar') {

    $id = $_GET['id'] ?? null;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $nome  = $_POST['nome']  ?? '';
        $email = $_POST['email'] ?? '';
        $imagem = '';

        if (!empty($_FILES['imagem']['name'])) {

            $imagem = 'img/' . $_FILES['imagem']['name'];

            move_uploaded_file(
                $_FILES['imagem']['tmp_name'],
                __DIR__ . '/../' . $imagem
            );
        }

        atualizarUsuario($id, $nome, $email, $imagem);

        header("Location: index.php");
        exit;
    }

    $usuario = buscarUsuario($id);
    include __DIR__ . '/../views/editar.php';
}



/* ===========================
   EXCLUIR
=========================== */
if ($acao == 'excluir') {

    $id = $_GET['id'] ?? null;

    excluirUsuario($id);

    header("Location: index.php");
    exit;
}
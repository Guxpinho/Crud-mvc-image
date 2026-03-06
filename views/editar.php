<h2>Editar Usuário</h2>
<form method="POST" enctype="multipart/form-data">

    nome:
    <input type="text" name="nome" values="<?php echo $usuario['nome']; ?>" <br><br>

    email:
    <input type="text" name="email" value="<?php echo $usuario['email']; ?>"><br><br>
    <?php if ($usuario['imagem']) { ?>
        <img src="<php echo $usuario['imagem']; ?>"whidth="100"> <br>

        <?php } ?>
    Nova imagem:
    <input type="file" name="imagem"><br><br>

    <input type="hidden" name="imagem_atual" value="<?php echo $usuario['imagem']; ?>">
    <button type="submit">atualizar</button>
</form>
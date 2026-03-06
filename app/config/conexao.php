<?php

function conectar() {
    $con = mysqli_connect("localhost", "root", "1@gustavo", "bd_loja_mvc", 3307);
    if (!$con) {
        die("Connection failed: " . mysqli_connect_error());
    }

return $con;
}


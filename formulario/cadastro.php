<!DOCTYPE html>
<html lang="pt-br">
    
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Consulta</title>
    <link rel="stylesheet" type="text/css" href="estilo.css">
</head>
<body>
    <div class="titulo-container">
 <h1 class="titulo">Hospital HealthyLife</h1>
 <img src ="foto/logohospt.png" alt="Logo do Hospital HealthyLife" class="logo">
 </div>

 <div class="container-cadastro">
   <h1 class="titulo-cadastro">Olá, seja bem-vindo ao Hospital HealthyLife, abaixo estão os dados do seu cadastro para consulta:</h1>

<div class="dados-container">
<?php

foreach ($_GET as $key => $value) {
    echo "<p class='item-cadastro'>" . htmlspecialchars("$key: $value") . "</p>";
}


if (isset($_GET["tipoConsulta"]) && $_GET["tipoConsulta"] != "") {

    $consulta = $_GET["tipoConsulta"];

    // Estrutura de decisão
    if ($consulta == "M") {
        echo "<p class='mensagem-medico'> Sua consulta foi agendada com o Dr. João</p>";
    } 
    else if ($consulta == "D") {
        echo "<p class='mensagem-medico'> Sua consulta foi agendada com a Dra. Maria</p>";
    } 
    else if ($consulta == "F") {
        echo "<p class='mensagem-medico'> Sua consulta foi agendada com o Dr. Carlos</p>";
    }
    else if ($consulta == "E") {
        echo "<p class='mensagem-medico'> Sua consulta foi agendada com a Dra. Ana</p>";
    }
    else if ($consulta == "A") {
        echo "<p class='mensagem-medico'> Sua consulta foi agendada com a Dra. Paula</p>";
    }
    else if ($consulta == "P") {
        echo "<p class='mensagem-medico'> Sua consulta foi agendada com o Dr. Roberto</p>";
    }
    else if ($consulta == "R") {
        echo "<p class='mensagem-medico'> Sua consulta foi agendada com a Dra. Fernanda</p>";
    }
    else if ($consulta == "S") {
        echo "<p class='mensagem-medico'> Sua consulta foi agendada com a Dra. Laura</p>";
    }
    else if ($consulta == "O") {
        echo "<p class='mensagem-medico'> Sua consulta foi agendada com o Dr. André</p>";
    }
   
}
?>
</div>
   


</body>
</html>
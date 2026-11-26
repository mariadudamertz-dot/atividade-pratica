<?php

$nome = readline("informe o seu nome: ");
$nomeSEMespaço = str_replace (" ", "", $nome);
$nomeExplodido = explode(" ", $nome);

print("o nome possui: " . mb_strlen($nomeSEMespaço) . " caracteres") . "\n\n";

print("Maiusculo: " . strtoupper($nome) . "\n\n");

print("Minusculo: " . strtolower($nome) . "\n\n");

var_dump($nomeExplodido);

print("primeiro nome: " . $nomeExplodido[0] . "\n\n");

print(str_replace("a", "@", mb_strtolower($nome)));

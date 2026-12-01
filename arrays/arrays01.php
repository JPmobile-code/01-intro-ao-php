<?php
$frutas = [
    "banana",
    "laranja",
    "maçã"
];

// echo $frutas[1];

$joao = [
    'email' => "jp_@email.com",
    'telefone' => "123456789",
];
foreach ($joao as $key => $value) {
    echo "{$key}: {$value}\n";
}
/*
echo $joao['email'];
echo PHP_EOL;
echo $joao['telefone'];
*/

$palavra = 'fruta';

echo "essas são minha {$palavra}s";

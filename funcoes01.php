<?php

function soma (float|int $num1 , float|int $num2 = 0)
{
    return $num1 + $num2;
};

$resultado = soma(10);

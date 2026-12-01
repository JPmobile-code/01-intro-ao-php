<?php

$arr1 = [1,2,3,4,5,6,7,8,9,10];
$arr1[] = 15; //adiciona um valor ao array
array_push($arr1, 30); //adiciona um valor no final do array
array_unshift($arr1,22); // adiciona um ou mais elementos no inicio do array
array_shift($arr1); // retira o primeiro elemento do array e retorna ele
array_pop($arr1); //retira um elemento do final do array e o retorna

count( $arr1 ); //conta quantos elementos tem dentro do array

print_r($arr1);



$arr2 = [40,30,20,25,60];

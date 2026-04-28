<?php
namespace matematica;
function somar ($a, $b, $c){
    return $a + $b + $c;
}
echo " resultado: ", somar (5, 7, 11);

function subtracao($a, $b){
    return $a - $b;
}
echo " resultado: ", subtracao (10, 5);


function multiplicacao($a, $b){
    return $a * $b;
}
echo " resultado: ", multiplicacao (10, 5);



function divisao($a, $b){
    return $a / $b;
}
echo " resultado: ", divisao (10, 5);


namespace texto;
function concatenar ($nome, $sobrenome){
    return $nome . "" .$sobrenome;



}
namespace logica;
 function verificaridade ($idade){
 if ($idade >=18) 
    echo "maior de idade";

 }




 namespace verifica;
 function exercito ($sexo, $idade){
if (($sexo >= 18) && ($sexo = "masculino")){
    return "voce esta apto a servir";
}    
   else{
    return "voce nao esta apto a servir";
 }


 }



?>
<?php
echo "Nome: "; $nome = trim(fgets(STDIN));
echo "Idade: "; $idade = (int) fgets(STDIN);
echo "Valor da compra: "; $compra = (float) fgets(STDIN);

$final = ($idade >= 65 && $compra >= 1000) ? $compra * 0.9 : $compra;

echo "\nCliente: $nome\nIdade: $idade\nCompra: R$ $compra\nA pagar: R$ $final\n";
?>
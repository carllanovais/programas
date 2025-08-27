<?php
echo "Nome do cliente: ";
$nome = trim(fgets(STDIN));

echo "Valor da compra: ";
$valorCompra = (float) fgets(STDIN);

echo "Tipo de cliente (Comum/VIP): ";
$tipo = trim(fgets(STDIN));

if (strtoupper($tipo) == "VIP") {
    $valorFinal = $valorCompra * 0.9; // aplica 10% de desconto
} else {
    $valorFinal = $valorCompra;
}

echo "\nCliente: $nome\n";
echo "Valor da compra: R$ $valorCompra\n";
echo "Valor a pagar: R$ $valorFinal\n";
?>
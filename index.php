<?php

$estoque = [
    ["id" => 1, "nome" => "Teclado Mecânico", "quantidade" => 15, "preco" => 250.00],
    ["id" => 2, "nome" => "Mouse Sem Fio", "quantidade" => 30, "preco" => 85.50],
    ["id" => 3, "nome" => "Monitor 24 Polegadas", "quantidade" => 10, "preco" => 800.00],
    ["id" => 4, "nome" => "Mousepad Gamer", "quantidade" => 50, "preco" => 45.00]
];

function exibirEstoque($produtos) {
    echo "=== RELATÓRIO DE ESTOQUE ===\n";
    
    // ESTRUTURA DE REPETIÇÃO: foreach
    foreach ($produtos as $item) {
        // Formatação do preço para Real (BRL)
        $precoFormatado = number_format($item['preco'], 2, ',', '.');
        
        echo "ID: {$item['id']} | Produto: {$item['nome']} | Qtd: {$item['quantidade']} | Preço: R$ {$precoFormatado}\n";
    }
    echo "----------------------------\n";
}

function calcularValorTotalEstoque($produtos) {
    $valorTotal = 0;
    
    // ESTRUTURA DE REPETIÇÃO: foreach
    foreach ($produtos as $item) {
        $valorTotal += ($item['quantidade'] * $item['preco']);
    }
    
    return $valorTotal;
}

exibirEstoque($estoque);

$total = calcularValorTotalEstoque($estoque);
echo "Valor total acumulado no estoque: R$ " . number_format($total, 2, ',', '.') . "\n";

?>
<?php
// admin/relatorio_produtos_vendidos.php

// =============================================================================
// SOLUÇÃO CRÍTICA PARA ERRO PHP 8 / DOMPDF (Deve ser a primeira coisa a rodar)
// =============================================================================

// 1. Desliga o reporte para avisos de obsolescência (E_DEPRECATED)
// O PHP 8.x é muito rigoroso com este aviso.
error_reporting(E_ALL & ~E_DEPRECATED); 

// 2. Define um tratador de erro customizado para interceptar o aviso específico do file_get_contents
// Isso garante que o aviso não seja transformado em uma exceção fatal pelo Dompdf.
set_error_handler(function ($errno, $errstr, $errfile, $errline) {
    // Verifica se o erro é o aviso de obsolescência sobre 'file_get_contents'
    if (strpos($errstr, 'file_get_contents(): Passar null para o parâmetro #2') !== false) {
        return true; // Retorna true para suprimir o erro e não deixar que ele se propague
    }
    return false; // Deixa o PHP tratar todos os outros erros normalmente
});

session_start();

include 'verifica_admin.php'; 
include '../conexao.php'; 

// 1. Incluir o autoloader do Composer (Caminho corrigido)
require '../../vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// =============================================================================
// 2. CONSULTA SQL PARA O RELATÓRIO
// =============================================================================

$sql_relatorio = "
    SELECT 
        pr.nome AS nome_produto, 
        pr.preco AS preco_unitario,
        pr.categoria,
        SUM(i.quantidade) AS total_vendido
    FROM itens_pedido i
    JOIN produtos pr ON i.produto_id = pr.id
    GROUP BY pr.id, pr.nome, pr.preco, pr.categoria
    ORDER BY total_vendido DESC
";

$resultado_relatorio = $conn->query($sql_relatorio);

if (!$resultado_relatorio) {
    // Restaura o error handler padrão em caso de falha antes do die
    restore_error_handler(); 
    die("Erro ao gerar relatório: " . $conn->error);
}

// =============================================================================
// 3. CONSTRUIR O CONTEÚDO HTML DO PDF
// =============================================================================

$html = '
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Relatório de Produtos Vendidos</title>
    <style>
        body { font-family: Arial, sans-serif; }
        h1 { color: #333; text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; font-size: 12px; }
        th { background-color: #f2f2f2; }
        .data { font-size: 10px; text-align: right; margin-bottom: 20px; }
        .total { font-weight: bold; }
    </style>
</head>
<body>
    <h1>Relatório de Produtos Vendidos</h1>
    <p class="data">Gerado em: ' . date('d/m/Y H:i:s') . '</p>
    
    <table>
        <thead>
            <tr>
                <th>Produto</th>
                <th>Categoria</th>
                <th>Preço Unit.</th>
                <th>Total Vendido (Unidades)</th>
            </tr>
        </thead>
        <tbody>';

while ($row = $resultado_relatorio->fetch_assoc()) {
    $html .= '
            <tr>
                <td>' . htmlspecialchars($row['nome_produto']) . '</td>
                <td>' . htmlspecialchars($row['categoria']) . '</td>
                <td>R$ ' . number_format($row['preco_unitario'], 2, ',', '.') . '</td>
                <td>' . $row['total_vendido'] . '</td>
            </tr>';
}

$html .= '
        </tbody>
    </table>
</body>
</html>';

$conn->close();

// =============================================================================
// 4. CONFIGURAR E GERAR O PDF (DOMPDF)
// =============================================================================

// Configurações do Dompdf
$options = new Options();
$options->set('defaultFont', 'Arial');

// Ativa a capacidade de Dompdf acessar recursos externos/locais 
$options->set('isRemoteEnabled', TRUE); 

$dompdf = new Dompdf($options);

// Carrega o HTML
$dompdf->loadHtml($html);

// (Opcional) Define o tamanho e orientação do papel
$dompdf->setPaper('A4', 'portrait');

// Renderiza o HTML para PDF
$dompdf->render();

// Envia o arquivo para o navegador
$dompdf->stream("relatorio_produtos_vendidos_" . date('Ymd') . ".pdf", [
    "Attachment" => true // 'true' força o download, 'false' abre no navegador
]);

// Restaura o tratador de erro padrão
restore_error_handler();
// Restaura o reporte de erro padrão
error_reporting(E_ALL); 

exit;
?>
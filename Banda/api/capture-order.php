<?php
// MINIMAL: marca encomenda como paga (simulação)
// Em produção: chamar PayPal "capture" e validar o status
$data = json_decode(file_get_contents('php://input'), true);
$localOrderId = (int)($data['localOrderId'] ?? 0);

require __DIR__ . '/../../includes/config.php';
if ($localOrderId) {
  $pdo->prepare('UPDATE orders SET status="paid" WHERE id=?')->execute([$localOrderId]);
}
http_response_code(204);

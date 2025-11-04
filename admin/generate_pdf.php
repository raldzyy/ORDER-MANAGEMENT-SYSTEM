<?php
require_once "../config/db.php";
require_once "../vendor/autoload.php";

use Dompdf\Dompdf;

// Fetch transactions
$query = "
    SELECT o.id, o.customer_name, p.name AS product_name, p.price, o.quantity, 
           (o.quantity * p.price) AS total, o.order_date
    FROM orders o
    JOIN products p ON o.product_id = p.id
    ORDER BY o.order_date DESC
";
$transactions = $pdo->query($query)->fetchAll(PDO::FETCH_ASSOC);

// Build HTML for PDF
$html = '
<h2 style="text-align:center;">Transaction Report</h2>
<table border="1" cellspacing="0" cellpadding="6" width="100%">
  <thead>
    <tr style="background-color:#343a40;color:white;">
      <th>ID</th>
      <th>Customer</th>
      <th>Product</th>
      <th>Price</th>
      <th>Qty</th>
      <th>Total (₱)</th>
      <th>Date</th>
    </tr>
  </thead>
  <tbody>
';

foreach ($transactions as $t) {
    $html .= '
    <tr>
      <td>'.$t['id'].'</td>
      <td>'.htmlspecialchars($t['customer_name']).'</td>
      <td>'.htmlspecialchars($t['product_name']).'</td>
      <td>'.number_format($t['price'], 2).'</td>
      <td>'.$t['quantity'].'</td>
      <td>'.number_format($t['total'], 2).'</td>
      <td>'.$t['order_date'].'</td>
    </tr>';
}

$html .= '</tbody></table>';

// Generate PDF
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();
$dompdf->stream("transaction_report.pdf", ["Attachment" => true]);
?>

<?php
ob_start(); // IMPORTANT: must be first
session_start();

require_once __DIR__ . '/tcpdf/tcpdf.php';
include "../config/db.php";

/* User must be logged in */
if (!isset($_SESSION['user_id'])) {
    exit('Unauthorized');
}

$user_id = $_SESSION['user_id'];

/* Validate order id */
if (!isset($_GET['order_id'])) {
    exit('Invalid order');
}

$order_id = (int) $_GET['order_id'];

/* Fetch order (security: only owner can download invoice) */
$order_q = mysqli_query(
    $conn,
    "SELECT * FROM orders 
     WHERE id = '$order_id' AND user_id = '$user_id'"
);

if (mysqli_num_rows($order_q) == 0) {
    exit('Order not found or access denied');
}

$order = mysqli_fetch_assoc($order_q);

/* Fetch order items WITH product names */
$items_q = mysqli_query(
    $conn,
    "SELECT 
        oi.quantity,
        oi.price,
        p.name AS product_name
     FROM order_items oi
     JOIN products p ON p.id = oi.product_id
     WHERE oi.order_id = '$order_id'"
);

/* ================= CREATE PDF ================= */

$pdf = new TCPDF('P', 'mm', 'A4');
$pdf->SetCreator('Chitrani Ghee');
$pdf->SetAuthor('Chitrani Foods');
$pdf->SetTitle('Invoice - ' . $order['order_code']);
$pdf->SetMargins(15, 15, 15);
$pdf->SetAutoPageBreak(true, 15);
$pdf->AddPage();

/* ===== HEADER ===== */
$pdf->SetFont('helvetica', 'B', 16);
$pdf->Cell(0, 10, 'Chitrani Ghee - Tax Invoice', 0, 1, 'C');

$pdf->Ln(5);

$pdf->MultiCell(0, 6,
    "No.138, Jora Rajputo ka was, Bhagli\n" .
    "Sindhian, Jalor, Rajasthan – 343001\n" .
    "GSTIN: 08CXBPK6435R1ZT\n" .
    "FSSAI: 12225029000168",
    0,
    'L'
);

/* ===== ORDER INFO ===== */
$pdf->SetFont('helvetica', '', 11);

$pdf->Cell(100, 8, 'Order ID: ' . $order['order_code'], 0, 0);
$pdf->Cell(0, 8, 'Order Date: ' . date('d M Y', strtotime($order['created_at'])), 0, 1);

$pdf->Cell(100, 8, 'Payment Method: ' . strtoupper($order['payment_method']), 0, 0);
$pdf->Cell(0, 8, 'Order Status: ' . $order['order_status'], 0, 1);

$pdf->Ln(5);

/* ===== DELIVERY ADDRESS ===== */
$pdf->SetFont('helvetica', 'B', 11);
$pdf->Cell(0, 8, 'Delivery Address', 0, 1);

$pdf->SetFont('helvetica', '', 11);
$pdf->MultiCell(0, 8, $order['address'], 0, 'L');

$pdf->Ln(5);

$pdf->MultiCell(0, 8, 
    "Delivery Address:\n" . 
    $order['address'] . "\n\nPhone: " . $order['phone'], 
    0, 
    'L'
);


/* ===== PRODUCT TABLE HEADER ===== */
$pdf->SetFont('helvetica', 'B', 11);
$pdf->Cell(80, 8, 'Product', 1);
$pdf->Cell(30, 8, 'Price', 1);
$pdf->Cell(20, 8, 'Qty', 1);
$pdf->Cell(30, 8, 'Subtotal', 1);
$pdf->Ln();

/* ===== PRODUCT TABLE BODY ===== */
$pdf->SetFont('helvetica', '', 11);
$grand = 0;

while ($item = mysqli_fetch_assoc($items_q)) {
    $sub = $item['price'] * $item['quantity'];
    $grand += $sub;

    $pdf->Cell(80, 8, $item['product_name'], 1);
    $pdf->Cell(30, 8, '₹' . number_format($item['price'], 2), 1);
    $pdf->Cell(20, 8, $item['quantity'], 1);
    $pdf->Cell(30, 8, '₹' . number_format($sub, 2), 1);
    $pdf->Ln();
}

/* ===== GRAND TOTAL ===== */
$pdf->Ln(2);
$pdf->SetFont('helvetica', 'B', 12);
$pdf->Cell(130, 10, 'Grand Total', 1);
$pdf->Cell(30, 10, '₹' . number_format($grand, 2), 1);

$gst_rate = 12;
$gst_amount = round(($grand * $gst_rate) / (100 + $gst_rate), 2);
$taxable_value = $grand - $gst_amount;

$pdf->Ln(5);
$pdf->SetFont('helvetica', '', 11);
$pdf->Cell(130, 8, 'Taxable Value', 1);
$pdf->Cell(30, 8, '₹' . number_format($taxable_value, 2), 1);
$pdf->Ln();

$pdf->Cell(130, 8, 'GST (12%)', 1);
$pdf->Cell(30, 8, '₹' . number_format($gst_amount, 2), 1);
$pdf->Ln();

$pdf->SetFont('helvetica', 'B', 12);
$pdf->Cell(130, 10, 'Invoice Total', 1);
$pdf->Cell(30, 10, '₹' . number_format($grand, 2), 1);


/* ===== FOOTER NOTE ===== */
$pdf->Ln(10);
$pdf->SetFont('helvetica', '', 9);
$pdf->MultiCell(
    0,
    6,
    "This is a system generated invoice.\nFor any queries, contact support@chitrani.com",
    0,
    'C'
);

/* ===== OUTPUT PDF ===== */
ob_end_clean(); // IMPORTANT: clears any accidental output
$pdf->Output('Invoice_' . $order['order_code'] . '.pdf', 'I');

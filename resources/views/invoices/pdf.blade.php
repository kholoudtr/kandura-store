<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans; }
        h1 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        td, th { border: 1px solid #000; padding: 8px; }
    </style>
</head>
<body>

<h1>Invoice</h1>

<p><strong>Invoice Number:</strong> {{ $invoice->invoice_number }}</p>
<p><strong>Order Number:</strong> {{ $invoice->order->id }}</p>
<p><strong>Date:</strong> {{ $invoice->created_at->format('Y-m-d') }}</p>

<table>
    <tr>
        <th>Total</th>
    </tr>
    <tr>
        <td>{{ $invoice->total }} $</td>
    </tr>
</table>

</body>
</html>

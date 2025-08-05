<!DOCTYPE html>
<html>
<head>
<title>Invoice #{{ $invoice->id }}</title>
</head>
<body>
<div>
  <button onclick="window.print()">Print</button>
  <button onclick="window.location.href='{{ route('invoices.pdf', $invoice->id) }}'">Export PDF</button>
</div>
<h2>Invoice #{{ $invoice->id }}</h2>
<p><strong>Date:</strong> {{ $invoice->created_at->format('Y-m-d') }}</p>
<p><strong>Customer:</strong> {{ $customer->name }}<br>
   <strong>Email:</strong> {{ $customer->email }}<br>
   <strong>Mobile:</strong> {{ $customer->mobile }}<br>
   <strong>Address:</strong> {{ $customer->address }}</p>
<table border="1" cellpadding="5" cellspacing="0" width="100%">
  <tr>
    <th>Item Name</th>
    <th>Quantity</th>
    <th>Unit Price</th>
    <th>Line Total</th>
  </tr>
  @foreach($lineItems as $item)
  <tr>
    <td>{{ $item->item_name }}</td>
    <td>{{ $item->quantity }}</td>
    <td>${{ number_format($item->unit_price, 2) }}</td>
    <td>${{ number_format($item->line_total, 2) }}</td>
  </tr>
  @endforeach
  <tr>
    <td colspan="3" align="right">Subtotal:</td>
    <td>${{ number_format($subtotal, 2) }}</td>
  </tr>
  <tr>
    <td colspan="3" align="right">Tax Type:</td>
    <td>{{ $invoice->tax_type }}</td>
  </tr>
  <tr>
    <td colspan="3" align="right">Tax Amount:</td>
    <td>${{ number_format($taxAmount, 2) }}</td>
  </tr>
  <tr>
    <td colspan="3" align="right">Grand Total:</td>
    <td>${{ number_format($grandTotal, 2) }}</td>
  </tr>
</table>
</body>
</html>

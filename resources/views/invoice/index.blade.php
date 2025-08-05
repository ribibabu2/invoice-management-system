<!DOCTYPE html>
<html>
<head>
</head>
<body>
<h2>Invoice List</h2>
@if(session('success'))
  <div style="color: green;">{{ session('success') }}</div>
@endif
<table border="1" cellpadding="5">
  <thead>
    <tr>
      <th>Customer Name</th>
      <th>Subtotal</th>
      <th>Tax Type</th>
      <th>Tax Amount</th>
      <th>Grand Total</th>
      <th>Created Date</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    @foreach($invoices as $invoice)
      @php
        $subtotal = $invoice->line_items->sum(function($item) {
          return $item->line_total;
        });
        $taxRate = $invoice->tax_type === 'tax_5' ? 0.05 : 0;
        $taxAmount = $subtotal * $taxRate;
        $grandTotal = $subtotal + $taxAmount;
      @endphp
      <tr>
        <td>{{ $invoice->customer->name ?? '' }}</td>
        <td>${{ number_format($subtotal, 2) }}</td>
        <td>{{ $invoice->tax_type }}</td>
        <td>${{ number_format($taxAmount, 2) }}</td>
        <td>${{ number_format($grandTotal, 2) }}</td>
        <td>{{ $invoice->created_at->format('Y-m-d H:i') }}</td>
        <td>
          <a href="{{ route('invoices.show', $invoice->id) }}">View</a>
          <a href="{{ route('invoices.edit', $invoice->id) }}">Edit</a>
        </td>
      </tr>
    @endforeach
  </tbody>
</table>
{!! $invoices->links() !!}
</body>
</html>

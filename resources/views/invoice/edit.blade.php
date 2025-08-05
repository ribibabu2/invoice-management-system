<!DOCTYPE html>
<html>
<body>
<h2>Edit Invoice</h2>
@if(isset($customer))
  <h3>Customer: {{ $customer->name }}</h3>
@endif
<form id="invoiceForm" method="POST" action="{{ route('invoices.update', $invoice->id) }}">
    @csrf
    @method('PUT')
    <input type="hidden" name="customer_id" value="{{ $customer->id }}">
    <label for="tax">Choose a Tax type:</label>
    <select id="tax" name="tax_type">
      <option value="no_tax" {{ $invoice->tax_type == 'no_tax' ? 'selected' : '' }}>No Tax</option>
      <option value="tax_5" {{ $invoice->tax_type == 'tax_5' ? 'selected' : '' }}>Tax 5%</option>
    </select> 
    <br><br>
    <table id="lineItems" border="1" cellpadding="5">
      <thead>
        <tr>
          <th>Item Name</th>
          <th>Quantity</th>
          <th>Unit Price</th>
          <th>Line Total</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        @foreach($lineItems as $item)
        <tr>
          <td><input type="text" name="item_name[]" value="{{ $item->item_name }}" required></td>
          <td><input type="number" name="quantity[]" min="1" value="{{ $item->quantity }}" required></td>
          <td><input type="number" name="unit_price[]" min="0" step="0.01" value="{{ $item->unit_price }}" required></td>
          <td class="line-total">{{ number_format($item->line_total, 2) }}</td>
          <td><button type="button" class="remove">Remove</button></td>
        </tr>
        @endforeach
      </tbody>
    </table>
    <button type="button" id="addItem">Add Line Item</button>
    <br><br>
    <div>
      <label>Subtotal: $<span id="subtotal">0.00</span></label><br>
      <label>Tax amount: $<span id="taxAmount">0.00</span></label><br>
      <label>Grand total: $<span id="grandTotal">0.00</span></label>
    </div>
    <br>
    <button type="submit">Update Invoice</button>
</form>
<script>
function calculateTotals() {
  var subtotal = 0;
  var rows = document.querySelectorAll('#lineItems tbody tr');
  for (var i = 0; i < rows.length; i++) {
    var qty = parseFloat(rows[i].querySelector('input[name="quantity[]"]').value) || 0;
    var price = parseFloat(rows[i].querySelector('input[name="unit_price[]"]').value) || 0;
    var total = qty * price;
    rows[i].querySelector('.line-total').textContent = total.toFixed(2);
    subtotal += total;
  }
  document.getElementById('subtotal').textContent = subtotal.toFixed(2);
  var taxType = document.getElementById('tax').value;
  var taxRate = taxType === 'tax_5' ? 0.05 : 0;
  var taxAmount = subtotal * taxRate;
  document.getElementById('taxAmount').textContent = taxAmount.toFixed(2);
  document.getElementById('grandTotal').textContent = (subtotal + taxAmount).toFixed(2);
}

function attachRowEvents(row) {
  var inputs = row.querySelectorAll('input');
  for (var i = 0; i < inputs.length; i++) {
    inputs[i].oninput = calculateTotals;
  }
  row.querySelector('.remove').onclick = function() {
    row.remove();
    calculateTotals();
  };
}

var rows = document.querySelectorAll('#lineItems tbody tr');
for (var i = 0; i < rows.length; i++) {
  attachRowEvents(rows[i]);
}

document.getElementById('addItem').onclick = function() {
  var tbody = document.querySelector('#lineItems tbody');
  var newRow = document.createElement('tr');
  newRow.innerHTML = '<td><input type="text" name="item_name[]" required></td>' +
    '<td><input type="number" name="quantity[]" min="1" value="1" required></td>' +
    '<td><input type="number" name="unit_price[]" min="0" step="0.01" value="0.00" required></td>' +
    '<td class="line-total">0.00</td>' +
    '<td><button type="button" class="remove">Remove</button></td>';
  tbody.appendChild(newRow);
  attachRowEvents(newRow);
  calculateTotals();
};

document.getElementById('tax').onchange = calculateTotals;
window.onload = calculateTotals;
</script>
</body>
</html>

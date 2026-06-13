<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Kitchen / Bar Orders</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <style>
    body {
      padding: 20px;
      background: #f2f2f2;
    }
    .receipt {
      background: #fff;
      padding: 20px;
      border-radius: 10px;
      margin-bottom: 20px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .receipt h4 {
      margin-bottom: 15px;
    }
    .btn-print {
      float: right;
    }
  </style>
</head>
<body>
  <div class="container">
    <h3>Kitchen / Bar Orders</h3>
    <div class="form-group">
      <label>View Section:</label>
      <select id="sectionSelect" class="form-control" style="width: 200px;">
        <option>Kitchen</option>
        <option>Bar</option>
      </select>
    </div>

    <div id="orderContainer"></div>
  </div>

  <script>
    function fetchOrders() {
      const section = document.getElementById('sectionSelect').value;

      fetch(`get_orders.php?section=${section}`)
        .then(res => res.json())
        .then(data => {
          if (data.status !== 'success') return alert('Failed to load orders');
          const container = document.getElementById('orderContainer');
          container.innerHTML = '';

          if (data.orders.length === 0) {
            container.innerHTML = `<div class="alert alert-info">No orders found for ${section}</div>`;
            return;
          }

          let grouped = {};

          data.orders.forEach(order => {
            const key = `Table ${order.table_number} - ${order.waiter_name}`;
            if (!grouped[key]) grouped[key] = [];
            grouped[key].push(order);
          });

          for (const group in grouped) {
            const items = grouped[group];
            const receipt = document.createElement('div');
            receipt.className = 'receipt';

            let html = `<h4>${group} <button class="btn btn-sm btn-primary btn-print" onclick="printReceipt(this)">🖨 Print</button></h4>`;
            html += `<table class="table table-sm"><thead><tr><th>Product</th><th>Qty</th><th>Time</th></tr></thead><tbody>`;
            items.forEach(item => {
              html += `<tr><td>${item.product_name}</td><td>${item.quantity}</td><td>${item.order_time}</td></tr>`;
            });
            html += `</tbody></table>`;

            receipt.innerHTML = html;
            container.appendChild(receipt);
          }
        });
    }

    function printReceipt(btn) {
      const receipt = btn.closest('.receipt');
      const win = window.open('', 'PRINT', 'height=400,width=600');
      win.document.write('<html><head><title>Receipt</title>');
      win.document.write('<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">');
      win.document.write('</head><body>');
      win.document.write(receipt.innerHTML);
      win.document.write('</body></html>');
      win.document.close();
      win.focus();
      win.print();
      win.close();
    }

    document.getElementById('sectionSelect').addEventListener('change', fetchOrders);
    fetchOrders();
    setInterval(fetchOrders, 15000); // Refresh every 15 seconds
  </script>
</body>
</html>

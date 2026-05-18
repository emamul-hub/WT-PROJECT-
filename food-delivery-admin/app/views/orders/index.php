
<h1>Live Orders</h1>

<table border="1" width="100%" cellpadding="10">
    <thead>
        <tr>
            <th>ID</th>
            <th>Customer</th>
            <th>Restaurant</th>
            <th>Total</th>
            <th>Status</th>
            <th>Time</th>
        </tr>
    </thead>

    <tbody id="ordersTable"></tbody>
</table>

<script>

function loadOrders()
{
    fetch("http://localhost/food-delivery-admin/api/orders.php")
    .then(res => res.json())
    .then(data => {

        let html = "";

        data.forEach(order => {

            html += `
                <tr>
                    <td>${order.id}</td>
                    <td>${order.customer}</td>
                    <td>${order.restaurant}</td>
                    <td>${order.total_amount}</td>
                    <td>${order.status}</td>
                    <td>${order.created_at}</td>
                    <td>
                        <button onclick="updateStatus(${order.id}, 'accepted')">Accept</button>
                        <button onclick="updateStatus(${order.id}, 'preparing')">Preparing</button>
                        <button onclick="updateStatus(${order.id}, 'delivered')">Delivered</button>
                    </td>
                </tr>
            `;
        });

        document.getElementById("ordersTable").innerHTML = html;
    });
}

function updateStatus(id, status)
{
    fetch("http://localhost/food-delivery-admin/api/update-order-status.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: `order_id=${id}&status=${status}`
    })
    .then(res => res.json())
    .then(data => {
        alert(data.message);
        loadOrders();
    });
}

loadOrders();
setInterval(loadOrders, 5000);

</script>
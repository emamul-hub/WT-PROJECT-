
<div class="dashboard-header">
    <h1>Admin Dashboard</h1>
    <p>Live system analytics (auto updating)</p>
</div>

<div class="cards-grid">

    <div class="card">
        <h2 id="users">0</h2>
        <p>Total Users</p>
    </div>

    <div class="card">
        <h2 id="restaurants">0</h2>
        <p>Total Restaurants</p>
    </div>

    <div class="card">
        <h2 id="pending">0</h2>
        <p>Pending Restaurants</p>
    </div>

    <div class="card">
        <h2 id="orders">0</h2>
        <p>Total Orders</p>
    </div>

    <div class="card">
        <h2 id="complaints">0</h2>
        <p>Open Complaints</p>
    </div>

</div>
<script>

function loadStats(){

    fetch("http://localhost/food-delivery-admin/api/dashboard.php")
    .then(res => res.json())
    .then(data => {

        document.getElementById("users").innerText = data.users;
        document.getElementById("restaurants").innerText = data.restaurants;
        document.getElementById("pending").innerText = data.pending;
        document.getElementById("orders").innerText = data.orders;
        document.getElementById("complaints").innerText = data.complaints;
    });
}

// initial load
loadStats();

// auto refresh every 5 seconds
setInterval(loadStats, 5000);

</script>
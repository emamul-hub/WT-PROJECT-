
<h1>Platform Analytics</h1>

<div class="stats-grid">

    <div class="card">
        <h2 id="revenue">0</h2>
        <p>Total Revenue</p>
    </div>

    <div class="card">
        <h2 id="pending">0</h2>
        <p>Pending Orders</p>
    </div>

    <div class="card">
        <h2 id="delivered">0</h2>
        <p>Delivered Orders</p>
    </div>

    <div class="card">
        <h2 id="cancelled">0</h2>
        
        <p>Cancelled Orders</p>
    </div>

</div>

<div class="card">
    <h3>Top Restaurant</h3>
    <p id="topRestaurant">Loading...</p>
</div>

<div class="card">
    <h3>Top Delivery Agent</h3>
    <p id="topAgent">Loading...</p>
</div>

<script>
function loadAnalytics(){

    fetch("http://localhost/food-delivery-admin/api/analytics.php")
    .then(res => res.json())
    .then(data => {

        document.getElementById("revenue").innerText = data.revenue;
        document.getElementById("pending").innerText = data.pending;
        document.getElementById("delivered").innerText = data.delivered;
        document.getElementById("cancelled").innerText = data.cancelled;

        document.getElementById("topRestaurant").innerText =
            data.topRestaurant ? data.topRestaurant.name : "No data";

        document.getElementById("topAgent").innerText =
            data.topAgent ? data.topAgent.name : "No data";
    });
}

loadAnalytics();
setInterval(loadAnalytics, 5000);
</script>
function approveRestaurant(id) {
    fetch("http://localhost/food-delivery-admin/api/restaurant.php?action=approve&id=" + id)
    .then(res => res.json())
    .then(data => {
        alert(data.message);
        if (data.status === "success") {
            document.getElementById("row-" + id).remove();
        }
    });
}

function rejectRestaurant(id) {
    fetch("http://localhost/food-delivery-admin/api/restaurant.php?action=reject&id=" + id)
    .then(res => res.json())
    .then(data => {
        alert(data.message);
        if (data.status === "success") {
            document.getElementById("row-" + id).remove();
        }
    });
}
function resolveComplaint(id)
{
    fetch("http://localhost/food-delivery-admin/api/resolve-complaint.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "id=" + id
    })
    .then(res => res.json())
    .then(data => {
        alert(data.message);
        location.reload();
    });
}
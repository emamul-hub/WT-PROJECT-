
<!DOCTYPE html>
<html>
<head>
    <title>Pending Restaurants</title>

    <style>
        body {
            font-family: Arial;
            background: #f4f6f9;
            margin: 0;
            padding: 20px;
        }

        h2 {
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background: #2c3e50;
            color: white;
        }

        tr:hover {
            background: #f1f1f1;
        }

        button {
            padding: 6px 10px;
            border: none;
            cursor: pointer;
            border-radius: 5px;
            margin-right: 5px;
        }

        .approve {
            background: #27ae60;
            color: white;
        }

        .reject {
            background: #e74c3c;
            color: white;
        }
    </style>
</head>

<body>

<h2>Pending Restaurant Approvals</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>City</th>
            <th>Cuisine</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach($restaurants as $r): ?>
        <tr id="row-<?= $r['id'] ?>">
            <td><?= $r['id'] ?></td>
            <td><?= $r['name'] ?></td>
            <td><?= $r['city'] ?></td>
            <td><?= $r['cuisine_type'] ?></td>

            <td>
                <button class="approve" onclick="approveRestaurant(<?= (int)$r['id'] ?>)">Approve</button>

<button class="reject" onclick="rejectRestaurant(<?= (int)$r['id'] ?>)">Reject</button>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<script>

function approveRestaurant(id){
    fetch("http://localhost/food-delivery-admin/api/restaurant.php?action=approve&id=" + id)
    .then(res => res.json())
    .then(data => {
        alert(data.message);

        if(data.status === "success"){
            document.getElementById("row-" + id).remove();
        }
    });
}

function rejectRestaurant(id){
    fetch("http://localhost/food-delivery-admin/api/restaurant.php?action=reject&id=" + id)
    .then(res => res.json())
    .then(data => {
        alert(data.message);

        if(data.status === "success"){
            document.getElementById("row-" + id).remove();
        }
    });
}
</script>

</body>
</html>
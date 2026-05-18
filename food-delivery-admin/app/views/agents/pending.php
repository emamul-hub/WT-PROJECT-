
<h2>Pending Delivery Agents</h2>

<table border="1" cellpadding="10" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Phone</th>
            <th>Vehicle</th>
            <th>Earnings</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>
        <?php if (!empty($agents)) : ?>

            <?php foreach ($agents as $agent) : ?>
                <tr>
                    <td><?= $agent['id'] ?></td>
                    <td><?= $agent['name'] ?></td>
                    <td><?= $agent['phone'] ?></td>
                    <td><?= $agent['vehicle_type'] ?></td>
                    <td><?= $agent['total_earnings'] ?></td>

                    <td>
                       <button onclick="approveAgent(<?= $agent['id'] ?>)">
    Approve
</button>
                        <button onclick="rejectAgent(<?= $agent['id'] ?>)">
    Reject
</button>
                    </td>
                </tr>
            <?php endforeach; ?>

        <?php else : ?>
            <tr>
                <td colspan="6" style="text-align:center;">
                    No pending agents found
                </td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
<script>

function approveAgent(id)
{
    fetch("http://localhost/food-delivery-admin/api/approve-agent.php", {

        method: "POST",

        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },

        body: "id=" + id
    })

    .then(response => response.json())

    .then(data => {

        console.log(data);

        alert(data.message);

        if(data.success){
            location.reload();
        }

    })

    .catch(error => {
        console.log(error);
    });
}



function rejectAgent(id)
{
    if(!confirm("Are you sure you want to reject this agent?")) return;

    fetch("http://localhost/food-delivery-admin/api/reject-agent.php", {

        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "id=" + id
    })

    .then(res => res.json())
    .then(data => {

        console.log(data);
        alert(data.message);

        if(data.success){
            location.reload();
        }

    })
    .catch(err => {
        console.log(err);
    });
}


</script>
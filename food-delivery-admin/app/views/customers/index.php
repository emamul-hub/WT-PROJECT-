
<h1>Customers</h1>

<table border="1" width="100%" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Status</th>
        <th>Joined</th>
    </tr>

    <?php foreach($customers as $c): ?>
    <tr>
        <td><?= $c['id'] ?></td>
        <td><?= $c['name'] ?></td>
        <td><?= $c['email'] ?></td>
        <td><?= $c['phone'] ?></td>
        <td><?= $c['is_active'] ? 'Active' : 'Inactive' ?></td>
        <td><?= $c['created_at'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>
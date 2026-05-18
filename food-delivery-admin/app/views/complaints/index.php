
<h1>Complaints</h1>

<table border="1" width="100%" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Submitter</th>
        <th>Subject</th>
        <th>Description</th>
        <th>Status</th>
        <th>Action</th>
    </tr>

    <?php foreach($complaints as $c): ?>
    <tr>
        <td><?= $c['id'] ?></td>
        <td><?= $c['submitter'] ?></td>
        <td><?= $c['subject'] ?></td>
        <td><?= $c['description'] ?></td>
        <td><?= $c['status'] ?></td>
        <td>
            <?php if($c['status'] != 'resolved'): ?>
                <button onclick="resolveComplaint(<?= $c['id'] ?>)">Mark Resolved</button>
            <?php else: ?>
                ✔ Done
            <?php endif; ?>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
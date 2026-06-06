<?php
/** @var User $users */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>User list</h2>
    <a href="/OOP(PHP)/crudMVC1/public/users/create">Add user</a>
    <table>
        <tr>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Age</th>
            <th>Actions</th>
        </tr>

        <?php foreach($users as $user): ?>
        <tr>
            <td><?= $user['first_name'] ?></td>
            <td><?= $user['last_name'] ?></td>
            <td><?= $user['age'] ?></td>
            <td>
                <a href="/OOP(PHP)/crudMVC1/public/users/edit?id=<?= $user['id'] ?>">Edit</a>
                <a href="/OOP(PHP)/crudMVC1/public/users/delete?id=<?= $user['id'] ?>">Delete</a>
            </td>
        </tr>
        <?php  endforeach; ?>
    </table>
</body>
</html>
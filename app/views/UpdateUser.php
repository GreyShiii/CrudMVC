<!DOCTYPE html>
<html lang="en">
<head>
    <title>Document</title>
</head>
<body>
    <form action="/OOP(PHP)/crudMVC1/public/users/update" method="POST">
        <input type="hidden" name="id" value="<?= $user['id'] ?>">
        <input type="text" name="firstName" value="<?= $user['first_name'] ?>"><br>
        <input type="text" name="lastName" value="<?= $user['last_name'] ?>"><br>
        <input type="number" name="age" value="<?= $user['age'] ?>"><br>
        <button type="submit">Update</button>
        <a href="/OOP(PHP)/crudMVC1/public/users">Cancel</a>
    </form>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="/OOP(PHP)/crudMVC1/public/users/store" method="POST">
        <input type="text" name="firstName" placeholder="First Name" require><br>
        <input type="text" name="lastName" placeholder="Last Name" require><br>
        <input type="age" name="age" placeholder="Age" require><br>
        <button type="submit">Create user</button>
        <a href="/OOP(PHP)/crudMVC1/public/users">Cancel</a>
    </form>
</body>
</html>
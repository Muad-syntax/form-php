<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <title>Form User</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="text">
            <h2>Create User</h2>
            <p>Add a new user and set their account details.</p>
        </div>
        <form action="insertUser.php" method="POST">
            <label for="">Name</label><br>
            <input type="text" name="name" placeholder="Enter user name" required>
            <label for="">Role</label>
            <select name="role" id="role">
                <option value="admin">Admin</option>
                <option value="guru">Guru</option>
                <option value="siswa">Siswa</option>
            </select>
            <br><br>
            <label for="">Email</label><br>
            <input type="email" name="email" placeholder="Enter user email" required><br><br>
            <label for="">Password</label><br>
            <input type="password" name="password" placeholder="Enter user pass" required><br><br>
            <button type="reset" id="btn">Cancel</button>
            <button type="submit" id="btn">Create user</button>
        </form>
    </div>


    
</html>
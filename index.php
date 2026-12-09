<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>smartcommunitconnect</title>
    <link rel="stylesheet" href="styl.css">

</head>

<body>
    <nav>
        <div class="logo">
            <img src="logo.png" alt="Logo">
        </div>
        <div class="links">
            <a href="index.php">Home</a>
            <a href="about.php">About</a>
            <a href="contact.php">Contact</a>
        </div>
        <div class="buttons" >
            <button type="submit" value="Login">Login</button>
            <button type="submit" value="register">Register</button>
        </div>
    </nav>
    <form ><fieldset><legend>register</legend>
        <label>fname:</label><input type="text" name="fname"><br>
        <label>lname:</label><input type="text"name="lname"><br>
        <label>username:</label><input type="text"name="username"><br>
        <label>password:</label><input type="password" name="password"><br>
        <button type="submit">Register</button>
        <button type="submit">Login</button>
        </fieldset>
    </form>
    <?php
    


</body>

</html>
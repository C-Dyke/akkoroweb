<?php
require_once 'blog/connect.php';

if (!empty($_POST["login"])) {
    $username = mysqli_real_escape_string($dbcon, $_POST['username']);
    $password = mysqli_real_escape_string($dbcon, $_POST['password']);

    $sql = "SELECT * FROM Users WHERE handle='$username'";
    $result = mysqli_query($dbcon, $sql) or die("error" . mysqli_error()); 
    
    $row = mysqli_fetch_assoc($result);
    if ($row['password'] == $password) {
        $_SESSION['username'] = $username;
        header("location: blog/admin.php");
        exit();
    }
}
?>

<html>
    <head>
        <title>Akkoro</title>
        <link rel="stylesheet" href="../style.css" />
    </head>

    <body>
        <div id="navbar">
            <img src="../Images/akkoro_logo_with_text_v2_dark.png" class="logo" />
            <nav>
                <a href="/index.html">Home</a>
                <a href="/about.html">About</a>
                <a href="/projects.html">Projects & Research</a>
                <a href="/blog/">Blog</a>
                <!-- <a href="">Documentation</a> -->
                <a href="login.php">Login</a>
            </nav>
            <a href="https://github.com/akkoro">GitHub</a>
        </div>

        <div id="content">
            <form method="POST">
                <label For="username">Username</label>
                <input type="text" name="username" id="username" />
                <label For="password">Password</label>
                <input type="password" name="password" id="password" />
                <input type="submit" name="login" is="login" />
            </form>
        </div>

        <footer>
            <h5>&copy; 2023 Akkoro Corp.</h5>
        </footer>
    </body>
  
</html>
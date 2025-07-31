<?php
require_once 'connect.php';

?>

<html>
    <head>
        <title>Akkoro</title>
        <link rel="stylesheet" href="../style.css" />
        <script src="../flow.js"></script>
    </head>

    <body>
        <div id="navbar">
            <img src="../Images/akkoro_logo_with_text_v2_dark.png" class="logo" />
            <nav>
                <a href="/index.html"onclick="postFlow(getSessionId(), 'blog', 'home')">Home</a>
                <a href="/about.html"onclick="postFlow(getSessionId(), 'blog', 'about')">About</a>
                <a href="/projects.html"onclick="postFlow(getSessionId(), 'blog', 'projects')">Projects & Research</a>
                <a href="/blog/"onclick="postFlow(getSessionId(), 'blog', 'blog')">Blog</a>
                <!-- <a href="">Documentation</a> -->
                <a href="/login.php">Login</a>
            </nav>
            <a href="https://github.com/akkoro">GitHub</a>
        </div>

        <div id="content">
            <?php
                $sql = "SELECT * FROM Blog ORDER BY id DESC";
                $result = mysqli_query($dbcon, $sql);


                echo "<div id='bloglist'>";
                if (mysqli_num_rows($result) >= 1) {
                    while ($row = mysqli_fetch_assoc($result)) {

                        $id = htmlentities($row['id']);
                        $title = htmlentities($row['title']);
                        $slug = htmlentities($row['slug']);
                        $time = htmlentities($row['date']);

                        echo "<div id='bloglistlink'><a href='post.php?id=$id' onclick='postFlow(getSessionId(), \"blog\", \"$title\")'>$title</a> - <time>$time</time></div>";
                    }

                }
                echo "</div>";
            ?>
        </div>

        <footer>
            <h5>&copy; 2023 Akkoro Corp.</h5>
        </footer>
    </body>
  
</html>
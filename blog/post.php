<?php
require_once 'connect.php';

?>

<html>
    <head>
        <title>Akkoro</title>
        <link rel="stylesheet" href="../style.css" />
        <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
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
                <a href="/login.php">Login</a>
            </nav>
            <a href="https://github.com/akkoro">GitHub</a>
        </div>

        <div id="content">
            <?php
                $id = (INT)$_GET['id'];
                if ($id < 1) {
                    header("locations: index.php");
            }
                $sql = "SELECT * FROM Blog WHERE id='$id'";
                $result = mysqli_query($dbcon, $sql);
 
                if (mysqli_num_rows($result) >= 1) {
                    $row = mysqli_fetch_assoc($result);

                        $title = htmlentities($row['title']);
                        $slug = htmlentities($row['slug']);
                        $time = htmlentities($row['date']);
                        $content = htmlentities($row['content']);

                        echo "<h1>$title</h1>";
                        echo"<div id='contentBody'>$content</div>";
                    
                }
                
            ?>
        </div>
        <script>
            var markdown = document.getElementById('contentBody').innerHTML;
            document.getElementById('contentBody').innerHTML = marked.parse(markdown);
        </script>

        <footer>
            <h5>&copy; 2023 Akkoro Corp.</h5>
        </footer>
    </body>
  
</html>
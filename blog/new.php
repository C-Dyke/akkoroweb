<html>
<head>
        <title>Akkoro</title>
        <link rel="stylesheet" href="../style.css" />
    </head>
<body>

<?php

require_once "connect.php";

if (!empty($_POST['submit'])) {
    $title = mysqli_real_escape_string($dbcon, $_POST['title']);
    $slug = mysqli_real_escape_string($dbcon, $_POST['slug']);
    $content = mysqli_real_escape_string($dbcon, $_POST['content']);
    $date = date('Y-m-d H:i');
    $author_id = (int)1;
    //$title = mysql_real_escape_string($dbcon, $_POST('title'));

    $sql = "INSERT INTO Blog (title, author_id, slug, date, content) VALUES('$title', $author_id, '$slug', '$date', '$content')";
    mysqli_query($dbcon, $sql) or die("failed to post" . mysqli_error($dbcon));
   
    header("location: /blog/admin.php");


} else {
    ?>
    <div>
        <form method="POST">
            <label for="title">Post Title</label>
            <input type="text" name="title" id="title" required />
            <br />
            <inpur fpr="slug">Title Slug</label>
            <input type="text" name="slug" id ="slug" required />
            <br />
            <textarea name="content" rows="30" cols="100">
 Write your post here!
            </textarea>
            <br />
            <input type="submit" name="submit" value="Post" />
        </form>
    </div>

    <?php
}
?>
</body>
</html>

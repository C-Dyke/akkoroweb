<html>
<head>
        <title>Akkoro</title>
        <link rel="stylesheet" href="/style.css" />
    </head>
<body>

<?php

require_once "connect.php";

$id = (INT)$_GET['id'];
if ($id < 1) {
    header("locations: index.php");
}

$sql = "SELECT * FROM Blog WHERE id = '$id'";
$result = mysqli_query($dbcon, $sql);
if (mysqli_num_rows($result) == 0) {
    header("location: new.php");
}

$row = mysqli_fetch_assoc($result);
$id = $row['id'];
$title = $row['title'];
$slug = $row['slug'];
$content = $row['content'];

if (!empty($_POST['edit'])) {
    $title = mysqli_real_escape_string($dbcon, $_POST['title']);
    $slug = mysqli_real_escape_string($dbcon, $_POST['slug']);
    $content = mysqli_real_escape_string($dbcon, $_POST['content']);
    $date = date('Y-m-d H:i');
    $author_id = (int)1;
    //$title = mysql_real_escape_string($dbcon, $_POST('title'));

    $sql = "UPDATE Blog SET title='$title', slug='$slug', content='$content' WHERE id='$id'";
    mysqli_query($dbcon, $sql) or die("failed to post" . mysqli_error($dbcon));

    header("location: /blog/admin.php");


} else {
    ?>
    <div>
        <form method="POST">
            <label for="title">Post Title</label>
            <input type="text" name="title" id="title" value="<?php echo $title ?>" required />
            <br />
            <inpur fpr="slug">Title Slug</label>
            <input type="text" name="slug" id ="slug" value="<?php echo $slug ?>" required />
            <br />
            <textarea name="content" rows="30" cols="100"><?php echo $content ?> </textarea>
            <br />
            <input type="submit" name="edit" value="Edit" />
        </form>
    </div>

    <?php
}
?>
</body>
</html>
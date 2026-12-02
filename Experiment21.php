<!DOCTYPE html>
<html>
<head>
    <title>GET and POST</title>
</head>

<body>

<h2>GET Method</h2>

<form method="get">

    Enter Name:
    <input type="text" name="name">

    <input type="submit" name="get_submit" value="Submit">

</form>

<br>

<h2>POST Method</h2>

<form method="post">

    Enter Name:
    <input type="text" name="name">

    <input type="submit" name="post_submit" value="Submit">

</form>

<?php

if(isset($_GET['get_submit']))
{
    echo "GET Method: Welcome " . htmlspecialchars($_GET['name']);
}

if(isset($_POST['post_submit']))
{
    echo "POST Method: Welcome " . htmlspecialchars($_POST['name']);
}

?>

</body>
</html>
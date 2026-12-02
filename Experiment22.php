

<?php

$file = fopen("demo.txt", "w");

fwrite($file, "Welcome to PHP");

fclose($file);

echo "Data written successfully";

$file = fopen("demo.txt", "r");

$data = fread($file, filesize("demo.txt"));

echo "<br>";

echo $data;

fclose($file);

?>


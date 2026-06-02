<?php
$data = json_decode(file_get_contents("../data/requests.json"), true);
$id = $_GET['id'];

$data = array_filter($data, fn($r) => $r['id'] != $id);

file_put_contents("../data/requests.json", json_encode(array_values($data)));
header("Location: index.php");
?>
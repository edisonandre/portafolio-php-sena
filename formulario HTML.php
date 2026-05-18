<form method="post">
    <input type="text" name="nombre">
    <input type="submit">
</form>
<?php
if ($_POST) {
    $nombre = $_POST["nombre"];
    echo "hola " . $nombre;
}
?>

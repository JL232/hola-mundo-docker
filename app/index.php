<?php

$host = "db";
$user = "root";
$password = "1234";
$database = "holamundo";

$conn = new mysqli($host, $user, $password, $database);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Hola Mundo</title>
</head>
<body>

<h1>Hola Mundo desde Docker</h1>

<?php

if($conn->connect_error){
    echo "<p>No se pudo conectar a MySQL</p>";
}else{
    echo "<p>Conectado correctamente a MySQL</p>";
}

?>

</body>
</html>
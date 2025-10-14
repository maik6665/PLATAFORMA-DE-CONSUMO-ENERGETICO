<?php
require_once "connect.php";

if ($pdo) {
    echo "<h2 style='color:green;text-align:center;margin-top:50px;'>✅ Conexión exitosa a la base de datos PostgreSQL</h2>";
} else {
    echo "<h2 style='color:red;text-align:center;margin-top:50px;'>❌ Error al conectar</h2>";
}
?>

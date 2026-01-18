<?php
echo "<h1>Тест подключения</h1>";
echo "<p>PHP версия: " . phpversion() . "</p>";

try {
  
  echo "Hello World XXX";

} catch (PDOException $e) {
  echo "<p style='color:red;'>✗ Ошибка MySQL: " . $e->getMessage() . "</p>";
}
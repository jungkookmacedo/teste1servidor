<?php
$mensagem ="Ambiente funcionando!";
echo "<h1>" . $mensagem . "</h1>";
echo "<p>PHP versão: " . phpversion() . "</p>";
?>

<?php
  $hora = date("H");

  if ($hora < 11) {
      echo "Bom dia!";
  } elseif ($hora > 12) {
      echo "Boa tarde!";
  }

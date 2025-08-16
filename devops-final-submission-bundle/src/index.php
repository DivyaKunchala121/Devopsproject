<?php
  echo "<h1>AppleBite CI/CD Demo</h1>";
  echo "<p>Build Number: " . getenv('BUILD_NUMBER') . "</p>";
  echo "<p>If you can read this from TEST or PROD, your deployment worked!</p>";
?>

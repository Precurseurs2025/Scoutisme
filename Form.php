<?php

include 'headeract.php';

?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Recherche Reçu</title>
  <style>
    body{font-family:Arial;background:#f6f6f6;padding:40px; margin-top: 100px;}
    .box{max-width:400px;margin:auto;background:#fff;padding:20px;border-radius:8px;box-shadow:0 2px 6px rgba(0,0,0,.1)}
    input,button{width:100%;padding:10px;margin:8px 0;border:1px solid #ccc;border-radius:6px}
    button{background:purple;color:#fff;border:none;cursor:pointer}
    button:hover{background:#0056b3}
  </style>
</head>
<body>
  <div class="box">
    <h2 style="color: purple;">Consulter mon reçu</h2>
    <form method="post" action="Reçu.php">
      <label for="Matricule">Matricule :</label>
      <input type="text" name="Matricule" id="Matricule" required>
      <button type="submit">Voir mon reçu</button>
    </form>
  </div>
</body>
</html>
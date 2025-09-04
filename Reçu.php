<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

date_default_timezone_set('Africa/Abidjan');

// Connexion DB
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "scoutisme";
$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) die("Erreur connexion : " . $conn->connect_error);
$conn->set_charset('utf8mb4');

// Vérifier matricule
if (!isset($_POST['Matricule']) || empty(trim($_POST['Matricule']))) {
    die("Aucun matricule saisi. <a href='inscrit.php'>Retour</a>");
}
$matricule = trim($_POST['Matricule']);

// Requête
$sql = "SELECT Nom, Prenoms, Contact, Fonction, Choix 
        FROM tometah 
        WHERE Matricule = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $matricule);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Aucun reçu trouvé pour ce matricule. <a href='inscrit.php'>Réessayer</a>");
}
$row = $result->fetch_assoc();

// Associer choix → montant
$tarifs = [
    "OUI" => 1,
    "NON" => 3535,
];

// Si le choix existe dans les tarifs, on prend le montant, sinon 0
$montant = $tarifs[$row['Choix']] ?? 0;

// Générer numéro reçu + date
$numero_recu = "REC-" . date("Ymd") . "-" . rand(10000, 99999);
$date_recu   = date("d/m/Y H:i:s");

// sécuriser affichage
function e($str) {
    return htmlspecialchars($str, ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Reçu</title>
  <style>
    body{font-family:Arial;background:#f6f6f6;padding:30px}
    .recu{max-width:600px;margin:auto;background:#fff;padding:20px;border-radius:8px;box-shadow:0 2px 6px rgba(0,0,0,.1)}
    h2{text-align:center}
    hr{border:none;border-top:1px solid #ddd;margin:12px 0}
  </style>
</head>
<body>
  <div class="recu">
    <h2>Reçu</h2>
    <p><strong>Numéro :</strong> <?php echo e($numero_recu); ?></p>
    <p><strong>Date :</strong> <?php echo e($date_recu); ?></p>
    <hr>
    <p><strong>Nom :</strong> <?php echo e($row['Nom']); ?></p>
    <p><strong>Prénoms :</strong> <?php echo e($row['Prenoms']); ?></p>
    <p><strong>Contact :</strong> <?php echo e($row['Contact']); ?></p>
    <p><strong>Fonction :</strong> <?php echo e($row['Fonction']); ?></p>
    <p><strong>Choix :</strong> <?php echo e($row['Choix']); ?></p>
    <p><strong>Montant :</strong> <?php echo number_format($montant, 0, ',', ' '); ?> FCFA</p>
    <hr>
    <p style="text-align:center;">Merci pour votre enregistrement</p>
  </div>
</body>
</html>
<?php
$stmt->close();
$conn->close();

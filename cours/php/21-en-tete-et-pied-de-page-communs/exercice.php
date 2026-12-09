<?php
$titrePage = "Rejoindre la compétition";
$pageActuelle = "Rejoindre la compétition";

if (isset($_POST['pseudo']) && !empty($_POST['pseudo'])) {
    $pseudoSaisi = htmlspecialchars($_POST['pseudo']);
} else {
    $pseudoSaisi = '';
}

if (isset($_POST['equipe']) && !empty($_POST['equipe'])) {
    $equipeSaisie = htmlspecialchars($_POST['equipe']);
} else {
    $equipeSaisie = '';
}

if (!empty($pseudoSaisi) && !empty($equipeSaisie)) {
    $messageAccueil = '<p>Bienvenue ' . $pseudoSaisi . ' dans l\'équipe ' . $equipeSaisie . ' !</p>';
} else {
    $messageAccueil = '';
}

$poste = htmlspecialchars($_GET['poste'] ?? 'Aucun poste sélectionné');

include 'entete.php';
?>

<h1>Rejoindre la compétition</h1>
<p>Poste consulté : <?php echo $poste; ?></p>

<?php echo $messageAccueil; ?>

<form method="post" action="exercice.php">
    <label for="pseudo">Choisir un pseudo :</label>
    <input type="text" id="pseudo" name="pseudo" required>

    <br><br>

    <label for="equipe">Nom de votre équipe :</label>
    <input type="text" id="equipe" name="equipe" required>

    <br><br>

    <button type="submit">Valider</button>
</form>

<h2>Choisir un poste</h2>
<ul>
    <li><a href="exercice.php?poste=Duelliste">Duelliste</a></li>
    <li><a href="exercice.php?poste=Support">Support</a></li>
    <li><a href="exercice.php?poste=Sentinelle">Sentinelle</a></li>
</ul>

<?php include 'pied.php'; ?>

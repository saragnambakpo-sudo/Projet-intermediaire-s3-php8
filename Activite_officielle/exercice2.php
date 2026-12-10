<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercice 2 - Traitement de notes</title>
</head>
<body>

    <h2>Exercice 2 : Traitement d'un tableau de notes</h2>

    <?php
        // 1. Création du tableau de 5 notes entre 0 et 20
        $notes = [14, 8.5, 19, 12, 15.5];

        // Affichage des notes de départ
        echo "<b>Notes initiales :</b> " . implode(", ", $notes) . "<br><br>";

        // 2. Afficher la note max
        $noteMax = max($notes);
        echo "<b>Note maximale :</b> " . $noteMax . "<br>";

        // 3. Afficher la note min
        $noteMin = min($notes);
        echo "<b>Note minimale :</b> " . $noteMin . "<br>";

        // 4. Calculer la moyenne (arrondie à 2 décimales)
        $somme = array_sum($notes);
        $totalElements = count($notes);
        $moyenne = $somme / $totalElements;
        echo "<b>Moyenne des notes :</b> " . number_format($moyenne, 2) . "<br><br>";

        // 5. Trier par ordre décroissant et afficher
        rsort($notes); // rsort() trie le tableau du plus grand au plus petit
        echo "<b>Notes triées par ordre décroissant :</b> " . implode(" > ", $notes);
    ?>

</body>
</html>
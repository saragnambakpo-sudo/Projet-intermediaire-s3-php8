<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercice 3 - Tableau et Fonctions</title>
</head>
<body>

    <h2>Exercice 3 : Fonctions et génération de nombres aléatoires</h2>

    <?php
        // 1. Création du tableau de 10 entiers aléatoires entre 1 et 100
        $nombres = [];
        for ($i = 0; $i < 10; $i++) {
            $nombres[] = rand(1, 100);
        }

        // 2. Définition des fonctions

        // Fonction pour afficher le contenu du tableau
        function afficherTableau($tab) {
            echo "<b>Contenu du tableau :</b> " . implode(", ", $tab) . "<br>";
        }

        // Fonction pour calculer la somme des éléments du tableau
        function sommeTableau($tab) {
            return array_sum($tab);
        }

        // Fonction pour calculer la moyenne des éléments du tableau
        function moyenneTableau($tab) {
            if (count($tab) === 0) return 0;
            return array_sum($tab) / count($tab);
        }

        // Fonction pour compter le nombre d'éléments pairs
        function nombrePairs($tab) {
            $compteurPairs = 0;
            foreach ($tab as $nb) {
                if ($nb % 2 === 0) {
                    $compteurPairs++;
                }
            }
            return $compteurPairs;
        }

        // 3. Appel et utilisation des fonctions

        afficherTableau($nombres);
        
        $somme = sommeTableau($nombres);
        echo "<b>Somme des nombres :</b> " . $somme . "<br>";

        $moyenne = moyenneTableau($nombres);
        echo "<b>Moyenne des nombres :</b> " . number_format($moyenne, 2) . "<br>";

        $pairs = nombrePairs($nombres);
        echo "<b>Nombre d'éléments pairs :</b> " . $pairs . "<br>";
    ?>

</body>
</html>
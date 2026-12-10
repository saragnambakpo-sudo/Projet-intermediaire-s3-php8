<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercice 4 - Noms et Chaines</title>
</head>
<body>

    <h2>Exercice 4 : Manipulation de noms complets</h2>

    <?php
        // 1. Création du tableau de 5 noms complets
        $nomsComplets = [
            "Sara Gnambakpo",
            "Jean zaou",
            "Alice koffi",
            "Marc tyer",
            "Sophie bake"
        ];

        // 2. Définition des fonctions

        // Fonction pour afficher la liste brute des noms
        function afficherNoms($tab) {
            echo "<b>Liste des noms :</b><ul>";
            foreach ($tab as $nom) {
                echo "<li>" . htmlspecialchars($nom) . "</li>";
            }
            echo "</ul>";
        }

        // Fonction pour afficher les noms entièrement en majuscules
        function nomEnMajuscules($tab) {
            echo "<b>Noms en majuscules :</b><ul>";
            foreach ($tab as $nom) {
                // mb_strtoupper gère correctement les caractères accentués
                echo "<li>" . mb_strtoupper($nom, 'UTF-8') . "</li>";
            }
            echo "</ul>";
        }

        // Fonction pour séparer et afficher uniquement le prénom de chaque personne
        function prenomNom($tab) {
            echo "<b>Prénoms extraits :</b><ul>";
            foreach ($tab as $personne) {
                // explode découpe la chaîne à chaque espace
                $elements = explode(" ", $personne);
                $prenom = $elements[0]; 
                echo "<li>Prénom : " . htmlspecialchars($prenom) . "</li>";
            }
            echo "</ul>";
        }

        // 3. Appel des fonctions
        afficherNoms($nomsComplets);
        nomEnMajuscules($nomsComplets);
        prenomNom($nomsComplets);
    ?>

</body>
</html>
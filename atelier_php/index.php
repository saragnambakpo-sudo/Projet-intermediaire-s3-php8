<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atelier PHP 8</title>
</head>
<body>
    <!-- Affichage HTML basique -->
    <b>Bonjour je suis HTML</b><br>

    <!-- Script PHP exécuté côté serveur -->
    <?php
        echo "<p> Hello je suis PHP </p>";
    ?>

    <!-- Script JavaScript exécuté côté client dans le navigateur -->
    <script>
        document.write("Bonjour je suis Javascript");
    </script>

    <br>
    <?php
        echo "Bonjour je suis PHP";
    ?>
    
    <hr>

    <!-- 2.3 Variables, calculs et concaténation -->
    <?php
        // Déclaration des variables initiales
        $nom = "Sara";
        $age = 25;
        
        // Affichage des informations
        echo "Je m'appelle $nom et j'ai $age ans.";
        echo "<br>";
        
        // Calcul dynamique de l'année de naissance
        $anneeCourante = (int)date('Y');
        $anneeNaissance = $anneeCourante - $age;
        echo "Année de naissance estimée : $anneeNaissance";
    ?>

    <hr>

    <!-- 2.4 Structures de contrôle : Conditions et Boucles -->
    <?php 
        // Réaffectation de la variable $age pour le test de majorité
        $age = 17;
        
        // Test conditionnel
        if ($age < 18) {
            echo "Vous êtes mineur.";
        } else {
            echo "Vous êtes majeur.";
        }

        echo "<hr>";

        // Boucle for avec la variable d'itération $i
        for ($i = 1; $i <= 10; $i++) {
            echo $i . " ";
        }
    ?>

    <hr>

    <!-- 2.5 Tableaux numériques et Fonctions -->
    <?php 
        // Déclaration du tableau de notes
        $notes = [12, 8, 15, 19, 10];
        
        // Operations statistiques sur le tableau $notes
        echo "Max : " . max($notes);
        echo "<br>Min : " . min($notes);
        echo "<br>Moyenne : " . number_format(array_sum($notes) / count($notes), 2);
        
        // Déclaration de la fonction avec les paramètres $a et $b
        function somme($a, $b) {
            return $a + $b;
        }
        
        // Appel de la fonction
        echo "<br>Somme(5,7) = " . somme(5, 7);
    ?>
</body>
</html>
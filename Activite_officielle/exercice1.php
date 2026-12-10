<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercice 1 - Les bases de PHP</title>
    <link rel="stylesheet" href="style.css">
   
</head>
<body>

    <!-- Question 1 — Les bases du PHP -->
    <h2>Question 1 — Les bases du PHP</h2>
    <?php
        echo "Bonjour, monde !";
    ?>
    <p>
        <strong>Explication :</strong> L'instruction <code>echo</code> est utilisée en PHP pour envoyer du texte ou du HTML au navigateur. 
        Le code s'exécute entièrement sur le serveur PHP, qui génère ensuite une réponse transmise au client.
    </p>

    <hr>

    <!-- Question 2 — Variables et opérateurs -->
    <h2>Question 2 — Variables et opérateurs</h2>
    <?php
        // 2.1 Créer $nom et $age et les afficher dans une phrase
        $nom = "Sara";
        $age = 20;
        echo "Je m'appelle $nom et j'ai $age ans.<br>";

        // 2.2 Calculer l'année de naissance et l'afficher
        $anneeCourante = (int)date('Y');
        $anneeNaissance = $anneeCourante - $age;
        echo "Année de naissance estimée : $anneeNaissance";
    ?>

    <hr>

    <!-- Question 3 — Structures de contrôle -->
    <h2>Question 3 — Structures de contrôle</h2>
    <?php
        // 3.1 Majeur/mineur selon l'âge
        if ($age >= 18) {
            echo "Statut : Vous êtes majeur.<br>";
        } else {
            echo "Statut : Vous êtes mineur.<br>";
        }

        echo "<br><strong>Boucle for (1 à 10) :</strong><br>";
        
        // 3.2 Boucle for : afficher 1 à 10
        for ($i = 1; $i <= 10; $i++) {
            echo $i . " ";
        }
    ?>

    <hr>

    <!-- Question 4 — Fonctions -->
    <h2>Question 4 — Fonctions</h2>
    <?php
        // 4.1 Somme de deux nombres
        function somme($a, $b) {
            return $a + $b;
        }
        echo "La somme de 15 et 25 est : " . somme(15, 25) . "<br><br>";

        // 4.2 Générer un tableau HTML à partir d'un tableau PHP (noms/âges)
        $personnes = [
            "Alice" => 25,
            "Bob" => 30,
            "Sara" => 20,
            "Koffi" => 18
        ];

        echo "<strong>Tableau des personnes :</strong>";
        echo "<table>";
        echo "<tr><th>Nom</th><th>Âge</th></tr>";
        
        foreach ($personnes as $nomPersonne => $agePersonne) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($nomPersonne) . "</td>";
            echo "<td>" . $agePersonne . " ans</td>";
            echo "</tr>";
        }
        
        echo "</table>";
    ?>

    <hr>

    <!-- Question 5 — Manipulation de fichiers -->
    <h2>Question 5 — Manipulation de fichiers</h2>
    <?php
        $cheminFichier = "mon_fichier.txt";

        // 5.1 Créer un fichier texte et y écrire un message
        $fichier = fopen($cheminFichier, "w");
        fwrite($fichier, "Bonjour ! Ceci est un message de test écrit via un script PHP.");
        fclose($fichier);
        echo "Le fichier <em>$cheminFichier</em> a été créé et rempli avec succès.<br><br>";

        // 5.2 Lire le contenu du fichier et l'afficher
        if (file_exists($cheminFichier)) {
            $contenuLu = file_get_contents($cheminFichier);
            echo "<strong>Contenu lu dans le fichier :</strong><br>";
            echo "<blockquote>" . htmlspecialchars($contenuLu) . "</blockquote>";
        }
    ?>

</body>
</html>
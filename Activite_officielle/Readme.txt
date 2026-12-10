# Projet PHP 8.x — Niveau Intermédiaire (Semaine 3)

**Auteur :** Sara Gnambakpo  
**Programme :** D-CLIC (OIF) — Développement Web Niveau Intermédiaire

Ce dépôt regroupe l'atelier guidé et l'activité officielle réalisés en **PHP 8.x** sous **Linux avec XAMPP**.

## Structure du projet
* **`atelier_php/`** (Volet A) : Découverte de l'environnement serveur local, affichage dynamique, variables, conditions, boucles et tableaux.
* **`Activite_officielle/`** (Volet B) : Exercices pratiques (1 à 4) couvrant le calcul d'âge, la génération de tableaux HTML, la lecture/écriture de fichiers texte et les fonctions statistiques.

## Comment exécuter le projet en local (Linux / XAMPP)

1. **Copier les dossiers** dans le répertoire `htdocs` de XAMPP :
   ```bash
   sudo cp -r atelier_php Activite_officielle /opt/lampp/htdocs/
   ```

2. **Démarrer le serveur local Apache** :
   ```bash
   sudo /opt/lampp/lampp start
   ```

3. **Accéder aux pages dans le navigateur** :
   * Atelier guidé : `http://localhost/atelier_php/`
   * Activité officielle : `http://localhost/Activite_officielle/`

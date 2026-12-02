# Hôpital — Gestion des patients et des rendez-vous

Application web de gestion hospitalière permettant d'enregistrer des patients
et de planifier leurs rendez-vous. L'interface est responsive (mobile et bureau)
et le code suit une séparation claire entre pages, traitement et configuration.

![PHP](https://img.shields.io/badge/PHP_8-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?logo=mysql&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-38B2AC?logo=tailwindcss&logoColor=white)

---

## Fonctionnalités

- **Ajouter un patient** : formulaire avec validation et enregistrement sécurisé (requêtes préparées).
- **Lister les patients** : tableau responsive, tri alphabétique.
- **Prendre un rendez-vous** : sélection d'un patient et d'une date/heure.
- **Lister les rendez-vous** : jointure patient ↔ rendez-vous, tri chronologique.

## Stack technique

| Domaine         | Outils                                      |
|-----------------|---------------------------------------------|
| Back-end        | PHP 8, PDO (requêtes préparées)             |
| Base de données | MySQL / MariaDB (administration phpMyAdmin) |
| Front-end       | HTML5, Tailwind CSS (compilé via npm)       |
| Versioning      | Git / GitHub                                |
| Éditeur         | VS Code                                     |

## Structure du projet

```
HOPITAL/
├── assets/              Ressources statiques (CSS, JS, images)
├── process/             Traitement des formulaires (INSERT, UPDATE…)
├── public/              Pages accessibles (interface utilisateur)
├── utils/               Configuration et connexion à la base
├── .gitignore
└── README.md
```

## Prérequis

- PHP 8 ou supérieur
- MySQL / MariaDB (XAMPP, MAMP ou WAMP)
- Node.js + npm (compilation de Tailwind CSS)

## Installation

1. **Cloner le dépôt**

   ```bash
   git clone https://github.com/ANTHONYDEWEB/HOSPITAL.git
   cd HOSPITAL
   ```

2. **Installer les dépendances front-end**

   ```bash
   npm install
   ```

3. **Créer la base de données** `hopital2n` dans phpMyAdmin, puis exécuter le script :

   ```sql
   CREATE DATABASE IF NOT EXISTS hopital2n
     CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   USE hopital2n;

   CREATE TABLE patients (
       id        INT AUTO_INCREMENT PRIMARY KEY,
       lastname  VARCHAR(100) NOT NULL,
       firstname VARCHAR(100) NOT NULL,
       birthdate DATE,
       phone     VARCHAR(20),
       mail      VARCHAR(150)
   );

   CREATE TABLE appointments (
       id         INT AUTO_INCREMENT PRIMARY KEY,
       datehour   DATETIME NOT NULL,
       patient_id INT NOT NULL,
       FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE
   );
   ```

4. **Configurer la connexion** dans `utils/db.connect.php`
   (adapter `$host`, `$dbname`, `$user`, `$pass` à votre environnement).

5. **Compiler Tailwind CSS**

   ```bash
   npx tailwindcss -i ./assets/styles/input.css -o ./assets/styles/style.css --watch
   ```

6. **Lancer le projet** : ouvrir `public/index.php` dans le navigateur.

## Modèle de données

**patients**

| Colonne   | Type         | Description        |
|-----------|--------------|--------------------|
| id        | INT (PK)     | Identifiant unique |
| lastname  | VARCHAR(100) | Nom                |
| firstname | VARCHAR(100) | Prénom             |
| birthdate | DATE         | Date de naissance  |
| phone     | VARCHAR(20)  | Téléphone          |
| mail      | VARCHAR(150) | Adresse e-mail     |

**appointments**

| Colonne    | Type     | Description                   |
|------------|----------|-------------------------------|
| id         | INT (PK) | Identifiant unique            |
| datehour   | DATETIME | Date et heure du rendez-vous  |
| patient_id | INT (FK) | Référence vers `patients(id)` |

## Évolutions prévues

- Modification et suppression d'un patient
- Gestion des médecins et des spécialités
- Affichage des rendez-vous du jour
- Authentification de l'administrateur

## Auteur

**Anthony PORTE** — Développeur Web

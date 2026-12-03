# Sécurité de l'application

## 1. Injection SQL → requêtes préparées

Toute requête qui reçoit une donnée utilisateur passe par `prepare()` + `execute([...])`.
La valeur est transmise **séparément** de la requête : elle ne peut pas être interprétée
comme du code SQL.

```php
// process/ajout-patient.php
$stmt = $pdo->prepare(
    "INSERT INTO patients (lastname, firstname, birthdate, phone, mail)
     VALUES (?, ?, ?, ?, ?)"
);
$stmt->execute([$lastname, $firstname, $birthdate, $phone, $mail]);
```

Les 3 `$pdo->query()` restants (`ajout-rendezvous.php`, `liste-rendezvous.php`,
`rendezvous.php`) ne contiennent **aucune variable** : ce sont des listes statiques
pour les menus déroulants, donc sans risque d'injection.

## 2. XSS (injection de HTML/JavaScript) → `htmlspecialchars()`

Toute donnée issue de la base ou de l'URL est échappée **à l'affichage** :

```php
// public/liste-patients.php
<td class="p-3 font-medium"><?= htmlspecialchars($p['lastname']) ?></td>
```

Sans cela, un patient nommé `<script>alert(1)</script>` exécuterait du code
dans le navigateur de l'utilisateur.

## 3. Identifiants forcés en entier

Tout `id` venant de l'URL ou d'un formulaire est converti en entier : une valeur
comme `?id=abc` devient `0` et est rejetée.

```php
// public/profil-patient.php
$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) { header('Location: liste-patients.php'); exit; }
```

## 4. Fichiers de traitement non appelables directement

Les fichiers de `process/` vérifient la méthode HTTP : ouverts directement dans le
navigateur (GET), ils redirigent au lieu de s'exécuter.

```php
// process/ajout-patient.php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../public/ajout-patient.php');
    exit;
}
```

## 5. `UPDATE` et `DELETE` toujours accompagnés de `WHERE id = ?`

```php
// process/supprimer-patient.php
$stmt = $pdo->prepare("DELETE FROM patients WHERE id = ?");
$stmt->execute([$id]);
```

Sans clause `WHERE`, la requête supprimerait **toutes** les lignes de la table.
C'est la règle la plus importante du DML.

## 6. Redirection après traitement

Après chaque écriture, le script redirige puis `exit` : on évite la
re-soumission du formulaire avec F5 (double enregistrement).

```php
header('Location: ../public/liste-patients.php?ok=1');
exit;
```

## 7. Validation côté serveur

Le navigateur (`required`, `type="email"`) n'est qu'un confort : on peut envoyer
une requête sans passer par le formulaire. La validation réelle est en PHP.

```php
$lastname = trim($_POST['lastname'] ?? '');

if ($lastname === '' || $birthdate === '' || $mail === '') {
    header('Location: ../public/ajout-patient.php?erreur=champs');
    exit;
}

if (!filter_var($mail, FILTER_VALIDATE_EMAIL)) {
    header('Location: ../public/ajout-patient.php?erreur=mail');
    exit;
}
```

## 8. Transaction pour les écritures multiples

Exercice 14 (patient + rendez-vous) : soit les deux `INSERT` réussissent, soit aucun.
Pas de patient orphelin possible.

```php
// process/ajout-patient-rendez-vous.php
try {
    $pdo->beginTransaction();
    // INSERT patients …
    $patient_id = (int) $pdo->lastInsertId();
    // INSERT appointments …
    $pdo->commit();
} catch (Exception $e) {
    $pdo->rollBack();
    header('Location: ../public/ajout-patient-rendez-vous.php?erreur=echec');
    exit;
}
```

## 9. Configuration PDO

`utils/db.connect.php` :

```php
PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // erreurs = exceptions
PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,      // tableaux associatifs
PDO::ATTR_EMULATE_PREPARES   => false,                 // vraies requêtes préparées
"mysql:host=$host;dbname=$dbname;charset=utf8mb4"      // encodage complet
```

## 10. Limites assumées (hors périmètre du sujet)

| Point | Risque | Pourquoi il n'est pas traité |
|---|---|---|
| Pas d'authentification | toute personne ayant l'URL peut agir | le sujet ne fournit pas de table `utilisateurs` |
| Pas de jeton CSRF | un site tiers pourrait déclencher une action | notion avancée, hors périmètre |
| Suppression en GET (`supprimer-patient.php?id=3`) | suppression déclenchable par un lien | **format imposé par les exercices 10 et 11** |
| Identifiants de la base en clair | fuite si le dépôt devient public | projet local ; en production : fichier `.env` non versionné |

## 11. Hygiène du dépôt

- `.gitignore` exclut `node_modules/`, `.env`, `vendor/`
- jamais de secret ni de dump de base dans le dépôt
- historique de commits lisible, une intention par commit
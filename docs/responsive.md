
# Adaptation responsive (mobile → desktop)

## 1. Approche

Site développé en **mobile-first** avec Tailwind CSS v4 : le style de base vise le
petit écran, puis les points de rupture (`md:`, `lg:`) enrichissent la mise en page.

| Breakpoint | Largeur | Usage |
|---|---|---|
| *(base)* | < 640 px | téléphone |
| `sm:` | ≥ 640 px | grand téléphone |
| `md:` | ≥ 768 px | tablette (menu classique + burger) |
| `lg:` | ≥ 1024 px | ordinateur |

## 2. Balise viewport

`public/includes/header.php`, dans le `<head>` — indispensable pour que le mobile
n'affiche pas une version « dézoomée » du site :

```html
<meta name="viewport" content="width=device-width, initial-scale=1.0">
```

## 3. Conteneur fluide

Chaque page est centrée et bornée en largeur, avec des marges internes :

```html
<div class="max-w-4xl mx-auto p-4 md:p-8">
```

`max-w-*` limite la largeur sur grand écran, `mx-auto` centre, `p-4 md:p-8`
réduit les marges sur mobile.

## 4. Menu burger

### a) Bascule CSS (dans `header.php`)

```css
.nav-desktop { display: none; }        /* masque le menu sous 768 px */
#menu-btn    { display: inline-flex; } /* burger visible sous 768 px */

@media (min-width: 768px) {
  .nav-desktop { display: flex; }      /* menu visible à partir de 768 px */
  #menu-btn    { display: none; }      /* burger masqué */
}
```

### b) Le bouton (accessible : zone tactile 44 × 44 px, `aria-expanded`)

```html
<button id="menu-btn" type="button" aria-label="Ouvrir le menu"
        aria-expanded="false" aria-controls="menu-mobile">☰</button>
```

### c) Le panneau, fermé par défaut grâce à la classe `hidden`

```html
<nav id="menu-mobile" class="hidden"> … </nav>
```

### d) Le script (`public/includes/footer.php`, avant `</body>`)

```javascript
btn.addEventListener('click', function () {
  const ouvert = !menu.classList.contains('hidden');
  menu.classList.toggle('hidden');                    // ouvre / ferme
  btn.setAttribute('aria-expanded', String(!ouvert)); // accessibilité
});
```

Aucun framework JavaScript : 8 lignes de JS natif.

## 5. Tableaux sur mobile

`public/liste-patients.php` — les colonnes secondaires sont masquées sous 768 px,
et le tableau défile horizontalement au lieu de casser la page :

```html
<td class="p-3 hidden md:table-cell">…</td>
<div class="… overflow-x-auto">
```

## 6. Grilles de cartes

```html
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
```

1 colonne sur téléphone → 2 sur grand téléphone/tablette → 3 sur ordinateur.

## 7. Tests effectués (outil d'appareils de Chrome, `Ctrl+Shift+M`)

| Appareil | Largeur | Résultat |
|---|---|---|
| iPhone SE | 375 px | burger visible, 1 carte/ligne, aucun défilement horizontal |
| iPhone 16 Pro Max | 440 px | burger visible |
| iPad Mini | 768 px | menu classique, burger masqué |
| iPad Pro | 1024 px | 3 colonnes |
| Nest Hub Max | 1280 px | contenu centré |

## 8. Point technique : le CSS est généré

`assets/styles/style.css` est **produit** par Tailwind à partir de
`assets/styles/input.css` et des classes présentes dans les fichiers PHP :

```bash
npm run dev     # régénération automatique pendant le développement
```

Le fichier généré est **versionné** dans le dépôt afin que le site s'affiche
correctement sans lancer le build.
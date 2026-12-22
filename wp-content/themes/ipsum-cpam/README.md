# Ipsum CPAM : thème enfant d'Ipsum pour cpam.taxiapp.club

Mise en page et code du calculateur taxi conventionné (shortcode `[cpam_calculateur2]`) sur le thème Ipsum, optimisés pour téléphone. Depuis la version 1.2.0, le calculateur est dans le thème (`inc/cpam-calculateur.php`) et non plus dans Code Snippets : l'ancien snippet n°14 est désactivé.

## Contenu

| Fichier | Rôle |
| --- | --- |
| `style.css` | En-tête du thème enfant (`Template: ipsum`) et styles généraux |
| `inc/cpam-calculateur.php` | Le calculateur : shortcode, styles, calculs et facture |
| `inc/pdf-form.php` + `assets/pdfjs/` | Shortcode `[pdf_form]` : formulaire PDF remplissable dans la page (PDF.js 6.5 de Mozilla, licence Apache 2.0), boutons Enregistrer / Imprimer avec les saisies |
| `llms.txt` + `inc/llms.php` | Texte servi à l'adresse `/llms.txt` pour les moteurs IA |
| `functions.php` | Choix automatique du gabarit, chargement du CSS et du script du calculateur |
| `theme.json` | Déclare le gabarit « Calculateur CPAM (pleine largeur) » |
| `parts/header.html` | En-tête de toutes les pages : nom du site (lien vers l'accueil) et menu Calculateur / Facture et annexe / Règles de calcul, toujours visible sur téléphone |
| `templates/page-calculateur.html` | En-tête + contenu pleine largeur + pied de page, sans titre de page en double ni barre de recherche collée en bas |
| `assets/css/calculateur.css` | Couleurs et polices d'Ipsum, mise en page tablette et téléphone |
| `assets/js/calculateur-mobile.js` | Cache la barre « Total » quand la facture est à l'écran ou pendant la saisie au clavier |

## Menu et nom du site

- Le menu est écrit dans `parts/header.html` avec les trois pages du site (identifiants 24037, 24383, 24261). Pour ajouter une page plus tard, ajouter une ligne `wp:navigation-link` dans ce fichier, ou modifier l'en-tête dans Apparence > Éditeur.
- « Titre du site » est vide dans Réglages > Général. Tant qu'il l'est, le thème affiche « Taxi CPAM » dans l'en-tête et l'onglet du navigateur. Dès qu'un titre est saisi dans WordPress, c'est lui qui s'affiche.

## Ce que change le gabarit

- Un seul H1 (celui du calculateur) au lieu de deux.
- La barre de recherche collée en bas d'Ipsum est retirée sur cette page : elle chevauchait la barre « Total / Voir la facture ».
- Les marges du thème ne s'ajoutent plus à celles du calculateur.

Le gabarit s'applique tout seul aux pages qui contiennent le shortcode. Il reste sélectionnable à la main (Page > Gabarit > « Calculateur CPAM (pleine largeur) »). Si un autre gabarit est choisi explicitement sur la page, il garde la priorité.

## Ce que change le CSS sur téléphone

- Champs et boutons de 48 px, cases à cocher plus grandes, choix exclusifs pleine largeur.
- Cartes trajet et facture bord à bord.
- Adresses l'une sous l'autre, bouton « Mesurer la distance » pleine largeur.
- Heures de prise en charge et de dépose côte à côte, champs patients deux par deux.
- Barre « Total » translucide, masquée quand la facture est visible ou que le clavier est ouvert.
- Impression : la facture seule.

## Installation

1. Envoyer le dossier `ipsum-cpam` dans `wp-content/themes/` (FTP OVH), ou téléverser `ipsum-cpam.zip` dans Apparence > Thèmes > Ajouter.
2. **Avant d'activer** : les réglages faits dans l'éditeur de site pour Ipsum (styles globaux, gabarits et parties modifiés, CSS additionnel) sont rattachés au thème Ipsum et ne passent pas au thème enfant. Utiliser « Prévisualiser » dans Apparence > Thèmes pour vérifier l'en-tête, le menu et le pied de page.
3. Activer « Ipsum CPAM ».
4. Vider le cache (extension de cache ou CDN) s'il y en a un.

Retour arrière : réactiver Ipsum. Rien n'est supprimé.

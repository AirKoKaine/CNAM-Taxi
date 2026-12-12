# Ipsum CPAM : thème enfant d'Ipsum pour cpam.taxiapp.club

Mise en page du calculateur taxi conventionné (shortcode `[cpam_calculateur2]`, extension Code Snippets) sur le thème Ipsum, optimisée pour téléphone. Le snippet n'est pas modifié : les calculs restent identiques.

## Contenu

| Fichier | Rôle |
| --- | --- |
| `style.css` | En-tête du thème enfant (`Template: ipsum`) et styles généraux |
| `functions.php` | Choix automatique du gabarit, chargement du CSS et du script du calculateur |
| `theme.json` | Déclare le gabarit « Calculateur CPAM (pleine largeur) » |
| `templates/page-calculateur.html` | En-tête + contenu pleine largeur + pied de page, sans titre de page en double ni barre de recherche collée en bas |
| `assets/css/calculateur.css` | Couleurs et polices d'Ipsum, mise en page tablette et téléphone |
| `assets/js/calculateur-mobile.js` | Cache la barre « Total » quand la facture est à l'écran ou pendant la saisie au clavier |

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

<?php

/**
 * @license    GPL 2 (https://www.gnu.org/licenses/gpl.html)
 *
 * @author Schplurtz le Déboulonné <Schplurtz@laposte.net>
 */
$lang['cdn-provider']          = 'Fournisseur de service CDN (réseau de livraison de contenu) pour les fichiers KaTeX.';
$lang['cdn-provider_o_self-hosted'] = 'Hébergé en local sans utilisation de CDN';
$lang['cdn-provider_o_bootcdn'] = 'BootCDN';
$lang['cdn-provider_o_cdnjs']  = 'cdnjs';
$lang['cdn-provider_o_unpkg']  = 'UNPKG';
$lang['cdn-provider_o_jsdelivr'] = 'jsDelivr';
$lang['cdn-provider_o_jshub']  = 'jsHub';
$lang['cdn-provider_o_staticfile'] = 'Staticfile CDN';
$lang['extension-copy-tex']    = 'Activer l\'extesion "Copier-TeX". Sélectionner et copier des éléments rendus par KaTeX copie leur source LaTeX dans le press-papier.';
$lang['extension-mhchem']      = 'Activer l\'extension "mhchem". Produit de belles équations chimiques facilement.';
$lang['option-displaymode']    = 'Traiter et rendre les expressions en mode affichage. Le mode affichage commence par <code>\displaystyle</code>, et ainsi par exemple <code>\int</code> et <code>\sum</code> sont grands.';
$lang['option-output']         = 'langage de balisage produit.';
$lang['option-delimiters']     = 'Liste des délimiteurs pour la recherche des expressions, utilisé dans le même ordre que la liste.';
$lang['option-ignored-tags']   = 'Liste des types de nœuds à ignorer lors de l\'analyse du DOM';
$lang['option-ignored-classes'] = 'Liste des nom de classes des nœuds à ignorer lors de l\'analyse du DOM.';
$lang['option-throwonerror']   = 'Affiche <code>ParseError</code> lorsque KaTeX rencontre une commande inconnue ou une syntaxe LaTeX inconnue ; sinon KaTeX rendra ces commandes avec la couleur indiquée.';
$lang['option-error-color']    = 'La couleur pour les commandes inconnues ou les syntaxes LaTeX invalides lorsque "throwonerror" est réglée sur <code>faux</code>.';
$lang['option-macros']         = 'Collection de macros personnalisées. Chaque macro correspond au remplacement indiqué.';

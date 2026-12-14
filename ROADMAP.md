# Feuille de route

## Phases terminées
- **0.0.1** : simulateur, comparateur, remboursement anticipé, capacité d'emprunt, quotas, historique, exports, partage par lien
- **0.1.0** : connexion via Portier (OpenID Connect, PKCE, RS256 par JWKS), documentation et tests
- **0.2.0** : inscription via Portier (création du compte au retour, bouton sur `/register`)
- **0.3.0** : mise en ligne (404 propre, SEO et Open Graph, favicon, pages légales, Umami, sauvegarde MySQL, nginx durci)

## Phase — À venir
- [ ] Déclarer le client `loan` dans Portier et remplir `.env` en production (Charles)
- [ ] Réinitialisation du mot de passe (« Mot de passe oublié ? » est encore inactif)
- [ ] Refonte visuelle aux jetons de la charte Graphite (le thème Vuexy violet et ses dégradés restent)
- [ ] Héberger la police Public Sans (retirer l'appel à Google Fonts)
- [ ] Textes alternatifs et images en WebP à vérifier page par page

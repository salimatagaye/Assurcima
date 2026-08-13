# AssurCIMA Platform

Application web PHP + MySQL (XAMPP) pour la gestion complete du cycle assurance:
- Catalogue produits (auto, habitation, sante, vie, professionnel)
- Devis en ligne avec questionnaire
- Calcul de cotisation minimale et de cotisation estimee
- Souscription avec KYC et signature electronique
- Generation police/attestation exportable en PDF (via impression navigateur)
- Gestion des cotisations et prelevement auto
- Declaration et suivi des sinistres
- Chiffrage indemnisation (franchise, plafond, vetuste)
- Decision (accepte, refuse, partiel)
- Rapport sinistre exportable PDF (impression)
- Statistiques de sinistralite et ratio S/P
- Authentification et roles (client, gestionnaire, admin)
- Protection CSRF et validations serveur avancees
- Journal d'audit CIMA des actions sensibles
- Export PDF natif cote serveur via Dompdf
- Regles sinistres configurables par produit (admin)
- Refus sinistre: dossier classe + message client obligatoire

## Prerequis

- XAMPP installe (Apache + MySQL)
- PHP 8.0+

## Installation rapide

1. Placer le dossier du projet dans le repertoire web XAMPP (par exemple htdocs).
2. Demarrer Apache et MySQL depuis XAMPP Control Panel.
3. Creer la base et les tables:
   - Ouvrir phpMyAdmin
   - Executer le script sql/schema.sql
   - Puis executer le script sql/seed.sql
  - Si vous avez deja une ancienne base en place, executer sql/upgrade_v2_security.sql
  - Si upgrade_v2_security.sql signale des colonnes deja existantes, executer sql/upgrade_v3_claim_rules.sql
  - Pour activer le classement auto des refus + message client, executer sql/upgrade_v4_claim_refusal_closure.sql
4. Verifier la connexion DB dans app/config/database.php
5. Installer Dompdf (PDF natif):
  - Installer Composer sur Windows
  - Dans le dossier projet, executer: composer install
6. Ouvrir dans le navigateur:
   - http://localhost/test/public/index.php
   - Adapter test selon le nom de ton dossier.

## Structure

- public/index.php: routeur principal
- app/core: logique metier, DB, helpers
- app/views: pages et layout
- sql: schema et seed

## Comptes par defaut

- admin@assurcima.sn / Admin@123
- manager@assurcima.sn / Manager@123
- client@assurcima.sn / Client@123

## Notes fonctionnelles

- Export PDF natif:
  - Police: onglet Souscription -> bouton Police PDF
  - Attestation: onglet Souscription -> bouton Attestation
  - Rapport de sinistre: onglet Sinistres -> bouton Rapport PDF
  - Si Dompdf n'est pas installe, un message d'erreur vous indique la commande a executer.
- Renouvellement/revalorisation:
  - Colonnes prevues dans contracts (auto_renew, revaluation_rate)
  - Peut etre automatise via tache cron/commande PHP planifiee.
- Regles sinistres:
  - Menu admin: Regles Sinistres
  - Parametres editables: franchise, plafond, vetuste, expertise requise
  - Ces regles sont appliquees automatiquement aux declarations client.
- Decision de sinistre refuse:
  - Le dossier passe automatiquement au statut closed
  - Un message client est obligatoire lors de la decision refuse
  - Le message est visible dans le suivi sinistres et le rapport PDF.

## Securisation recommandee (phase suivante)

- Signature electronique integree (prestataire tiers)
- MFA et politique de rotation mots de passe
- Chiffrement des pieces jointes sensibles
# Assurcima
# Assurcima

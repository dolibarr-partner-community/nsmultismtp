# NSMULTISMTP FOR [DOLIBARR ERP CRM](https://www.dolibarr.org)

## Informations

- Numéro du module : 136512
- Dernière mise à jour : 07/12/2026
- Éditeur : [NSINFO](https://www.ns-info.fr)
- Thème : Eldy Menu
- Licence : GPLv3
- Disponible sur : Windows - MacOS - Linux

### Version

- Version : 23.0.1
- PHP : 7.4 - 8.3
- Compatibilité : Dolibarr 20.0.0 - 24.0.x
- NSINFO Framework : 24.0.11 (intégré au module)
- Durée de garantie : 180 jours

## Liens

- Support & Assistance : [Forum dolibarr.fr](https://dolibarr.fr) / Par mail à contact@ns-info.fr
- Support déclaration : [Ticket](https://support.ns-info.fr/)
- Documentation : [Wiki](https://www.ns-info.fr/)
- D'autres modules développés par NSINFO disponibles sur [Dolistore.com](https://www.dolistore.com/index.php?controller=search&orderby=position&orderway=desc&tag=&website=marketplace&search_query=NSINFO)

## Fonctionnalités

Nsmultismtp : Multi SMTP par utilisateur, sans aucune modification du Core.

- **Un profil SMTP par utilisateur** : adresse et nom d'expéditeur, serveur, port, sécurité (STARTTLS, SSL / TLS), identifiant et mot de passe chiffré dans la base (jamais réaffiché), ou authentification OAuth2 (Google, Microsoft) par les services OAuth de Dolibarr ; un seul profil actif par utilisateur, profil désactivable
- **Envoi par la boîte de l'utilisateur** : un mail envoyé depuis un élément de Dolibarr (facture, devis, commande, tiers…) par un utilisateur qui a un profil actif part par le serveur SMTP de son profil, quelle que soit la configuration générale des e-mails (même « fonction mail de PHP ») ; sans profil, rien ne change
- **Mails acheminés au choix** (réglages) : mails des éléments, réponses aux tickets, notifications automatiques, campagnes d'e-mailing, autres mails ; le mail « mot de passe oublié » garde toujours la configuration générale
- **Expéditeur** : remplacé par l'adresse du profil (les fournisseurs refusent un autre expéditeur), avec le nom choisi dans le formulaire, l'adresse d'origine en adresse de réponse
- **Fournisseurs préréglés** : Gmail, Google Workspace, Microsoft 365, Outlook.com, OVH (MX Plan, Email Pro, Exchange), IONOS, Orange, Free, SFR, La Poste, Gandi, Infomaniak, o2switch, Yahoo, Zoho, iCloud, Brevo et tout autre serveur : un clic sur la tuile du fournisseur remplit serveur, port, sécurité et authentification, avec ce qu'il faut pour se connecter (mot de passe d'application, OAuth2…) et les liens vers les interfaces du fournisseur et de Dolibarr
- **Création en masse** : réglages communs (fournisseur, serveur, port, sécurité, authentification) choisis une fois, puis un profil par utilisateur coché (filtre par groupe), avec l'e-mail et le nom de l'utilisateur comme adresse et nom d'expéditeur, modifiables ; identifiant et mot de passe facultatifs par utilisateur
- **Tests** : bouton « Tester la connexion » (connexion, chiffrement et authentification, sans envoi) et envoi d'un mail de test ; dernier test, dernier envoi, nombre de mails envoyés et dernière erreur affichés sur la fiche
- **Fiche utilisateur** : onglet « Profil SMTP » (profil actif, état, création du profil) et menu « Mon profil SMTP »
- **Droits** : consulter, créer et modifier, supprimer les profils de tous les utilisateurs, ou gérer seulement son propre profil (donné par défaut)

## Sécurité des mots de passe

- **Chiffrement** : le mot de passe SMTP est chiffré (AES-256, fonction de chiffrement de Dolibarr) dès son enregistrement, à la création comme à la modification ; il n'est jamais stocké en clair dans la base
- **Déchiffrement** : uniquement au moment de l'envoi d'un mail ou d'un test de connexion, jamais pour l'affichage
- **Formulaire** : le champ du mot de passe est toujours vide à l'affichage ; le laisser vide conserve le mot de passe enregistré, une case permet de l'effacer ; la fiche affiche seulement « •••••••• »
- **Pas de double chiffrement** : modifier ou cloner un profil conserve le mot de passe chiffré tel quel
- **Journaux** : seuls le profil et le serveur utilisés sont journalisés, jamais le mot de passe
- **Clé de chiffrement** : clé unique de l'instance Dolibarr (fichier `conf.php`) ; si elle change (réinstallation, migration sans reprendre `conf.php`), les mots de passe enregistrés ne sont plus lisibles et doivent être ressaisis

## Traduction

- Français
- Anglais

## Installation

**Framework NSINFO intégré au module** : aucun autre module à installer (le module « NS INFO » n'est plus nécessaire).

### Méthode :

- Depuis le menu "Déployer/Installer un module externe" de Dolibarr :
- Glisser l'archive ZIP 'module_nsmultismtp-X.Y.Z' et cliquer sur "ENVOYER FICHIER"
- Activer le module dans la liste des Modules/Applications installés

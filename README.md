# NSMULTISMTP FOR [DOLIBARR ERP CRM](https://www.dolibarr.org)

## Informations

- Numéro du module : 136512
- Dernière mise à jour : 25/11/2026
- Éditeur : [NSINFO](https://www.ns-info.fr)
- Thème : Eldy Menu
- Licence : GPLv3
- Disponible sur : Windows - MacOS - Linux

### Version

- Version : 23.0.0
- PHP : 7.4 - 8.3
- Compatibilité : Dolibarr 20.0.0 - 24.0.x
- NSINFO Framework : 24.0.7
- Durée de garantie : 180 jours

## Liens

- Support & Assistance : [Forum dolibarr.fr](https://dolibarr.fr) / Par mail à contact@ns-info.fr
- Support déclaration : [Ticket](https://support.ns-info.fr/)
- Documentation : [Wiki](https://www.ns-info.fr/)
- Nsinfo Framework : [Télécharger Nsinfo](https://www.dolistore.com/product.php?id=713)
- D'autres modules développés par NSINFO disponibles sur [Dolistore.com](https://www.dolistore.com/index.php?controller=search&orderby=position&orderway=desc&tag=&website=marketplace&search_query=NSINFO)

## Fonctionnalités

Nsmultismtp : Multi SMTP par utilisateur, sans aucune modification du Core.

- **Un profil SMTP par utilisateur** : adresse et nom d'expéditeur, serveur, port, sécurité (STARTTLS, SSL / TLS), identifiant et mot de passe chiffré dans la base (jamais réaffiché), ou authentification OAuth2 (Google, Microsoft) par les services OAuth de Dolibarr ; un seul profil actif par utilisateur, profil désactivable
- **Envoi par la boîte de l'utilisateur** : un mail envoyé depuis un élément de Dolibarr (facture, devis, commande, tiers…) par un utilisateur qui a un profil actif part par le serveur SMTP de son profil, quelle que soit la configuration générale des e-mails (même « fonction mail de PHP ») ; sans profil, rien ne change
- **Mails acheminés au choix** (réglages) : mails des éléments, réponses aux tickets, notifications automatiques, campagnes d'e-mailing, autres mails ; le mail « mot de passe oublié » garde toujours la configuration générale
- **Expéditeur** : remplacé par l'adresse du profil (les fournisseurs refusent un autre expéditeur), avec le nom choisi dans le formulaire, l'adresse d'origine en adresse de réponse
- **Fournisseurs préréglés** : Gmail, Google Workspace, Microsoft 365, Outlook.com, OVH (MX Plan, Email Pro, Exchange), IONOS, Orange, Free, SFR, La Poste, Gandi, Infomaniak, o2switch, Yahoo, Zoho, iCloud, Brevo et tout autre serveur : un clic sur la tuile du fournisseur remplit serveur, port, sécurité et authentification, avec ce qu'il faut pour se connecter (mot de passe d'application, OAuth2…) et les liens vers les interfaces du fournisseur et de Dolibarr
- **Tests** : bouton « Tester la connexion » (connexion, chiffrement et authentification, sans envoi) et envoi d'un mail de test ; dernier test, dernier envoi, nombre de mails envoyés et dernière erreur affichés sur la fiche
- **Fiche utilisateur** : onglet « Profil SMTP » (profil actif, état, création du profil) et menu « Mon profil SMTP »
- **Droits** : consulter, créer et modifier, supprimer les profils de tous les utilisateurs, ou gérer seulement son propre profil (donné par défaut)

## Traduction

- Français
- Anglais

## Installation

**Prérequis : le framework NSINFO (module « NS INFO ») doit être installé et activé, version 24.0.7 ou supérieure.**
Sans lui, l'activation du module est refusée avec un message d'erreur.

### Méthode :

- Depuis le menu "Déployer/Installer un module externe" de Dolibarr :
- Glisser l'archive ZIP 'module_nsmultismtp-X.Y.Z' et cliquer sur "ENVOYER FICHIER"
- Activer le module dans la liste des Modules/Applications installés

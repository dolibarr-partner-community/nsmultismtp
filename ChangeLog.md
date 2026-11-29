# CHANGELOG NSMULTISMTP FOR [DOLIBARR ERP CRM](https://www.dolibarr.org)

## 23.0.0 - 25/11/2026
- Version initiale : profils SMTP par utilisateur (fournisseur, adresse et nom d'expéditeur, serveur, port, sécurité, identifiant, mot de passe chiffré ou OAuth2 par les services OAuth de Dolibarr), un seul profil actif par utilisateur, boutons « Désactiver » et « Activer »
- Les mails envoyés depuis un élément de Dolibarr par un utilisateur qui a un profil actif partent par le serveur SMTP de son profil, quelle que soit la configuration générale des e-mails ; sans profil, rien ne change
- Réglages : mails acheminés (éléments, réponses aux tickets, notifications automatiques, campagnes d'e-mailing, autres mails ; jamais le mail « mot de passe oublié »), expéditeur remplacé par l'adresse du profil, adresse d'origine en adresse de réponse, envoi avec Swift Mailer
- Préréglages des fournisseurs en tuiles : Gmail, Google Workspace, Microsoft 365, Outlook.com, OVH (MX Plan, Email Pro, Exchange), IONOS, Orange, Free, SFR, La Poste, Gandi, Infomaniak, o2switch, Yahoo, Zoho, iCloud, Brevo et autre serveur, avec ce qu'il faut pour se connecter et les liens vers les interfaces du fournisseur et de Dolibarr
- Boutons « Tester la connexion » (sans envoi) et « Envoyer un mail de test » ; dernier test, dernier envoi, nombre de mails envoyés et dernière erreur sur la fiche du profil
- Onglet « Profil SMTP » de la fiche utilisateur et menu « Mon profil SMTP »
- Droits : consulter, créer et modifier, supprimer les profils de tous les utilisateurs ; gérer son propre profil SMTP (donné par défaut)
- Langues : français, anglais, allemand, espagnol, italien
- Code : commentaires traduits en français
- Framework NSINFO intégré au module : le module « NS INFO » n'est plus nécessaire pour l'installer et l'activer
- README et fiche Dolistore (français, anglais) : section sur la sécurité des mots de passe (chiffrement, déchiffrement, formulaire, clé de chiffrement)

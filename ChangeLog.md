# CHANGELOG NSMULTISMTP FOR [DOLIBARR ERP CRM](https://www.dolibarr.org)

## 23.0.7 - 07/12/2026
- Images des courriels : l'option « joindre au message les images collées dans le texte » (constante Dolibarr MAIN_MAIL_ADD_INLINE_IMAGES_IF_DATA) est activée par défaut et créée à l'activation du module si elle n'existe pas (jamais supprimée à la désactivation) : sans elle, les images collées dans une signature partent dans le texte et l'application Outlook les affiche en carré à croix rouge — **désactiver puis réactiver le module** sur une installation où elle n'existe pas encore

## 23.0.6 - 07/12/2026
- Correction : images de la signature affichées à leur taille réelle dans l'application Outlook (son moteur d'affichage ignore la taille donnée en CSS) ; à l'envoi SMTPs, chaque image reçoit les attributs width / height repris de son style en pixels, sauf s'ils existent déjà

## 23.0.5 - 07/12/2026
- Correction : images en ligne des courriels (signature avec logo) toujours en carré à croix rouge dans l'application Outlook ; cause trouvée par des messages de test : Dolibarr (versions 20 à 24) écrit une espace après « Content-ID: <…> » et l'application ne rattache plus l'image au texte (Outlook Web l'affichait) ; tout envoi SMTPs passe maintenant par une copie de l'envoi de Dolibarr qui retire cette espace et ajoute type="text/html" au groupe multipart/related, sans modifier le cœur

## 23.0.4 - 07/12/2026
- Correction : images en ligne des courriels (signature avec logo) affichées en carré à croix rouge dans l'application Outlook (Outlook Web les affichait) : avec la constante Dolibarr MAIN_FIX_FOR_BUGGED_MTA, les images encodées en base64 et certains en-têtes partaient avec des fins de ligne LF seules au milieu d'un message en CRLF ; les envois par un profil SMTP sont maintenant entièrement en CRLF (constante neutralisée le temps de l'envoi, sans changement pour les autres envois)

## 23.0.3 - 07/12/2026
- Réglages, « Expéditeur et envoi » : deux options pour les images des courriels, « joindre au message les images collées dans le texte » (signature avec logo collé : plus de carré à croix rouge dans Outlook) et « joindre au message les images des médias » ; elles activent les constantes Dolibarr MAIN_MAIL_ADD_INLINE_IMAGES_IF_DATA et MAIN_MAIL_ADD_INLINE_IMAGES_IF_IN_MEDIAS

## 23.0.2 - 07/12/2026
- Correction : les images intégrées au corps du mail (signature avec images, logo) partaient aussi en pièces jointes et pouvaient ne plus s'afficher dans le message (Outlook) ; seules les vraies pièces jointes sont reprises
- Framework NSINFO intégré mis à jour (24.0.12)

## 23.0.1 - 07/12/2026
- Création de profils SMTP en masse (menu « Création en masse » et bouton de la liste des profils) : choix d'abord des réglages communs (fournisseur, serveur, port, sécurité, authentification), puis des utilisateurs à cocher, filtrables par groupe ; l'adresse d'expédition et le nom de l'expéditeur reprennent l'e-mail et le nom de chaque utilisateur et restent modifiables, identifiant et mot de passe facultatifs par utilisateur ; les utilisateurs qui ont déjà un profil actif sont ignorés
- Correction : le jeton OAuth2 généré dans Dolibarr (Microsoft, Google) n'était pas trouvé (test de connexion et fiche du profil en « Aucun jeton »)
- Framework NSINFO intégré mis à jour (24.0.11)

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

<?php
/* Copyright (C) 2004-2018  Laurent Destailleur     <eldy@users.sourceforge.net>
 * Copyright (C) 2018-2019  Nicolas ZABOURI         <info@inovea-conseil.com>
 * Copyright (C) 2019-2024  Frédéric France         <frederic.france@free.fr>
 * Copyright (C) 2026       Nicolas Silobre         <contact@ns-info.fr>
 *
 * This program is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program. If not, see <https://www.gnu.org/licenses/>.
 */

/**
 *  \defgroup   nsmultismtp     Module Nsmultismtp
 *  \brief      Descripteur du module Nsmultismtp.
 *
 *  \file       htdocs/nsmultismtp/core/modules/modNsmultismtp.class.php
 *  \ingroup    nsmultismtp
 *  \brief      Fichier de description et d'activation du module Nsmultismtp
 */
include_once DOL_DOCUMENT_ROOT . '/core/modules/DolibarrModules.class.php';

/**
 *  Classe de description et d'activation du module Nsmultismtp
 */
class modNsmultismtp extends DolibarrModules
{
	/**
	 * Constructeur. Définit les noms, constantes, répertoires, boîtes et permissions
	 *
	 * @param DoliDB $db Gestionnaire de base de données
	 */
	public function __construct($db)
	{
		global $langs, $conf;
		$this->db = $db;
		$this->numero = 136512;
		$this->rights_class = 'nsmultismtp';
		$this->family = "NS INFO";
		$this->module_position = '90';
		$this->name = preg_replace('/^mod/i', '', get_class($this));
		$this->description = "NsmultismtpDescription";
		$this->descriptionlong = "NsmultismtpDescription";

		// Auteur
		$this->editor_name = 'NS INFO';
		$this->editor_url = 'https://www.ns-info.fr';

		// Valeurs possibles pour version : 'development', 'experimental', 'dolibarr', 'dolibarr_deprecated', 'experimental_deprecated' ou une chaîne de version comme 'x.y.z'
		$this->version = trim(file_get_contents(__DIR__.'/../../VERSION'));
		$this->const_name = 'MAIN_MODULE_' . strtoupper($this->name);
		$this->picto = 'nsmultismtp@nsmultismtp';

		// Définit certaines fonctionnalités prises en charge par le module (déclencheurs, connexion, substitutions, menus, css, etc...)
		$this->module_parts = array(
			'triggers' => 0,
			'css' => array('/nsmultismtp/framework/css/nsinfo.css.php', '/nsmultismtp/framework/css/nsfa.css.php', '/nsmultismtp/css/nsmultismtp.css.php'),
			/* BEGIN MODULEBUILDER HOOKSCONTEXTS */
			'hooks' => array('mail'),
			/* END MODULEBUILDER HOOKSCONTEXTS */
		);
		$this->dirs = array("/nsmultismtp/temp");
		$this->config_page_url = array("setup.php@nsmultismtp");
		$this->hidden = false;
		$this->depends = array();	// Framework NSINFO intégré au module (dossier framework/) : aucune dépendance
		$this->requiredby = array();
		$this->conflictwith = array();
		$this->langfiles = array("nsmultismtp@nsmultismtp");

		// Prérequis
		$this->phpmin = array(7, 4); // Version minimale de PHP requise par le module
		$this->need_dolibarr_version = array(20, 0); // Version minimale de Dolibarr requise par le module (fonctions de Dolibarr 23 : backport du framework NSINFO)
		$this->need_javascript_ajax = 0;

		// Messages à l'activation
		$this->warnings_activation = array(); // Avertissement à afficher lors de l'activation du module. array('always'='text') or array('FR'='textfr','MX'='textmx'...)
		$this->warnings_activation_ext = array(); // Avertissement à afficher lors de l'activation d'un module externe. array('always'='text') or array('FR'='textfr','MX'='textmx'...)

		$this->const = array(
			array('NSMULTISMTP_ROUTE_STANDARD', 'chaine', '1', 'Mails des éléments envoyés par le profil SMTP de l\'utilisateur', 0, 'current', 0),
			array('NSMULTISMTP_ROUTE_TICKET', 'chaine', '1', 'Réponses aux tickets envoyées par le profil SMTP de l\'utilisateur', 0, 'current', 0),
			array('NSMULTISMTP_FORCE_FROM', 'chaine', '1', 'Expéditeur remplacé par l\'adresse du profil', 0, 'current', 0),
			array('NSMULTISMTP_REPLYTO_ORIGINAL', 'chaine', '1', 'Adresse d\'origine en adresse de réponse', 0, 'current', 0),
			// Constante Dolibarr : images collées dans le texte (signatures) jointes au message ; sinon l'application Outlook les
			// affiche en carré à croix rouge. Créée à l'activation si elle n'existe pas, jamais supprimée à la désactivation.
			array('MAIN_MAIL_ADD_INLINE_IMAGES_IF_DATA', 'chaine', '1', 'Images data:base64 des courriels (signatures) jointes en ligne (cid) pour Outlook', 0, 'current', 0),
		);

		if (!isModEnabled("nsmultismtp")) {
			$conf->nsmultismtp = new stdClass();
			$conf->nsmultismtp->enabled = 0;
		}

		// Conserver les balises MODULEBUILDER : ModuleBuilder les utilise pour ajouter objets, permissions, menus...
		/* BEGIN MODULEBUILDER TABS */
		$this->tabs = array(
			array('data' => 'user:+nsmultismtp:NsmultismtpUserTab:nsmultismtp@nsmultismtp:isModEnabled("nsmultismtp") && ($user->hasRight("nsmultismtp", "smtpprofile", "read") || $user->hasRight("nsmultismtp", "own", "write")):/nsmultismtp/core/smtpprofile/smtpprofile_user.php?id=__ID__'),
		);
		/* END MODULEBUILDER TABS */

		/* BEGIN MODULEBUILDER DICTIONARIES */
		$this->dictionaries = array();
		/* END MODULEBUILDER DICTIONARIES */

		/* BEGIN MODULEBUILDER WIDGETS */
		$this->boxes = array();
		/* END MODULEBUILDER WIDGETS */

		/* BEGIN MODULEBUILDER CRON */
		$this->cronjobs = array();
		/* END MODULEBUILDER CRON */

		// Permissions fournies par ce module
		$this->rights = array();
		$r = 0;
		/* BEGIN MODULEBUILDER PERMISSIONS */
		$this->rights[$r][0] = $this->numero . sprintf('%02d', (0 * 10) + 0 + 1);
		$this->rights[$r][1] = 'Consulter les profils SMTP de tous les utilisateurs';
		$this->rights[$r][4] = 'smtpprofile';
		$this->rights[$r][5] = 'read';
		$r++;
		$this->rights[$r][0] = $this->numero . sprintf('%02d', (0 * 10) + 1 + 1);
		$this->rights[$r][1] = 'Créer et modifier les profils SMTP de tous les utilisateurs';
		$this->rights[$r][4] = 'smtpprofile';
		$this->rights[$r][5] = 'write';
		$r++;
		$this->rights[$r][0] = $this->numero . sprintf('%02d', (0 * 10) + 2 + 1);
		$this->rights[$r][1] = 'Supprimer les profils SMTP';
		$this->rights[$r][4] = 'smtpprofile';
		$this->rights[$r][5] = 'delete';
		$r++;
		$this->rights[$r][0] = $this->numero . sprintf('%02d', (0 * 10) + 3 + 1);
		$this->rights[$r][1] = 'Gérer son propre profil SMTP';
		$this->rights[$r][3] = 1;
		$this->rights[$r][4] = 'own';
		$this->rights[$r][5] = 'write';
		$r++;

		/* END MODULEBUILDER PERMISSIONS */

		// Menus fournis par ce module
		$this->menu = array();
		$r = 0;
		/* BEGIN MODULEBUILDER TOPMENU */
		/* END MODULEBUILDER TOPMENU */

		/* BEGIN MODULEBUILDER LEFTMENU SMTPPROFILE */
		$this->menu[$r++] = array(
			'fk_menu' => 'fk_mainmenu=home',
			'type' => 'left',
			'titre' => 'NsmultismtpMenu',
			'prefix' => img_picto('', 'object_nsmultismtp@nsmultismtp', 'class="pictofixedwidth valignmiddle marginrightonlyshort"'),
			'mainmenu' => 'home',
			'leftmenu' => 'nsmultismtp',
			'url' => '/nsmultismtp/core/smtpprofile/smtpprofile_list.php?mainmenu=home&leftmenu=nsmultismtp',
			'langs' => 'nsmultismtp@nsmultismtp',
			'position' => 1000 + $r,
			'enabled' => 'isModEnabled("nsmultismtp")',
			'perms' => '$user->hasRight("nsmultismtp", "smtpprofile", "read") || $user->hasRight("nsmultismtp", "own", "write")',
			'target' => '',
			'user' => 0,
			'object' => 'SmtpProfile'
		);
		$this->menu[$r++] = array(
			'fk_menu' => 'fk_mainmenu=home,fk_leftmenu=nsmultismtp',
			'type' => 'left',
			'titre' => 'NsmultismtpMenuList',
			'prefix' => img_picto('', 'fa-list', 'class="pictofixedwidth valignmiddle marginrightonlyshort" style="color: #3879B2"'),
			'mainmenu' => 'home',
			'leftmenu' => 'nsmultismtp_smtpprofile_list',
			'url' => '/nsmultismtp/core/smtpprofile/smtpprofile_list.php?mainmenu=home&leftmenu=nsmultismtp',
			'langs' => 'nsmultismtp@nsmultismtp',
			'position' => 1000 + $r,
			'enabled' => 'isModEnabled("nsmultismtp")',
			'perms' => '$user->hasRight("nsmultismtp", "smtpprofile", "read")',
			'target' => '',
			'user' => 0,
			'object' => 'SmtpProfile'
		);
		$this->menu[$r++] = array(
			'fk_menu' => 'fk_mainmenu=home,fk_leftmenu=nsmultismtp',
			'type' => 'left',
			'titre' => 'NsmultismtpMenuNew',
			'prefix' => img_picto('', 'fa-plus-circle', 'class="pictofixedwidth valignmiddle marginrightonlyshort" style="color: #3879B2"'),
			'mainmenu' => 'home',
			'leftmenu' => 'nsmultismtp_smtpprofile_new',
			'url' => '/nsmultismtp/core/smtpprofile/smtpprofile_card.php?action=create&mainmenu=home&leftmenu=nsmultismtp',
			'langs' => 'nsmultismtp@nsmultismtp',
			'position' => 1000 + $r,
			'enabled' => 'isModEnabled("nsmultismtp")',
			'perms' => '$user->hasRight("nsmultismtp", "smtpprofile", "write")',
			'target' => '',
			'user' => 0,
			'object' => 'SmtpProfile'
		);
		$this->menu[$r++] = array(
			'fk_menu' => 'fk_mainmenu=home,fk_leftmenu=nsmultismtp',
			'type' => 'left',
			'titre' => 'NsmultismtpMenuMass',
			'prefix' => img_picto('', 'fa-users-cog', 'class="pictofixedwidth valignmiddle marginrightonlyshort" style="color: #3879B2"'),
			'mainmenu' => 'home',
			'leftmenu' => 'nsmultismtp_smtpprofile_mass',
			'url' => '/nsmultismtp/core/smtpprofile/smtpprofile_mass.php?mainmenu=home&leftmenu=nsmultismtp',
			'langs' => 'nsmultismtp@nsmultismtp',
			'position' => 1000 + $r,
			'enabled' => 'isModEnabled("nsmultismtp")',
			'perms' => '$user->hasRight("nsmultismtp", "smtpprofile", "write")',
			'target' => '',
			'user' => 0,
			'object' => 'SmtpProfile'
		);
		$this->menu[$r++] = array(
			'fk_menu' => 'fk_mainmenu=home,fk_leftmenu=nsmultismtp',
			'type' => 'left',
			'titre' => 'NsmultismtpMenuMine',
			'prefix' => img_picto('', 'fa-user-cog', 'class="pictofixedwidth valignmiddle marginrightonlyshort" style="color: #3879B2"'),
			'mainmenu' => 'home',
			'leftmenu' => 'nsmultismtp_mine',
			'url' => '/nsmultismtp/core/smtpprofile/smtpprofile_user.php?mainmenu=home&leftmenu=nsmultismtp',
			'langs' => 'nsmultismtp@nsmultismtp',
			'position' => 1000 + $r,
			'enabled' => 'isModEnabled("nsmultismtp")',
			'perms' => '$user->hasRight("nsmultismtp", "own", "write") || $user->hasRight("nsmultismtp", "smtpprofile", "read")',
			'target' => '',
			'user' => 0,
			'object' => 'SmtpProfile'
		);
		/* END MODULEBUILDER LEFTMENU SMTPPROFILE */
		/* BEGIN MODULEBUILDER LEFTMENU MYOBJECT */
		/* END MODULEBUILDER LEFTMENU MYOBJECT */

		dol_include_once('/nsmultismtp/framework/lib/nsmultismtpfw.lib.php');
		if (function_exists('nsmultismtpfw_nsinfoMenuMinimize')) {
			$this->menu[$r++] = nsmultismtpfw_nsinfoMenuMinimize('nsmultismtp', 0, 'isModEnabled("nsmultismtp")');
		}

		// Profils d'export fournis par ce module
		$r = 0;
		/* BEGIN MODULEBUILDER EXPORT MYOBJECT */
		/* END MODULEBUILDER EXPORT MYOBJECT */

		// Profils d'import fournis par ce module
		$r = 0;
		/* BEGIN MODULEBUILDER IMPORT MYOBJECT */
		/* END MODULEBUILDER IMPORT MYOBJECT */
	}

	/**
	 *  Fonction appelée lorsque le module est activé.
	 *  La fonction init ajoute en base de données Dolibarr les constantes, boîtes, permissions et menus (définis dans le constructeur).
	 *  Elle crée aussi les répertoires de données
	 *
	 * @param string $options Options lors de l'activation du module ('', 'noboxes')
	 * @return     int                1 si OK, 0 si KO
	 */
	public function init($options = '')
	{
		global $langs;

		$result = $this->_load_tables('/nsmultismtp/sql/');
		if ($result < 0) {
			return -1; // Ne pas activer le module si l'erreur 'not allowed' est renvoyée lors du chargement des requêtes SQL du module (_load_table exécute le SQL avec run_sql, le paramètre d'erreur autorisée étant 'default')
		}

		// Permissions
		$this->remove($options);

		$sql = array();

		return $this->_init($sql, $options);
	}

	/**
	 *  Fonction appelée lorsque le module est désactivé.
	 *  Supprime de la base de données Dolibarr les constantes, boîtes et permissions.
	 *  Les répertoires de données ne sont pas supprimés
	 *
	 * @param string $options Options lors de la désactivation du module ('', 'noboxes')
	 * @return     int                 1 si OK, 0 si KO
	 */
	public function remove($options = '')
	{
		$sql = array();
		return $this->_remove($sql, $options);
	}
}

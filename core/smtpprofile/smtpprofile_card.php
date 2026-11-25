<?php
/* Copyright (C) 2017       Laurent Destailleur     <eldy@users.sourceforge.net>
 * Copyright (C) 2024-2025  Frédéric France         <frederic.france@free.fr>
 * Copyright (C) 2026		Nicolas SILOBRE				<contact@ns-info.fr>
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
 *    \file       smtpprofile_card.php
 *    \ingroup    nsmultismtp
 *    \brief      Page de création, modification et affichage de smtpprofile
 */


// Options générales définies
//if (! defined('CSRFCHECK_WITH_TOKEN'))     define('CSRFCHECK_WITH_TOKEN', '1');					// Force use of CSRF protection with tokens even for GET
//if (! defined('MAIN_AUTHENTICATION_MODE')) define('MAIN_AUTHENTICATION_MODE', 'aloginmodule');	// Force authentication handler
//if (! defined('MAIN_LANG_DEFAULT'))        define('MAIN_LANG_DEFAULT', 'auto');					// Force LANG (language) to a particular value
//if (! defined('MAIN_SECURITY_FORCECSP'))   define('MAIN_SECURITY_FORCECSP', 'none');				// Disable all Content Security Policies
//if (! defined('NOBROWSERNOTIF'))     		 define('NOBROWSERNOTIF', '1');					// Disable browser notification
//if (! defined('NOIPCHECK'))                define('NOIPCHECK', '1');						// Do not check IP defined into conf $dolibarr_main_restrict_ip
//if (! defined('NOLOGIN'))                  define('NOLOGIN', '1');						// Do not use login - if this page is public (can be called outside logged session). This includes the NOIPCHECK too.
//if (! defined('NOREQUIREAJAX'))            define('NOREQUIREAJAX', '1');       	  		// Do not load ajax.lib.php library
//if (! defined('NOREQUIREDB'))              define('NOREQUIREDB', '1');					// Do not create database handler $db
//if (! defined('NOREQUIREHTML'))            define('NOREQUIREHTML', '1');					// Do not load html.form.class.php
//if (! defined('NOREQUIREMENU'))            define('NOREQUIREMENU', '1');					// Do not load and show top and left menu
//if (! defined('NOREQUIRESOC'))             define('NOREQUIRESOC', '1');					// Do not load object $mysoc
//if (! defined('NOREQUIRETRAN'))            define('NOREQUIRETRAN', '1');					// Do not load object $langs
//if (! defined('NOREQUIREUSER'))            define('NOREQUIREUSER', '1');					// Do not load object $user
//if (! defined('NOSCANGETFORINJECTION'))    define('NOSCANGETFORINJECTION', '1');			// Do not check injection attack on GET parameters
//if (! defined('NOSCANPOSTFORINJECTION'))   define('NOSCANPOSTFORINJECTION', '1');			// Do not check injection attack on POST parameters
//if (! defined('NOSESSION'))                define('NOSESSION', '1');						// On CLI mode, no need to use web sessions
//if (! defined('NOSTYLECHECK'))             define('NOSTYLECHECK', '1');					// Do not check style html tag into posted data
//if (! defined('NOTOKENRENEWAL'))           define('NOTOKENRENEWAL', '1');					// Do not roll the Anti CSRF token (used if MAIN_SECURITY_CSRF_WITH_TOKEN is on)


// Charge l'environnement Dolibarr
$res = 0;
// Essaie main.inc.php à la racine web définie dans CONTEXT_DOCUMENT_ROOT (pas toujours définie)
if (!$res && !empty($_SERVER["CONTEXT_DOCUMENT_ROOT"])) {
	$res = @include str_replace("..", "", $_SERVER["CONTEXT_DOCUMENT_ROOT"])."/main.inc.php";
}
// Essaie main.inc.php à la racine web détectée à partir de SCRIPT_FILENAME
$tmp = empty($_SERVER['SCRIPT_FILENAME']) ? '' : $_SERVER['SCRIPT_FILENAME'];
$tmp2 = realpath(__FILE__);
$i = strlen($tmp) - 1;
$j = strlen($tmp2) - 1;
while ($i > 0 && $j > 0 && isset($tmp[$i]) && isset($tmp2[$j]) && $tmp[$i] == $tmp2[$j]) {
	$i--;
	$j--;
}
if (!$res && $i > 0 && file_exists(substr($tmp, 0, ($i + 1))."/main.inc.php")) {
	$res = @include substr($tmp, 0, ($i + 1))."/main.inc.php";
}
if (!$res && $i > 0 && file_exists(dirname(substr($tmp, 0, ($i + 1)))."/main.inc.php")) {
	$res = @include dirname(substr($tmp, 0, ($i + 1)))."/main.inc.php";
}
// Essaie main.inc.php avec un chemin relatif
if (!$res && file_exists("../main.inc.php")) {
	$res = @include "../main.inc.php";
}
if (!$res && file_exists("../../main.inc.php")) {
	$res = @include "../../main.inc.php";
}
if (!$res && file_exists("../../../main.inc.php")) {
	$res = @include "../../../main.inc.php";
}
if (!$res && file_exists("../../../../main.inc.php")) {
	$res = @include "../../../../main.inc.php";
}
if (!$res && file_exists("../../../../../main.inc.php")) {
	$res = @include "../../../../../main.inc.php";
}
if (!$res) {
	die("Include of main fails");
}
/**
 * main.inc.php a été inclus, les variables suivantes sont donc définies :
 * @var Conf $conf
 * @var DoliDB $db
 * @var HookManager $hookmanager
 * @var Translate $langs
 * @var User $user
 * @var Societe $mysoc
 */
include_once DOL_DOCUMENT_ROOT.'/core/class/html.formcompany.class.php';
include_once DOL_DOCUMENT_ROOT.'/core/class/html.formfile.class.php';
include_once DOL_DOCUMENT_ROOT.'/core/class/html.formprojet.class.php';
dol_include_once('/nsmultismtp/class/smtpprofile.class.php');
dol_include_once('/nsmultismtp/lib/nsmultismtp_smtpprofile.lib.php');
dol_include_once('/nsmultismtp/lib/nsmultismtp.lib.php');

// Charge les fichiers de traduction nécessaires à la page
$langs->loadLangs(array("nsmultismtp@nsmultismtp", "other"));

// Récupère les paramètres
$id = GETPOSTINT('id');
$ref = GETPOST('ref', 'alpha');
$lineid   = GETPOSTINT('lineid');
//$socid = GETPOSTINT('socid');

$action = GETPOST('action', 'aZ09');
$confirm = GETPOST('confirm', 'alpha');
$cancel = GETPOST('cancel');
$contextpage = GETPOST('contextpage', 'aZ') ? GETPOST('contextpage', 'aZ') : getDolDefaultContextPage(__FILE__); // Pour gérer les différents contextes de recherche
$backtopage = GETPOST('backtopage', 'alpha');					// si non défini, une page par défaut sera utilisée
$backtopageforcancel = GETPOST('backtopageforcancel', 'alpha');	// si non défini, $backtopage sera utilisé
$optioncss = GETPOST('optioncss', 'aZ'); // Option pour la sortie css (toujours '' sauf pour 'print')
$dol_openinpopup = GETPOST('dol_openinpopup', 'aZ09');

// Initialise les objets techniques
$object = new SmtpProfile($db);
$extrafields = new ExtraFields($db);
$diroutputmassaction = $conf->nsmultismtp->dir_output.'/temp/massgeneration/'.$user->id;
$hookmanager->initHooks(array($object->element.'card', 'globalcard')); // Notez que conf->hooks_modules contient un tableau
$soc = null;

// Récupère les attributs et libellés optionnels
$extrafields->fetch_name_optionals_label($object->table_element);


$search_array_options = $extrafields->getOptionalsFromPost($object->table_element, '', 'search_');

// Initialise le tableau des critères de recherche
$search_all = trim(GETPOST("search_all", 'alpha'));
$search = array();
foreach ($object->fields as $key => $val) {
	if (GETPOST('search_'.$key, 'alpha')) {
		$search[$key] = GETPOST('search_'.$key, 'alpha');
	}
}

if (empty($action) && empty($id) && empty($ref)) {
	$action = 'view';
}

// Charge l'objet
include DOL_DOCUMENT_ROOT.'/core/actions_fetchobject.inc.php'; // Doit être 'include', pas 'include_once'.

// Il existe plusieurs façons de vérifier les permissions.
// Mettre $enablepermissioncheck à 1 pour activer un minimum de contrôles
$enablepermissioncheck = 1;	// Droits du module toujours vérifiés
// Droits : tous les profils (read / write / delete) ou seulement son propre profil (own write)
$permissionown = $user->hasRight('nsmultismtp', 'own', 'write');
if ($action == 'create' || $action == 'add') {
	$isown = ($permissionown && !$user->hasRight('nsmultismtp', 'smtpprofile', 'write'));
} else {
	$isown = ($permissionown && $object->id > 0 && (int) $object->fk_user == (int) $user->id);
}
$permissiontoread = $user->hasRight('nsmultismtp', 'smtpprofile', 'read') || $isown;
$permissiontoadd = $user->hasRight('nsmultismtp', 'smtpprofile', 'write') || $isown; // Utilisé par l'include de actions_addupdatedelete.inc.php et actions_lineupdown.inc.php
$permissiontodelete = $user->hasRight('nsmultismtp', 'smtpprofile', 'delete') || $isown;
$permissionnote = $permissiontoadd; // Utilisé par l'include de actions_setnotes.inc.php
$permissiondellink = $permissiontoadd; // Utilisé par l'include de actions_dellink.inc.php
// Profil d'une autre entité : refusé
if ($object->id > 0 && (int) $object->entity != (int) $conf->entity) {
	accessforbidden();
}

$upload_dir = $conf->nsmultismtp->multidir_output[isset($object->entity) ? $object->entity : 1].'/smtpprofile';

// Contrôle de sécurité (activer au moins un, le plus restrictif)
//if ($user->socid > 0) accessforbidden();
//if ($user->socid > 0) $socid = $user->socid;
//$isdraft = (isset($object->status) && ($object->status == $object::STATUS_DRAFT) ? 1 : 0);
//restrictedArea($user, $object->module, $object, $object->table_element, $object->element, 'fk_soc', 'rowid', $isdraft);
if (!isModEnabled($object->module)) {
	accessforbidden("Module ".$object->module." not enabled");
}
if (!$permissiontoread) {
	accessforbidden();
}

$error = 0;


/*
 * Actions
 */

$parameters = array();
$reshook = $hookmanager->executeHooks('doActions', $parameters, $object, $action); // Notez que $action et $object peuvent avoir été modifiés par certains hooks
if ($reshook < 0) {
	setEventMessages($hookmanager->error, $hookmanager->errors, 'errors');
}

if (empty($reshook)) {
	$backurlforlist = dol_buildpath('/nsmultismtp/core/smtpprofile/smtpprofile_list.php', 1);

	if (empty($backtopage) || ($cancel && empty($id))) {
		if (empty($backtopage) || ($cancel && strpos($backtopage, '__ID__'))) {
			if (empty($id) && (($action != 'add' && $action != 'create') || $cancel)) {
				$backtopage = $backurlforlist;
			} else {
				$backtopage = dol_buildpath('/nsmultismtp/core/smtpprofile/smtpprofile_card.php', 1).'?id='.((!empty($id) && $id > 0) ? $id : '__ID__');
			}
		}
	}

	$triggermodname = $object->TRIGGER_PREFIX.'_MODIFY'; // Nom du code d'action déclencheur à exécuter lors de la modification de l'enregistrement. Utilisé dans actions_addupdatedelete.inc.php

	// Création ou modification : utilisateur imposé avec le seul droit sur son profil, mot de passe saisi à part
	if (in_array($action, array('add', 'update')) && !$cancel && $permissiontoadd) {
		if (!$user->hasRight('nsmultismtp', 'smtpprofile', 'write')) {
			$_POST['fk_user'] = $user->id;
		}
		if ($action == 'add' && trim(GETPOST('ref', 'alphanohtml')) === '') {
			$_POST['ref'] = 'SMTP-'.GETPOSTINT('fk_user');
		}
		// Champs tenus par le module (état, compteurs) : jamais repris du formulaire
		foreach (array('status', 'date_last_test', 'last_status', 'last_message', 'date_last_use', 'nb_sent', 'smtp_password', 'entity') as $key) {
			unset($_POST[$key], $_GET[$key]);
		}
		$newpassword = GETPOST('nsms_password', 'none');
		if ($newpassword !== '') {
			$object->smtp_password = $newpassword;
		}
		if ($action == 'update' && GETPOSTINT('nsms_password_clear')) {
			$object->smtp_password = '';
		}
	}

	// Désactiver / activer le profil
	if (in_array($action, array('disableprofile', 'enableprofile')) && $permissiontoadd && $object->id > 0) {
		if (GETPOST('token', 'alpha') !== currentToken()) {
			accessforbidden('Bad value for CSRF token');
		}
		$object->status = ($action == 'enableprofile' ? $object::STATUS_VALIDATED : $object::STATUS_CANCELED);
		if ($object->update($user) > 0) {
			setEventMessages($langs->trans($action == 'enableprofile' ? 'NsmultismtpProfileEnabled' : 'NsmultismtpProfileDisabled'), null);
		} else {
			setEventMessages($object->error, $object->errors, 'errors');
		}
		header('Location: '.$_SERVER['PHP_SELF'].'?id='.$object->id);
		exit;
	}

	// Test de connexion (sans envoi) et mail de test
	if (in_array($action, array('testconnect', 'testmail')) && $permissiontoadd && $object->id > 0) {
		if (GETPOST('token', 'alpha') !== currentToken()) {
			accessforbidden('Bad value for CSRF token');
		}
		if ($action == 'testconnect') {
			$steps = array();
			$err = nsmultismtpTestConnection($object, $steps);
		} else {
			$to = trim(GETPOST('testto', 'alphanohtml'));
			if ($to === '') {
				$to = $object->from_email;
			}
			// Sans le droit de gérer tous les profils : mail de test vers sa propre adresse ou celle du profil seulement
			$allowedto = array(strtolower((string) $object->from_email), strtolower((string) $user->email));
			if (!$user->hasRight('nsmultismtp', 'smtpprofile', 'write') && !in_array(strtolower($to), $allowedto)) {
				$to = $object->from_email;
			}
			$err = isValidEmail($to) ? nsmultismtpSendTest($object, $to) : $langs->trans('ErrorBadEMail', $to);
			$steps = array($langs->trans('NsmultismtpTestMailSent', $to));
		}
		$object->recordResult($err === '' ? 1 : 0, $err, 1);
		if ($err === '') {
			setEventMessages($langs->trans($action == 'testconnect' ? 'NsmultismtpTestOk' : 'NsmultismtpTestMailOk'), array_map('dol_escape_htmltag', $steps));
		} else {
			setEventMessages($langs->trans('NsmultismtpTestKo'), array_map('dol_escape_htmltag', array_merge($steps, array($err))), 'errors');
		}
		header('Location: '.$_SERVER['PHP_SELF'].'?id='.$object->id);
		exit;
	}

	// Actions annuler, ajouter, mettre à jour, update_extras, confirm_validate, confirm_delete, confirm_deleteline, confirm_clone, confirm_close, confirm_setdraft, confirm_reopen
	include DOL_DOCUMENT_ROOT.'/core/actions_addupdatedelete.inc.php';

	// Actions de liaison entre objets
	include DOL_DOCUMENT_ROOT.'/core/actions_dellink.inc.php';

	// Actions d'impression d'un document depuis la fiche
	include DOL_DOCUMENT_ROOT.'/core/actions_printing.inc.php';

	// Action pour déplacer les lignes de l'objet vers le haut et vers le bas
	//include DOL_DOCUMENT_ROOT.'/core/actions_lineupdown.inc.php';

	// Action de génération du document
	include DOL_DOCUMENT_ROOT.'/core/actions_builddoc.inc.php';

	// Autres actions spécifiques
	/*
	if ($action == 'set_thirdparty' && $permissiontoadd) {
		$object->setValueFrom('fk_soc', GETPOSTINT('fk_soc'), '', null, 'date', '', $user, $triggermodname);
	}
	if ($action == 'classin' && $permissiontoadd) {
		$object->setProject(GETPOSTINT('projectid'));
	}
	*/

}



/*
 * Affichage
 */

$form = new Form($db);
$formfile = new FormFile($db);

$title = $langs->trans("SmtpProfile")." - ".$langs->trans('Card');
//$title = $object->ref." - ".$langs->trans('Card');
if ($action == 'create') {
	$title = $langs->trans("NewObject", $langs->transnoentitiesnoconv("SmtpProfile"));
}
$help_url = '';

llxHeader('', $title, $help_url, '', 0, 0, '', '', '', 'mod-nsmultismtp page-card');

// Exemple : ajout de code jquery
// print '<script type="text/javascript">
// jQuery(document).ready(function() {
// 	function init_myfunc()
// 	{
// 		jQuery("#myid").removeAttr(\'disabled\');
// 		jQuery("#myid").attr(\'disabled\',\'disabled\');
// 	}
// 	init_myfunc();
// 	jQuery("#mybutton").click(function() {
// 		init_myfunc();
// 	});
// });
// </script>';


// Partie création
if ($action == 'create') {
	if (empty($permissiontoadd)) {
		accessforbidden('NotEnoughPermissions', 0, 1);
	}

	print load_fiche_titre($title, '', $object->picto);

	print '<form method="POST" action="'.dolBuildUrl($_SERVER["PHP_SELF"]).'">';
	print '<input type="hidden" name="token" value="'.newToken().'">';
	print '<input type="hidden" name="action" value="add">';
	if ($backtopage) {
		print '<input type="hidden" name="backtopage" value="'.$backtopage.'">';
	}
	if ($backtopageforcancel) {
		print '<input type="hidden" name="backtopageforcancel" value="'.$backtopageforcancel.'">';
	}
	if ($dol_openinpopup) {
		print '<input type="hidden" name="dol_openinpopup" value="'.$dol_openinpopup.'">';
	}

	print dol_get_fiche_head(array(), '');

	// Préremplissage : utilisateur courant, son adresse et le fournisseur personnalisé
	if (!GETPOSTISSET('fk_user')) {
		$_POST['fk_user'] = (GETPOSTINT('fk_user_preset') > 0 && $user->hasRight('nsmultismtp', 'smtpprofile', 'write')) ? GETPOSTINT('fk_user_preset') : $user->id;
	}
	$presetuser = new User($db);
	$presetuser->fetch(GETPOSTINT('fk_user'));
	if (!GETPOSTISSET('from_email') && !empty($presetuser->email)) {
		$_POST['from_email'] = $presetuser->email;
	}
	if (!GETPOSTISSET('from_name') && $presetuser->id > 0) {
		$_POST['from_name'] = $presetuser->getFullName($langs);
	}
	if (!GETPOSTISSET('ref')) {
		$_POST['ref'] = 'SMTP-'.(!empty($presetuser->login) ? dol_string_nospecial($presetuser->login, '-') : GETPOSTINT('fk_user'));
	}
	foreach (array('provider' => 'custom', 'smtp_port' => '587', 'smtp_security' => 'starttls', 'auth_type' => 'LOGIN', 'allow_selfsigned' => '0') as $key => $val) {
		if (!GETPOSTISSET($key)) {
			$_POST[$key] = $val;
		}
	}
	if (!$user->hasRight('nsmultismtp', 'smtpprofile', 'write')) {
		$object->fields['fk_user']['visible'] = 0;	// Son propre profil seulement
	}

	print nsmultismtpProviderTiles(GETPOST('provider', 'aZ09'));

	print '<table class="border centpercent tableforfieldcreate">'."\n";

	// Attributs communs
	include DOL_DOCUMENT_ROOT.'/core/tpl/commonfields_add.tpl.php';

	print nsmultismtpPasswordRow($object, 0);

	// Autres attributs
	include DOL_DOCUMENT_ROOT.'/core/tpl/extrafields_add.tpl.php';

	print '</table>'."\n";

	print dol_get_fiche_end();

	print nsmultismtpFormScript();

	print $form->buttonsSaveCancel("Create");

	print '</form>';

	//dol_set_focus('input[name="ref"]');
}

// Partie modification de l'enregistrement
if (($id || $ref) && $action == 'edit') {
	if (empty($permissiontoadd)) {
		accessforbidden('NotEnoughPermissions', 0, 1);
	}
	print load_fiche_titre($langs->trans("SmtpProfile"), '', $object->picto);

	print '<form method="POST" action="'.dolBuildUrl($_SERVER["PHP_SELF"]).'">';
	print '<input type="hidden" name="token" value="'.newToken().'">';
	print '<input type="hidden" name="action" value="update">';
	print '<input type="hidden" name="id" value="'.$object->id.'">';
	if ($backtopage) {
		print '<input type="hidden" name="backtopage" value="'.$backtopage.'">';
	}
	if ($backtopageforcancel) {
		print '<input type="hidden" name="backtopageforcancel" value="'.$backtopageforcancel.'">';
	}

	print dol_get_fiche_head();

	print '<table class="border centpercent tableforfieldedit">'."\n";

	// Attributs communs
	if (!$user->hasRight('nsmultismtp', 'smtpprofile', 'write')) {
		$object->fields['fk_user']['visible'] = 0;	// Son propre profil seulement
	}
	print '<tr><td colspan="2">'.nsmultismtpProviderTiles($object->provider).'</td></tr>';

	include DOL_DOCUMENT_ROOT.'/core/tpl/commonfields_edit.tpl.php';

	print nsmultismtpPasswordRow($object, 1);

	// Autres attributs
	include DOL_DOCUMENT_ROOT.'/core/tpl/extrafields_edit.tpl.php';

	print '</table>';

	print dol_get_fiche_end();

	print nsmultismtpFormScript();

	print $form->buttonsSaveCancel();

	print '</form>';
}

// Partie affichage de l'enregistrement
if ($object->id > 0 && (empty($action) || ($action != 'edit' && $action != 'create'))) {
	$head = smtpprofilePrepareHead($object);

	print dol_get_fiche_head($head, 'card', $langs->trans("SmtpProfile"), -1, $object->picto, 0, '', '', 0, '', 1);

	$formconfirm = '';

	// Confirmation de suppression (utilise la popup de confirmation préchargée)
	if ($action == 'delete' || ($conf->use_javascript_ajax && empty($conf->dol_use_jmobile))) {
		$formconfirm = $form->formconfirm($_SERVER["PHP_SELF"].'?id='.$object->id, $langs->trans('DeleteSmtpProfile'), $langs->trans('ConfirmDeleteObject'), 'confirm_delete', '', 0, 'action-delete');
	}
	// Confirmation de suppression de ligne
	if ($action == 'deleteline') {
		$formconfirm = $form->formconfirm($_SERVER["PHP_SELF"].'?id='.$object->id.'&lineid='.$lineid, $langs->trans('DeleteLine'), $langs->trans('ConfirmDeleteLine'), 'confirm_deleteline', '', 0, 1);
	}

	// Confirmation de clonage
	if ($action == 'clone') {
		// Crée un tableau pour le formulaire
		$formquestion = array();
		$formconfirm = $form->formconfirm($_SERVER["PHP_SELF"].'?id='.$object->id, $langs->trans('ToClone'), $langs->trans('ConfirmCloneAsk', $object->ref), 'confirm_clone', $formquestion, 'yes', 1);
	}

	// Confirmation d'une action xxxx (utilisable pour xxx = 'close', xxx = 'reopen', ...)
	// if ($action == 'xxx') {
	// 	$text = $langs->trans('ConfirmActionXxx', $object->ref);
	// 	if (isModEnabled('notification')) {
	// 		require_once DOL_DOCUMENT_ROOT . '/core/class/notify.class.php';
	// 		$notify = new Notify($db);
	// 		$text .= '<br>';
	// 		$text .= $notify->confirmMessage('MYOBJECT_CLOSE', $object->socid, $object);
	// 	}

	// 	$formquestion = array();

	// 	$forcecombo=0;
	// 	if ($conf->browser->name == 'ie') $forcecombo = 1;	// There is a bug in IE10 that make combo inside popup crazy
	// 	$formquestion = array(
	// 		// 'text' => $langs->trans("ConfirmClone"),
	// 		// array('type' => 'checkbox', 'name' => 'clone_content', 'label' => $langs->trans("CloneMainAttributes"), 'value' => 1),
	// 		// array('type' => 'checkbox', 'name' => 'update_prices', 'label' => $langs->trans("PuttingPricesUpToDate"), 'value' => 1),
	// 		// array('type' => 'other',    'name' => 'idwarehouse',   'label' => $langs->trans("SelectWarehouseForStockDecrease"), 'value' => $formproduct->selectWarehouses(GETPOST('idwarehouse')?GETPOST('idwarehouse'):'ifone', 'idwarehouse', '', 1, 0, 0, '', 0, $forcecombo))
	// 	);
	// 	$formconfirm = $form->formconfirm($_SERVER["PHP_SELF"].'?id='.$object->id, $langs->trans('XXX'), $text, 'confirm_xxx', $formquestion, 0, 1, 220);
	// }

	// Appelle le hook formConfirm
	$parameters = array('formConfirm' => $formconfirm, 'lineid' => $lineid);
	$reshook = $hookmanager->executeHooks('formConfirm', $parameters, $object, $action); // Notez que $action et $object peuvent avoir été modifiés par un hook
	if (empty($reshook)) {
		$formconfirm .= $hookmanager->resPrint;
	} elseif ($reshook > 0) {
		$formconfirm = $hookmanager->resPrint;
	}

	// Affiche la confirmation du formulaire
	print $formconfirm;


	// Fiche de l'objet
	// ------------------------------------------------------------
	$linkback = '<a href="'.dol_buildpath('/nsmultismtp/core/smtpprofile/smtpprofile_list.php', 1).'?restore_lastsearch_values=1'.(!empty($socid) ? '&socid='.$socid : '').'">'.$langs->trans("BackToList").'</a>';

	$morehtmlref = '<div class="refidno">';
	/*
		// Ref customer
		$morehtmlref .= $form->editfieldkey("RefCustomer", 'ref_client', $object->ref_client, $object, $usercancreate, 'string', '', 0, 1);
		$morehtmlref .= $form->editfieldval("RefCustomer", 'ref_client', $object->ref_client, $object, $usercancreate, 'string'.(getDolGlobalInt('THIRDPARTY_REF_INPUT_SIZE') ? ':'.getDolGlobalInt('THIRDPARTY_REF_INPUT_SIZE') : ''), '', null, null, '', 1);
		// Thirdparty
		$morehtmlref .= '<br>'.$object->thirdparty->getNomUrl(1, 'customer');
		if (!getDolGlobalInt('MAIN_DISABLE_OTHER_LINK') && $object->thirdparty->id > 0) {
			$morehtmlref .= ' (<a href="'.DOL_URL_ROOT.'/commande/list.php?socid='.$object->thirdparty->id.'&search_societe='.urlencode($object->thirdparty->name).'">'.$langs->trans("OtherOrders").'</a>)';
		}
		// Project
		if (isModEnabled('project')) {
			$langs->load("projects");
			$morehtmlref .= '<br>';
			if ($permissiontoadd) {
				$morehtmlref .= img_picto($langs->trans("Project"), 'project', 'class="pictofixedwidth"');
				if ($action != 'classify') {
					$morehtmlref .= '<a class="editfielda" href="'.dolBuildUrl($_SERVER['PHP_SELF'], ['action' => 'classify', 'id' => $object->id], true).'">'.img_edit($langs->transnoentitiesnoconv('SetProject')).'</a> ';
				}
				$morehtmlref .= $form->form_project($_SERVER['PHP_SELF'].'?id='.$object->id, $object->socid, $object->fk_project, ($action == 'classify' ? 'projectid' : 'none'), 0, 0, 0, 1, '', 'maxwidth300');
			} else {
				if (!empty($object->fk_project)) {
					$proj = new Project($db);
					$proj->fetch($object->fk_project);
					$morehtmlref .= $proj->getNomUrl(1);
					if ($proj->title) {
						$morehtmlref .= '<span class="opacitymedium"> - '.dol_escape_htmltag($proj->title).'</span>';
					}
				}
			}
		}
	*/
	$morehtmlref .= '</div>';


	dol_banner_tab($object, 'ref', $linkback, 1, 'ref', 'ref', $morehtmlref);


	print '<div class="fichecenter">';
	print '<div class="fichehalfleft">';
	print '<div class="underbanner clearboth"></div>';
	print '<table class="border centpercent tableforfield">'."\n";

	// Attributs communs
	//$keyforbreak='fieldkeytoswitchonsecondcolumn';	// We change column just before this field
	//unset($object->fields['fk_project']);				// Hide field already shown in banner
	//unset($object->fields['fk_soc']);					// Hide field already shown in banner
	if ($object->auth_type != 'XOAUTH2') {
		unset($object->fields['oauth_service']);
	}
	include DOL_DOCUMENT_ROOT.'/core/tpl/commonfields_view.tpl.php';

	print nsmultismtpViewRows($object);

	// Autres attributs. Champs issus du hook formObjectOptions et des extrafields.
	include DOL_DOCUMENT_ROOT.'/core/tpl/extrafields_view.tpl.php';

	print '</table>';
	print '</div>';
	print '<div class="fichehalfright">';
	print nsmultismtpStatusPanel($object, $permissiontoadd);
	print nsmultismtpProviderGuide($object->provider);
	print '</div>';
	print '</div>';

	print '<div class="clearboth"></div>';

	print dol_get_fiche_end();


	/*
	 * Lignes
	 */

	if (!empty($object->table_element_line)) {
		// Affiche les lignes de l'objet
		$result = $object->getLinesArray();

		print '	<form name="addproduct" id="addproduct" action="'.$_SERVER["PHP_SELF"].'?id='.$object->id.(($action != 'editline') ? '' : '#line_'.GETPOSTINT('lineid')).'" method="POST">
		<input type="hidden" name="token" value="' . newToken().'">
		<input type="hidden" name="action" value="' . (($action != 'editline') ? 'addline' : 'updateline').'">
		<input type="hidden" name="mode" value="">
		<input type="hidden" name="page_y" value="">
		<input type="hidden" name="id" value="' . $object->id.'">
		';

		if (!empty($conf->use_javascript_ajax) && $object->status == 0) {
			include DOL_DOCUMENT_ROOT.'/core/tpl/ajaxrow.tpl.php';
		}

		print '<div class="div-table-responsive-no-min">';
		if (!empty($object->lines) || ($object->status == $object::STATUS_DRAFT && $permissiontoadd && $action != 'selectlines' && $action != 'editline')) {
			print '<table id="tablelines" class="noborder noshadow" width="100%">';
		}

		if (!empty($object->lines)) {
			$object->printObjectLines($action, $mysoc, null, GETPOSTINT('lineid'), 1);
		}

		// Formulaire d'ajout de ligne
		if ($object->status == 0 && $permissiontoadd && $action != 'selectlines') {
			if ($action != 'editline') {
				// Formulaire d'ajout de produits/services

				$parameters = array();
				$reshook = $hookmanager->executeHooks('formAddObjectLine', $parameters, $object, $action); // Notez que $action et $object peuvent avoir été modifiés par un hook
				if ($reshook < 0) {
					setEventMessages($hookmanager->error, $hookmanager->errors, 'errors');
				}
				if (empty($reshook)) {
					$object->formAddObjectLine(1, $mysoc, $soc);
				}
			}
		}

		if (!empty($object->lines) || ($object->status == $object::STATUS_DRAFT && $permissiontoadd && $action != 'selectlines' && $action != 'editline')) {
			print '</table>';
		}
		print '</div>';

		print "</form>\n";
	}


	// Boutons des actions

	if ($action != 'presend' && $action != 'editline') {
		print '<div class="tabsAction">'."\n";
		$parameters = array();
		$reshook = $hookmanager->executeHooks('addMoreActionsButtons', $parameters, $object, $action); // Notez que $action et $object peuvent avoir été modifiés par un hook
		if ($reshook < 0) {
			setEventMessages($hookmanager->error, $hookmanager->errors, 'errors');
		}

		if (empty($reshook)) {
			// Envoyer
			$testurl = $_SERVER['PHP_SELF'].'?id='.$object->id.'&token='.newToken();
			print dolGetButtonAction('', $langs->trans('NsmultismtpTestConnect'), 'default', $testurl.'&action=testconnect', '', $permissiontoadd);

			print dolGetButtonAction('', $langs->trans('Modify'), 'default', $_SERVER["PHP_SELF"].'?id='.$object->id.'&action=edit&token='.newToken(), '', $permissiontoadd);

			if ($object->status == $object::STATUS_VALIDATED) {
				print dolGetButtonAction('', $langs->trans('Disable'), 'default', $testurl.'&action=disableprofile', '', $permissiontoadd);
			} else {
				print dolGetButtonAction('', $langs->trans('Enable'), 'default', $testurl.'&action=enableprofile', '', $permissiontoadd);
			}

			$deleteUrl = $_SERVER["PHP_SELF"].'?id='.$object->id.'&action=delete&token='.newToken();
			$buttonId = 'action-delete-no-ajax';
			if ($conf->use_javascript_ajax && empty($conf->dol_use_jmobile)) {	// On peut utiliser la confirmation préchargée si jmobile n'est pas utilisé
				$deleteUrl = '';
				$buttonId = 'action-delete';
			}
			$params = array();
			print dolGetButtonAction('', $langs->trans("Delete"), 'delete', $deleteUrl, $buttonId, $permissiontodelete, $params);
		}
		print '</div>'."\n";
	}


	// Le choix des modèles de mail est la même action que presend
	if (GETPOST('modelselected')) {
		$action = 'presend';
	}

	if ($action != 'presend') {
		print '<div class="fichecenter"><div class="fichehalfleft">';
		print '<a name="builddoc"></a>'; // ancre

		$includedocgeneration = 0;

		// Documents
		if ($includedocgeneration) {
			$objref = dol_sanitizeFileName($object->ref);
			$relativepath = $objref.'/'.$objref.'.pdf';
			$filedir = $conf->nsmultismtp->dir_output.'/'.$object->element.'/'.$objref;
			$urlsource = $_SERVER["PHP_SELF"]."?id=".$object->id;
			$genallowed = $permissiontoread; // Si l'on peut lire, on peut générer le PDF pour lire le contenu
			$delallowed = $permissiontoadd; // Si l'on peut créer ou modifier, on peut supprimer un fichier sur la fiche
			print $formfile->showdocuments('nsmultismtp:SmtpProfile', $object->element.'/'.$objref, $filedir, $urlsource, $genallowed, $delallowed, $object->model_pdf, 1, 0, 0, 28, 0, '', '', '', $langs->defaultlang);
		}

		// Affiche les liens vers les éléments liés
		$tmparray = $form->showLinkToObjectBlock($object, array(), array('smtpprofile'), 1);
		if (is_array($tmparray)) {
			$linktoelem = $tmparray['linktoelem'];
			$htmltoenteralink = $tmparray['htmltoenteralink'];
			print $htmltoenteralink;
			$somethingshown = $form->showLinkedObjectBlock($object, $linktoelem);
		} else {
			// rétrocompatibilité
			$somethingshown = $form->showLinkedObjectBlock($object, $tmparray);
		}

		print '</div><div class="fichehalfright">';

		$MAXEVENT = 10;

		$morehtmlcenter = dolGetButtonTitle($langs->trans('SeeAll'), '', 'fa fa-bars imgforviewmode', dol_buildpath('/nsmultismtp/core/smtpprofile/smtpprofile_agenda.php', 1).'?id='.$object->id);

		$includeeventlist = 1;

		// Liste des actions sur l'élément
		if ($includeeventlist) {
			include_once DOL_DOCUMENT_ROOT.'/core/class/html.formactions.class.php';
			$formactions = new FormActions($db);
			$somethingshown = $formactions->showactions($object, $object->element.'@'.$object->module, (is_object($object->thirdparty) ? $object->thirdparty->id : 0), 1, '', $MAXEVENT, '', $morehtmlcenter);
		}

		print '</div></div>';
	}

	//Le choix des modèles de mail est la même action que presend
}

// Fin de page
llxFooter();
$db->close();

<?php
/* Copyright (C) 2026 Nicolas Silobre <contact@ns-info.fr>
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
 *  \file       nsmultismtp/core/smtpprofile/smtpprofile_mass.php
 *  \ingroup    nsmultismtp
 *  \brief      Création de profils SMTP en masse : réglages communs (fournisseur, serveur) puis un profil par utilisateur coché
 */


// Chargement de l'environnement Dolibarr
$res = 0;
if (!$res && !empty($_SERVER["CONTEXT_DOCUMENT_ROOT"])) {
	$res = @include $_SERVER["CONTEXT_DOCUMENT_ROOT"]."/main.inc.php";
}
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

require_once DOL_DOCUMENT_ROOT.'/user/class/user.class.php';
require_once DOL_DOCUMENT_ROOT.'/core/class/html.form.class.php';
dol_include_once('/nsmultismtp/class/smtpprofile.class.php');
dol_include_once('/nsmultismtp/lib/nsmultismtp.lib.php');

/**
 * @var Conf $conf
 * @var DoliDB $db
 * @var Translate $langs
 * @var User $user
 */

$langs->loadLangs(array('users', 'nsmultismtp@nsmultismtp'));

if (!isModEnabled('nsmultismtp') || !$user->hasRight('nsmultismtp', 'smtpprofile', 'write')) {
	accessforbidden();
}

$action = GETPOST('action', 'aZ09');
$groupid = GETPOSTINT('search_group');
$onlywithout = GETPOSTISSET('search_group') ? GETPOSTINT('onlywithout') : 1;

$object = new SmtpProfile($db);
$providers = SmtpProfile::providers();

// Réglages communs : valeurs saisies, sinon celles du fournisseur choisi (personnalisé par défaut)
$provider = GETPOST('provider', 'aZ09');
if (!isset($providers[$provider])) {
	$provider = 'custom';
}
$preset = $providers[$provider];
$common = array(
	'smtp_host' => GETPOSTISSET('smtp_host') ? trim(GETPOST('smtp_host', 'alphanohtml')) : $preset['host'],
	'smtp_port' => GETPOSTISSET('smtp_port') ? GETPOSTINT('smtp_port') : (int) $preset['port'],
	'smtp_security' => GETPOSTISSET('smtp_security') ? GETPOST('smtp_security', 'aZ09') : $preset['security'],
	'auth_type' => GETPOSTISSET('auth_type') ? GETPOST('auth_type', 'aZ09') : $preset['auth'],
	'oauth_service' => trim(GETPOST('oauth_service', 'alphanohtml')),
	'allow_selfsigned' => GETPOSTINT('allow_selfsigned') ? 1 : 0,
);

// Profils actifs existants par utilisateur (un seul profil actif par utilisateur et par entité)
$activeprofiles = array();
$sql = "SELECT fk_user, ref FROM ".$db->prefix()."nsmultismtp_smtpprofile";
$sql .= " WHERE status = ".SmtpProfile::STATUS_VALIDATED." AND entity = ".((int) $conf->entity);
$resql = $db->query($sql);
if ($resql) {
	while ($obj = $db->fetch_object($resql)) {
		$activeprofiles[(int) $obj->fk_user] = $obj->ref;
	}
}


/*
 * Actions
 */

if ($action == 'createmass' && !GETPOST('refresh', 'alpha')) {
	if (GETPOST('token', 'alpha') !== currentToken()) {
		accessforbidden('Bad value for CSRF token');
	}
	$selected = GETPOST('users', 'array:int');
	$emails = GETPOST('from_email', 'array:alphanohtml');
	$names = GETPOST('from_name', 'array:alphanohtml');
	$logins = GETPOST('smtp_login', 'array:alphanohtml');
	$passwords = GETPOST('smtp_password', 'array:none');

	$errors = array();
	$created = 0;
	if (empty($selected)) {
		$errors[] = $langs->trans('NsmultismtpMassNoUser');
	} elseif ($common['smtp_host'] === '' || !preg_match('/^[a-z0-9.\-]+$/i', $common['smtp_host'])) {
		$errors[] = $langs->trans('NsmultismtpErrorHost');
	} elseif ($common['smtp_port'] <= 0 || $common['smtp_port'] > 65535) {
		$errors[] = $langs->trans('NsmultismtpErrorPort');
	} elseif ($common['auth_type'] == 'XOAUTH2' && $common['oauth_service'] === '') {
		$errors[] = $langs->trans('NsmultismtpErrorOauthService');
	} else {
		foreach (array_unique(array_map('intval', $selected)) as $uid) {
			$u = new User($db);
			if ($uid <= 0 || $u->fetch($uid) <= 0 || (int) $u->status != 1) {
				continue;
			}
			$who = $u->getFullName($langs).' ('.$u->login.')';
			if (isset($activeprofiles[$uid])) {
				$errors[] = dol_escape_htmltag($langs->transnoentities('NsmultismtpMassSkipped', $who, $activeprofiles[$uid]));
				continue;
			}

			$profile = new SmtpProfile($db);
			$profile->fk_user = $uid;
			$profile->provider = $provider;
			$profile->smtp_host = $common['smtp_host'];
			$profile->smtp_port = $common['smtp_port'];
			$profile->smtp_security = $common['smtp_security'];
			$profile->auth_type = $common['auth_type'];
			$profile->oauth_service = ($common['auth_type'] == 'XOAUTH2' ? $common['oauth_service'] : '');
			$profile->allow_selfsigned = $common['allow_selfsigned'];
			$profile->from_email = isset($emails[$uid]) ? trim($emails[$uid]) : (string) $u->email;
			$profile->from_name = isset($names[$uid]) ? trim($names[$uid]) : $u->getFullName($langs);
			$profile->smtp_login = isset($logins[$uid]) ? trim($logins[$uid]) : '';
			$profile->smtp_password = ($common['auth_type'] != 'XOAUTH2' && isset($passwords[$uid])) ? (string) $passwords[$uid] : '';
			$profile->status = SmtpProfile::STATUS_VALIDATED;

			// Référence comme sur la fiche (SMTP-<identifiant>), rendue unique dans l'entité
			$base = 'SMTP-'.(!empty($u->login) ? dol_string_nospecial($u->login, '-') : $uid);
			$ref = $base;
			for ($n = 2; $n < 1000; $n++) {
				$sql = "SELECT rowid FROM ".$db->prefix()."nsmultismtp_smtpprofile";
				$sql .= " WHERE ref = '".$db->escape($ref)."' AND entity = ".((int) $conf->entity);
				$resql = $db->query($sql);
				if (!$resql || $db->num_rows($resql) == 0) {
					break;
				}
				$ref = $base.'-'.$n;
			}
			$profile->ref = $ref;

			$db->begin();
			if ($profile->create($user) > 0) {
				$db->commit();
				$created++;
				$activeprofiles[$uid] = $ref;
			} else {
				$db->rollback();
				$errors[] = dol_escape_htmltag($langs->transnoentities('NsmultismtpMassErrorUser', $who, dol_html_entity_decode($profile->error ? $profile->error : implode(', ', $profile->errors), ENT_QUOTES)));
			}
		}
	}

	if ($created) {
		setEventMessages($langs->trans('NsmultismtpMassCreated', $created), null);
	}
	if (!empty($errors)) {
		setEventMessages(null, $errors, $created ? 'warnings' : 'errors');
	}
	if ($created && empty($errors)) {
		header('Location: '.dol_buildpath('/nsmultismtp/core/smtpprofile/smtpprofile_list.php', 1));
		exit;
	}
}

// Utilisateurs actifs proposés (filtre facultatif par groupe)
$users = array();
$sql = "SELECT DISTINCT u.rowid, u.lastname, u.firstname FROM ".$db->prefix()."user as u";
if ($groupid > 0) {
	$sql .= " INNER JOIN ".$db->prefix()."usergroup_user as ug ON ug.fk_user = u.rowid AND ug.fk_usergroup = ".((int) $groupid);
}
$sql .= " WHERE u.statut = 1 AND u.entity IN (".getEntity('user').")";
$sql .= " ORDER BY u.lastname, u.firstname";
$resql = $db->query($sql);
if ($resql) {
	while ($obj = $db->fetch_object($resql)) {
		if ($onlywithout && isset($activeprofiles[(int) $obj->rowid])) {
			continue;
		}
		$u = new User($db);
		if ($u->fetch($obj->rowid) > 0) {
			$users[] = $u;
		}
	}
} else {
	dol_print_error($db);
}


/*
 * Affichage
 */

$form = new Form($db);
$title = $langs->trans('NsmultismtpMassTitle');

llxHeader('', $title, '', '', 0, 0, '', '', '', 'mod-nsmultismtp page-mass');

print load_fiche_titre($title, '', $object->picto);

print '<form method="POST" action="'.dol_escape_htmltag($_SERVER['PHP_SELF']).'" autocomplete="off">';
print '<input type="hidden" name="token" value="'.newToken().'">';
print '<input type="hidden" name="action" value="createmass">';

print '<div class="opacitymedium marginbottomonly">'.$langs->trans('NsmultismtpMassHelp').'</div>';

// 1. Réglages communs
print load_fiche_titre($langs->trans('NsmultismtpMassStep1'), '', 'fa-server_fas_#3879B2');
print nsmultismtpProviderTiles($provider);

print '<table class="border centpercent tableforfieldcreate">';
print '<tr><td class="titlefieldcreate fieldrequired">'.$langs->trans('NsmultismtpProvider').'</td><td>'.$form->selectarray('provider', $object->fields['provider']['arrayofkeyval'], $provider, 0, 0, 0, '', 0, 0, 0, '', 'minwidth200').'</td></tr>';
print '<tr><td class="fieldrequired">'.$langs->trans('NsmultismtpHost').'</td><td><input type="text" name="smtp_host" class="minwidth300" value="'.dol_escape_htmltag($common['smtp_host']).'"></td></tr>';
print '<tr><td class="fieldrequired">'.$langs->trans('NsmultismtpPort').'</td><td><input type="text" name="smtp_port" class="maxwidth75" value="'.((int) $common['smtp_port']).'"></td></tr>';
print '<tr><td class="fieldrequired">'.$langs->trans('NsmultismtpSecurity').'</td><td>'.$form->selectarray('smtp_security', $object->fields['smtp_security']['arrayofkeyval'], $common['smtp_security'], 0, 0, 0, '', 0, 0, 0, '', 'minwidth200').'</td></tr>';
print '<tr><td class="fieldrequired">'.$langs->trans('NsmultismtpAuthType').'</td><td>'.$form->selectarray('auth_type', $object->fields['auth_type']['arrayofkeyval'], $common['auth_type'], 0, 0, 0, '', 0, 0, 0, '', 'minwidth200').'</td></tr>';
print '<tr><td>'.$form->textwithpicto($langs->trans('NsmultismtpOauthService'), $langs->trans('NsmultismtpOauthServiceHelp')).'</td><td><input type="text" name="oauth_service" class="minwidth300" value="'.dol_escape_htmltag($common['oauth_service']).'"></td></tr>';
print '<tr><td>'.$langs->trans('NsmultismtpAllowSelfSigned').'</td><td>'.$form->selectyesno('allow_selfsigned', $common['allow_selfsigned'], 1).'</td></tr>';
print '</table>';

print nsmultismtpFormScript();

// 2. Utilisateurs
print '<br>';
print load_fiche_titre($langs->trans('NsmultismtpMassStep2'), '', 'fa-users_fas_#3879B2');

print '<div class="marginbottomonly">';
print $langs->trans('NsmultismtpMassFilterGroup').' '.$form->select_dolgroups($groupid, 'search_group', 1, '', 0, '', array(), '0', false, 'minwidth200');
print ' &nbsp; <label><input type="checkbox" name="onlywithout" value="1"'.($onlywithout ? ' checked' : '').'> '.$langs->trans('NsmultismtpMassOnlyWithout').'</label>';
print ' &nbsp; <input type="submit" class="button small" name="refresh" value="'.dol_escape_htmltag($langs->trans('Refresh')).'">';
print '</div>';

$postedusers = GETPOSTISSET('users') ? array_map('intval', GETPOST('users', 'array:int')) : null;
$emails = GETPOST('from_email', 'array:alphanohtml');
$names = GETPOST('from_name', 'array:alphanohtml');
$logins = GETPOST('smtp_login', 'array:alphanohtml');

print '<div class="div-table-responsive-no-min">';
print '<table class="noborder centpercent">';
print '<tr class="liste_titre">';
print '<th class="center width25"><input type="checkbox" id="nsms-checkall" title="'.dol_escape_htmltag($langs->trans('NsmultismtpMassSelectAll')).'"'.($postedusers === null ? ' checked' : '').'></th>';
print '<th>'.$langs->trans('NsmultismtpUser').'</th>';
print '<th>'.$langs->trans('NsmultismtpEmail').'</th>';
print '<th>'.$langs->trans('NsmultismtpFromName').'</th>';
print '<th>'.$form->textwithpicto($langs->trans('NsmultismtpLogin'), $langs->trans('NsmultismtpMassLoginHelp')).'</th>';
print '<th class="nsms-row-password">'.$form->textwithpicto($langs->trans('NsmultismtpPassword'), $langs->trans('NsmultismtpMassPasswordHelp')).'</th>';
print '<th>'.$langs->trans('Status').'</th>';
print '</tr>';

if (empty($users)) {
	print '<tr class="oddeven"><td colspan="7"><span class="opacitymedium">'.$langs->trans('NoRecordFound').'</span></td></tr>';
}
foreach ($users as $u) {
	$uid = (int) $u->id;
	$hasprofile = isset($activeprofiles[$uid]);
	$checked = !$hasprofile && ($postedusers === null ? !empty($u->email) : in_array($uid, $postedusers));
	$email = isset($emails[$uid]) ? $emails[$uid] : (string) $u->email;
	$name = isset($names[$uid]) ? $names[$uid] : $u->getFullName($langs);
	$login = isset($logins[$uid]) ? $logins[$uid] : '';

	print '<tr class="oddeven'.($hasprofile ? ' opacitymedium' : '').'">';
	print '<td class="center"><input type="checkbox" class="nsms-usercheck" name="users[]" value="'.$uid.'"'.($checked ? ' checked' : '').($hasprofile ? ' disabled' : '').'></td>';
	print '<td class="tdoverflowmax200">'.$u->getNomUrl(-1).'</td>';
	print '<td><input type="email" name="from_email['.$uid.']" class="minwidth200" value="'.dol_escape_htmltag($email).'"'.($hasprofile ? ' disabled' : '').'></td>';
	print '<td><input type="text" name="from_name['.$uid.']" class="minwidth150" value="'.dol_escape_htmltag($name).'"'.($hasprofile ? ' disabled' : '').'></td>';
	print '<td><input type="text" name="smtp_login['.$uid.']" class="minwidth150" value="'.dol_escape_htmltag($login).'" placeholder="'.dol_escape_htmltag($langs->trans('NsmultismtpEmail')).'"'.($hasprofile ? ' disabled' : '').'></td>';
	// Mot de passe jamais réaffiché après un rechargement
	print '<td class="nsms-row-password"><input type="password" name="smtp_password['.$uid.']" class="minwidth100" value="" autocomplete="new-password"'.($hasprofile ? ' disabled' : '').'></td>';
	print '<td>';
	if ($hasprofile) {
		print dolGetStatus($langs->trans('NsmultismtpMassHasProfile', $activeprofiles[$uid]), '', '', 'status4', 1);
	} elseif (empty($u->email)) {
		print dolGetStatus($langs->trans('NsmultismtpMassNoEmail'), '', '', 'status8', 1);
	}
	print '</td>';
	print '</tr>';
}
print '</table>';
print '</div>';

print '<div class="center"><input type="submit" id="nsms-create" class="button button-save" value="'.dol_escape_htmltag($langs->trans('NsmultismtpMassCreate')).'">';
print ' <a class="button button-cancel" href="'.dol_buildpath('/nsmultismtp/core/smtpprofile/smtpprofile_list.php', 1).'">'.$langs->trans('Cancel').'</a></div>';

print '</form>';

print '<script>jQuery(function($) {
	$("#nsms-checkall").on("change", function() { $(".nsms-usercheck:enabled").prop("checked", this.checked); });
	// Touche Entrée dans un champ : créer les profils (et non actualiser, premier bouton du formulaire)
	$("form input[type=text], form input[type=email], form input[type=password]").on("keydown", function(e) {
		if (e.key === "Enter") { e.preventDefault(); $("#nsms-create").trigger("click"); }
	});
	$("select[name=search_group]").on("change", function() { $("input[name=refresh]").trigger("click"); });
});</script>';

llxFooter();
$db->close();

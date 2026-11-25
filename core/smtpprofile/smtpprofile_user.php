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
 *  \file       nsmultismtp/core/smtpprofile/smtpprofile_user.php
 *  \ingroup    nsmultismtp
 *  \brief      Onglet « Profil SMTP » de la fiche utilisateur (et menu « Mon profil SMTP »)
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
require_once DOL_DOCUMENT_ROOT.'/core/lib/usergroups.lib.php';
dol_include_once('/nsmultismtp/class/smtpprofile.class.php');
dol_include_once('/nsmultismtp/lib/nsmultismtp.lib.php');

/**
 * @var Conf $conf
 * @var DoliDB $db
 * @var Translate $langs
 * @var User $user
 */

$langs->loadLangs(array('users', 'nsmultismtp@nsmultismtp'));

$id = GETPOSTINT('id');
if ($id <= 0) {
	$id = $user->id;
}

if (!isModEnabled('nsmultismtp')) {
	accessforbidden();
}
$canreadall = $user->hasRight('nsmultismtp', 'smtpprofile', 'read');
$canwriteall = $user->hasRight('nsmultismtp', 'smtpprofile', 'write');
$canown = ($user->hasRight('nsmultismtp', 'own', 'write') && $id == $user->id);
if (!$canreadall && !$canown) {
	accessforbidden();
}
$cancreate = ($canwriteall || $canown);

$object = new User($db);
if ($object->fetch($id) <= 0) {
	accessforbidden();
}
if (isModEnabled('multicompany') && !empty($object->entity) && (int) $object->entity != (int) $conf->entity && empty($user->admin)) {
	accessforbidden();
}

// Profils de l'utilisateur dans l'entité courante
$profiles = array();
$sql = "SELECT rowid FROM ".$db->prefix()."nsmultismtp_smtpprofile WHERE fk_user = ".((int) $object->id)." AND entity = ".((int) $conf->entity);
$sql .= " ORDER BY status ASC, rowid DESC";
$resql = $db->query($sql);
if ($resql) {
	while ($obj = $db->fetch_object($resql)) {
		$p = new SmtpProfile($db);
		if ($p->fetch($obj->rowid) > 0) {
			$profiles[] = $p;
		}
	}
}


/*
 * Affichage
 */

llxHeader('', $langs->trans('NsmultismtpUserTab').' - '.$object->getFullName($langs), '', '', 0, 0, '', '', '', 'mod-nsmultismtp page-user');

$head = user_prepare_head($object);
print dol_get_fiche_head($head, 'nsmultismtp', $langs->trans('User'), -1, 'user');

$linkback = '';
if ($user->hasRight('user', 'user', 'lire') || $user->admin) {
	$linkback = '<a href="'.DOL_URL_ROOT.'/user/list.php?restore_lastsearch_values=1">'.$langs->trans("BackToList").'</a>';
}
$morehtmlref = '<a href="'.DOL_URL_ROOT.'/user/vcard.php?id='.$object->id.'&output=file&file='.urlencode(dol_sanitizeFileName($object->getFullName($langs).'.vcf')).'" class="refid" rel="noopener">';
$morehtmlref .= img_picto($langs->trans("Download").' '.$langs->trans("VCard"), 'vcard.png', 'class="valignmiddle marginleftonly paddingrightonly"');
$morehtmlref .= '</a>';
dol_banner_tab($object, 'id', $linkback, ($user->hasRight('user', 'user', 'lire') || $user->admin), 'rowid', 'ref', $morehtmlref);

print '<div class="underbanner clearboth"></div>';

$active = null;
foreach ($profiles as $p) {
	if ((int) $p->status == SmtpProfile::STATUS_VALIDATED) {
		$active = $p;
		break;
	}
}

print '<div class="fichecenter"><div class="fichehalfleft">';
if (is_object($active)) {
	$providers = SmtpProfile::providers();
	$pr = isset($providers[$active->provider]) ? $providers[$active->provider] : $providers['custom'];
	print '<div class="nsms-panel" style="--c: '.$pr['color'].'">';
	print '<div class="nsms-panel-head">'.nsmultismtpIcon('paper-plane', $pr['color']).'<b>'.$langs->trans('NsmultismtpUserActive').'</b> '.$active->getNomUrl(1).'</div>';
	print '<table class="border centpercent tableforfield">';
	print '<tr><td class="titlefield">'.$langs->trans('NsmultismtpProvider').'</td><td>'.dol_escape_htmltag($active->fields['provider']['arrayofkeyval'][$active->provider] ?? $active->provider).'</td></tr>';
	print '<tr><td>'.$langs->trans('NsmultismtpEmail').'</td><td>'.dol_print_email($active->from_email, 0, 0, 0, 0, 1).'</td></tr>';
	print '<tr><td>'.$langs->trans('NsmultismtpHost').'</td><td>'.dol_escape_htmltag($active->smtp_host.':'.$active->smtp_port).' <span class="opacitymedium">('.dol_escape_htmltag($active->fields['smtp_security']['arrayofkeyval'][$active->smtp_security] ?? $active->smtp_security).')</span></td></tr>';
	print '<tr><td>'.$langs->trans('NsmultismtpAuthType').'</td><td>'.dol_escape_htmltag($active->fields['auth_type']['arrayofkeyval'][$active->auth_type] ?? $active->auth_type).'</td></tr>';
	print '</table>';
	print '</div>';
} else {
	print '<div class="nsms-guide">';
	print '<div class="nsms-guide-title">'.nsmultismtpIcon('circle-info', '#3879B2').$langs->trans('NsmultismtpUserNoProfile').'</div>';
	print '<div class="nsms-guide-text">'.$langs->trans('NsmultismtpUserNoProfileHelp').'</div>';
	print '</div>';
}
print '</div><div class="fichehalfright">';
if (is_object($active)) {
	print nsmultismtpStatusPanel($active, 0);
}
print '</div></div><div class="clearboth"></div>';

print dol_get_fiche_end();

// Boutons
print '<div class="tabsAction">';
if (!is_object($active)) {
	print dolGetButtonAction('', $langs->trans('NsmultismtpCreateProfile'), 'default', dol_buildpath('/nsmultismtp/core/smtpprofile/smtpprofile_card.php', 1).'?action=create&fk_user_preset='.$object->id.'&backtopage='.urlencode($_SERVER['PHP_SELF'].'?id='.$object->id), '', $cancreate);
} else {
	print dolGetButtonAction('', $langs->trans('NsmultismtpOpenProfile'), 'default', dol_buildpath('/nsmultismtp/core/smtpprofile/smtpprofile_card.php', 1).'?id='.$active->id, '', 1);
}
print '</div>';

// Autres profils de l'utilisateur (désactivés)
if (count($profiles) > (is_object($active) ? 1 : 0)) {
	print load_fiche_titre($langs->trans('NsmultismtpUserOtherProfiles'), '', 'fa-paper-plane_fas_#3879B2');
	print '<div class="div-table-responsive-no-min"><table class="noborder centpercent">';
	print '<tr class="liste_titre"><td>'.$langs->trans('Ref').'</td><td>'.$langs->trans('NsmultismtpProvider').'</td><td>'.$langs->trans('NsmultismtpEmail').'</td><td>'.$langs->trans('NsmultismtpHost').'</td><td class="right">'.$langs->trans('Status').'</td></tr>';
	foreach ($profiles as $p) {
		if (is_object($active) && $p->id == $active->id) {
			continue;
		}
		print '<tr class="oddeven"><td>'.$p->getNomUrl(1).'</td><td>'.dol_escape_htmltag($p->fields['provider']['arrayofkeyval'][$p->provider] ?? $p->provider).'</td>';
		print '<td>'.dol_escape_htmltag($p->from_email).'</td><td>'.dol_escape_htmltag($p->smtp_host.':'.$p->smtp_port).'</td><td class="right">'.$p->getLibStatut(5).'</td></tr>';
	}
	print '</table></div>';
}

llxFooter();
$db->close();

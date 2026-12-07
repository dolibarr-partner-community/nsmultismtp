<?php
/* Copyright (C) 2004-2017 Laurent Destailleur  <eldy@users.sourceforge.net>
 * Copyright (C) 2026      Nicolas Silobre      <contact@ns-info.fr>
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program.  If not, see <https://www.gnu.org/licenses/>.
 */

/**
 * \file    nsmultismtp/admin/setup.php
 * \ingroup nsmultismtp
 * \brief   Page de configuration de Nsmultismtp.
 */

// Charge l'environnement Dolibarr
$res = 0;
// Essaie main.inc.php à la racine web définie dans CONTEXT_DOCUMENT_ROOT (pas toujours définie)
if (!$res && !empty($_SERVER["CONTEXT_DOCUMENT_ROOT"])) $res = @include $_SERVER["CONTEXT_DOCUMENT_ROOT"]."/main.inc.php";
// Essaie main.inc.php à la racine web détectée à partir de SCRIPT_FILENAME
$tmp = empty($_SERVER['SCRIPT_FILENAME']) ? '' : $_SERVER['SCRIPT_FILENAME']; $tmp2 = realpath(__FILE__); $i = strlen($tmp) - 1; $j = strlen($tmp2) - 1;
while ($i > 0 && $j > 0 && isset($tmp[$i]) && isset($tmp2[$j]) && $tmp[$i] == $tmp2[$j]) { $i--; $j--; }
if (!$res && $i > 0 && file_exists(substr($tmp, 0, ($i + 1))."/main.inc.php")) $res = @include substr($tmp, 0, ($i + 1))."/main.inc.php";
if (!$res && $i > 0 && file_exists(dirname(substr($tmp, 0, ($i + 1)))."/main.inc.php")) $res = @include dirname(substr($tmp, 0, ($i + 1)))."/main.inc.php";
// Essaie main.inc.php avec un chemin relatif
if (!$res && file_exists("../../main.inc.php")) $res = @include "../../main.inc.php";
if (!$res && file_exists("../../../main.inc.php")) $res = @include "../../../main.inc.php";
if (!$res) die("Include of main fails");

global $langs, $user, $conf, $db;

// Bibliothèques
require_once DOL_DOCUMENT_ROOT.'/core/lib/admin.lib.php';
require_once DOL_DOCUMENT_ROOT.'/core/class/html.formother.class.php';
require_once DOL_DOCUMENT_ROOT.'/core/class/html.form.class.php';
dol_include_once('/nsmultismtp/lib/nsmultismtp.lib.php');
dol_include_once('/nsmultismtp/framework/lib/nsmultismtpfw.lib.php');

// Traductions
$langs->loadLangs(array("admin", "nsmultismtpfw@nsmultismtp", "nsmultismtp@nsmultismtp"));

// Contrôle d'accès
if (!$user->admin) accessforbidden();

// Paramètres
$action = GETPOST('action', 'alpha');
$backtopage = GETPOST('backtopage', 'alpha');
$var = GETPOST('var', 'alpha');
$vartxt = GETPOST('vartxt', 'alpha');
$value = GETPOST($var, 'alpha');
$valuetxt = GETPOST($vartxt, 'alpha');
$varcolor = GETPOST('varcolor', 'alpha');
$varround = GETPOST('varround', 'alpha');
$value = GETPOST('value', 'alpha');
$varlist = GETPOST('varlst', 'aZ09');	// Types listsel / seltags / multilistsel de nsmultismtpfw_nsinfoSetup()


$arrayofparameters = array(
	'NSMULTISMTP_GENERAL1'			=> array('type' => 'titletab', 'title' => 'NSMULTISMTP_GENERAL1'),
	'TABDEB'						=> array('type' => 'tabdeb'),
	'NSMULTISMTP_ROUTE_STANDARD'	=> array('type' => 'bool', 'default' => 1, 'Tooltip' => 1),
	'NSMULTISMTP_ROUTE_TICKET'		=> array('type' => 'bool', 'default' => 1, 'Tooltip' => 1),
	'NSMULTISMTP_ROUTE_NOTIFICATION'	=> array('type' => 'bool', 'default' => 0, 'Tooltip' => 1),
	'NSMULTISMTP_ROUTE_EMAILING'	=> array('type' => 'bool', 'default' => 0, 'Tooltip' => 1),
	'NSMULTISMTP_ROUTE_OTHER'		=> array('type' => 'bool', 'default' => 0, 'Tooltip' => 1),
	'TABFIN1'						=> array('type' => 'tabfin'),

	'NSMULTISMTP_GENERAL2'			=> array('type' => 'titletab', 'title' => 'NSMULTISMTP_GENERAL2'),
	'TABDEB2'						=> array('type' => 'tabdeb'),
	'NSMULTISMTP_FORCE_FROM'		=> array('type' => 'bool', 'default' => 1, 'Tooltip' => 1),
	'NSMULTISMTP_REPLYTO_ORIGINAL'	=> array('type' => 'bool', 'default' => 1, 'Tooltip' => 1),
	'NSMULTISMTP_USE_SWIFTMAILER'	=> array('type' => 'bool', 'default' => 0, 'Tooltip' => 1),
	// Constantes de Dolibarr : images des courriels jointes au message (cid) au lieu d'être laissées dans le texte (Outlook)
	'MAIN_MAIL_ADD_INLINE_IMAGES_IF_DATA'		=> array('type' => 'bool', 'default' => 1, 'Tooltip' => 1),
	'MAIN_MAIL_ADD_INLINE_IMAGES_IF_IN_MEDIAS'	=> array('type' => 'bool', 'default' => 0, 'Tooltip' => 1),
	'TABFIN2'						=> array('type' => 'tabfin'),
);


$error = 0;
$setupnotempty = 0;
$defaultvalue = isset($arrayofparameters[$var]['default']) ? $arrayofparameters[$var]['default'] : '';

/*
 * Actions
 */

include DOL_DOCUMENT_ROOT.'/core/actions_setmoduleoptions.inc.php';

nsmultismtpfw_nsinfoAction($action, $var, $value, $vartxt, $varround, $valuetxt, $defaultvalue, $varcolor, $varlist, '', '', $arrayofparameters);


/*
 * Affichage
 */
$formother = new FormOther($db);
$form = new Form($db);


$page_name = "NsmultismtpSetup";
llxHeader('', $langs->trans($page_name));

// Sous-en-tête
$linkback = '<a href="'.($backtopage ? $backtopage : DOL_URL_ROOT.'/admin/modules.php?restore_lastsearch_values=1').'">'.$langs->trans("BackToModuleList").'</a>';

print load_fiche_titre($langs->trans($page_name), $linkback, 'object_nsmultismtp@nsmultismtp');

// En-tête de configuration
$head = nsmultismtpAdminPrepareHead();
print dol_get_fiche_head($head, 'settings', $langs->trans("Settings"), -1, "nsmultismtp@nsmultismtp");

print nsmultismtpfw_nsinfoDefaultsNotice($arrayofparameters);
ob_start();
nsmultismtpfw_nsinfoSetup($arrayofparameters);
$html = ob_get_clean();

// Sous-onglets verticaux (framework NSINFO) : un par section des réglages
$sections = array(
	array($langs->trans('NSMULTISMTP_GENERAL1'), 'route', '#5A2D82'),
	array($langs->trans('NSMULTISMTP_GENERAL2'), 'paper-plane', '#3879B2'),
);
$parts = preg_split('/(?=<table class="centpercent notopnoleftnoright table-fiche-title)/', $html, -1, PREG_SPLIT_NO_EMPTY);
$parts = array_values(array_filter($parts, function ($part) {
	return trim($part) !== '';
}));
if (count($parts) == count($sections)) {
	// Sous-onglet dont un réglage n'est pas à sa valeur par défaut : picto de remise par défaut
	$bysection = nsmultismtpfw_nsinfoDefaultsBySection($arrayofparameters);
	$vhead = array();
	foreach ($sections as $i => $section) {
		$flag = !empty($bysection[$i]) ? ' '.nsmultismtpfw_nsinfoFaIcon('undo-alt', '#553885', 'solid', '') : '';
		if ($flag) {
			$flag = '<span title="'.dol_escape_htmltag($langs->trans('NsinfoDefaultsDiffer', count($bysection[$i]))).'">'.$flag.'</span>';
		}
		$vhead[] = array('#section'.$i, nsmultismtpIcon($section[1], $section[2]).dol_escape_htmltag($section[0]).$flag, 'section'.$i);
	}
	nsmultismtpfw_nsinfoVerticalTabsStart($vhead, '');
	foreach ($parts as $i => $part) {
		// Le sous-onglet donne déjà le titre de la section
		$part = preg_replace('#^\s*<table class="centpercent notopnoleftnoright table-fiche-title.*?</table>\s*#s', '', $part, 1);
		print '<div class="nsmultismtp-section" data-section="'.$i.'">'.$part.'</div>';
	}
	print '<script>
jQuery(function() {
	var tabs = jQuery(".nsinfo-vtabs-nav a"), sections = jQuery(".nsmultismtp-section"), key = "nsmultismtp_section";
	function show(i) {
		i = +i;
		if (!sections.filter("[data-section=" + i + "]").length) { i = 0; }
		tabs.removeClass("active").filter("[href=\\"#section" + i + "\\"]").addClass("active");
		sections.hide().filter("[data-section=" + i + "]").show();
		try { window.localStorage.setItem(key, i); } catch (e) {}
	}
	var start = 0, m = /^#section(\\d+)$/.exec(window.location.hash || "");
	if (m) { start = +m[1]; } else { try { start = +(window.localStorage.getItem(key) || 0); } catch (e) {} }
	tabs.on("click", function(ev) { ev.preventDefault(); show((jQuery(this).attr("href") || "").replace("#section", "")); });
	show(start);
});
</script>';
	nsmultismtpfw_nsinfoVerticalTabsEnd();
} else {
	print $html;
}

// Fin de page
print dol_get_fiche_end();

llxFooter();
$db->close();

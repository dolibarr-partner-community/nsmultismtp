<?php
/* Copyright (C) 2026		Nicolas SILOBRE				<contact@ns-info.fr>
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
 * \file    nsmultismtp/css/nsmultismtp.css.php
 * \ingroup nsmultismtp
 * \brief   Styles du module Nsmultismtp (chargés sur toutes les pages)
 */

if (!defined('NOREQUIRESOC')) {
	define('NOREQUIRESOC', '1');
}
if (!defined('NOCSRFCHECK')) {
	define('NOCSRFCHECK', 1);
}
if (!defined('NOTOKENRENEWAL')) {
	define('NOTOKENRENEWAL', 1);
}
if (!defined('NOLOGIN')) {
	define('NOLOGIN', 1);
}
if (!defined('NOREQUIREHTML')) {
	define('NOREQUIREHTML', 1);
}
if (!defined('NOREQUIREAJAX')) {
	define('NOREQUIREAJAX', '1');
}

// Charge l'environnement Dolibarr
$res = 0;
// Essaie main.inc.php à la racine web définie dans CONTEXT_DOCUMENT_ROOT (pas toujours définie)
if (!$res && !empty($_SERVER["CONTEXT_DOCUMENT_ROOT"])) {
	$res = @include $_SERVER["CONTEXT_DOCUMENT_ROOT"]."/main.inc.php";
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
if (!$res && $i > 0 && file_exists(substr($tmp, 0, ($i + 1))."/../main.inc.php")) {
	$res = @include substr($tmp, 0, ($i + 1))."/../main.inc.php";
}
// Essaie main.inc.php avec un chemin relatif
if (!$res && file_exists("../../main.inc.php")) {
	$res = @include "../../main.inc.php";
}
if (!$res && file_exists("../../../main.inc.php")) {
	$res = @include "../../../main.inc.php";
}
if (!$res) {
	die("Include of main fails");
}

require_once DOL_DOCUMENT_ROOT.'/core/lib/functions2.lib.php';

// Définit le type css
top_httphead('text/css');
// Important : ce code évite que le navigateur et le CPU PHP ne refassent la requête à chaque accès à une page Dolibarr.
if (empty($dolibarr_nocache)) {
	header('Cache-Control: max-age=10800, public, must-revalidate');
} else {
	header('Cache-Control: no-cache');
}
?>

/* Picto de l'objet (img/object_nsmultismtp.png est une grande image) : dimensionné comme les pictos standard */
img[src$="/nsmultismtp/img/object_nsmultismtp.png"] {
	width: 16px;
	height: 16px;
	object-fit: contain;
}
img.pictotitle[src$="/nsmultismtp/img/object_nsmultismtp.png"] {
	width: 32px;
	height: 32px;
}
div.photoref img[src$="/nsmultismtp/img/object_nsmultismtp.png"] {
	width: 48px;
	height: 48px;
}
/* Boîte du module sur la page des modules (Configuration > Modules) : garde la taille donnée par Dolibarr */
.info-box-icon img[src$="/nsmultismtp/img/object_nsmultismtp.png"] {
	width: auto;
	height: auto;
}

/* Tuiles des fournisseurs */
.nsms-tiles-title { margin: 8px 0 6px; font-weight: 600; }
.nsms-tiles { display: grid; grid-template-columns: repeat(auto-fill, minmax(130px, 1fr)); gap: 8px; margin-bottom: 14px; }
.nsms-tile { position: relative; display: flex; align-items: center; gap: 8px; padding: 8px 10px; border: 1px solid #dcdfe6; border-left: 4px solid var(--c); border-radius: 8px; background: #fff; cursor: pointer; text-align: left; font-size: 0.92em; transition: box-shadow .15s, transform .15s; }
.nsms-tile:hover { box-shadow: 0 2px 8px rgba(20, 24, 43, .15); transform: translateY(-1px); }
.nsms-tile-on { background: color-mix(in srgb, var(--c) 10%, #fff); box-shadow: 0 0 0 2px var(--c); }
.nsms-tile-icon { display: inline-flex; align-items: center; justify-content: center; width: 28px; height: 28px; min-width: 28px; border-radius: 50%; background: var(--c); }
.nsms-tile-label { line-height: 1.15; }
.nsms-tile-badge { position: absolute; top: -7px; right: 6px; padding: 0 6px; border-radius: 8px; background: #5A2D82; color: #fff; font-size: 0.72em; }
/* Aide du fournisseur */
.nsms-guide { margin: 12px 0; padding: 12px 14px; border-radius: 8px; background: #f3f7fb; border-left: 4px solid #3879B2; }
.nsms-guide-title { font-weight: 600; margin-bottom: 6px; color: #14182B; }
.nsms-guide-text { line-height: 1.5; }
.nsms-guide-links { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 8px; }
.nsms-chip { display: inline-flex; align-items: center; padding: 3px 10px; border-radius: 14px; background: #fff; border: 1px solid #c9d6e6; color: #14182B !important; text-decoration: none !important; font-size: 0.9em; }
.nsms-chip:hover { border-color: #3879B2; }
.nsms-eye { cursor: pointer; margin-left: 4px; }
/* Panneau d'état */
.nsms-panel { padding: 12px 14px; border-radius: 8px; border: 1px solid #e3e6ec; border-top: 4px solid var(--c); background: #fff; margin-bottom: 10px; }
.nsms-panel-head { font-size: 1.05em; margin-bottom: 8px; }
.nsms-stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; }
.nsms-stats > div { display: flex; flex-direction: column; }
.nsms-stat { font-size: 1.6em; font-weight: 700; color: #3879B2; }
.nsms-stat-date { font-weight: 600; }
.nsms-error { margin-top: 8px; padding: 6px 8px; border-radius: 6px; background: #fdecea; color: #8a1f11; word-break: break-word; }
.nsms-testform { margin-top: 10px; display: flex; align-items: center; flex-wrap: wrap; gap: 6px; }
@media (max-width: 640px) {
	.nsms-tiles { grid-template-columns: repeat(2, 1fr); }
	.nsms-stats { grid-template-columns: 1fr; }
}

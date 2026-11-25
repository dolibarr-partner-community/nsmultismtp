<?php
/* Copyright (C) 2022       Laurent Destailleur     <eldy@users.sourceforge.net>
 * Copyright (C) 2024       Frédéric France         <frederic.france@free.fr>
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
 *       \file       htdocs/nsmultismtp/ajax/smtpprofile.php
 *       \brief      Fichier renvoyant la réponse Ajax à la requête de liste smtpprofile
 */

if (!defined('NOTOKENRENEWAL')) {
	define('NOTOKENRENEWAL', 1); // Désactive le renouvellement du jeton
}
if (!defined('NOREQUIREMENU')) {
	define('NOREQUIREMENU', '1');
}
if (!defined('NOREQUIREHTML')) {
	define('NOREQUIREHTML', '1');
}
if (!defined('NOREQUIREAJAX')) {
	define('NOREQUIREAJAX', '1');
}
if (!defined('NOREQUIRESOC')) {
	define('NOREQUIRESOC', '1');
}
if (!defined('NOCSRFCHECK')) {
	define('NOCSRFCHECK', '1');
}
if (!defined('NOREQUIREHTML')) {
	define('NOREQUIREHTML', '1');
}

// Charge l'environnement Dolibarr
$res = 0;
if (!$res && file_exists("../../main.inc.php")) {
	$res = @include "../../main.inc.php";
}
if (!$res && file_exists("../../../main.inc.php")) {
	$res = @include "../../../main.inc.php";
}
if (!$res) {
	die("Include of main fails");
}
dol_include_once('/nsmultismtp/class/smtpprofile.class.php');

/**
 * @var Conf $conf
 * @var DoliDB $db
 * @var HookManager $hookmanager
 * @var Translate $langs
 * @var User $user
 */

$mode = GETPOST('mode', 'aZ09');
$objectId = GETPOSTINT('objectId');
$field = GETPOST('field', 'aZ09');
$value = GETPOST('value', 'aZ09');

// @phan-suppress-next-line PhanUndeclaredClass
$object = new SmtpProfile($db);

// Contrôle de sécurité
if (!$user->hasRight('nsmultismtp', 'smtpprofile', 'write')) {
	accessforbidden();
}

/*
 * Affichage
 */

dol_syslog("Call ajax nsmultismtp/ajax/smtpprofile.php");

top_httphead();

// Mise à jour d'un champ : seulement le statut, avec le jeton de sécurité, dans l'entité courante
if ($objectId && $field && isset($value)) {
	if (GETPOST('token', 'alpha') !== currentToken() || $field !== 'status' || !in_array((string) $value, array('1', '9'), true)) {
		print json_encode(['status' => 'error', 'message' => 'Not allowed']);
		$db->close();
		exit;
	}
	$object->fetch($objectId);
	if ($object->id <= 0 || (int) $object->entity != (int) $conf->entity) {
		print json_encode(['status' => 'error', 'message' => 'Not found']);
		$db->close();
		exit;
	}
	$object->$field = (int) $value;
	$result = $object->update($user);

	if ($result < 0) {
		print json_encode(['status' => 'error', 'message' => 'Error updating '. $field]);
	} else {
		print json_encode(['status' => 'success', 'message' => $field . ' updated successfully']);
	}
}

$db->close();

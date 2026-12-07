<?php
/* Copyright (C) 2026		Nicolas Silobre					<contact@ns-info.fr>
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
 * \file    nsmultismtp/lib/nsmultismtp.lib.php
 * \ingroup nsmultismtp
 * \brief   Fichiers de bibliothèque avec les fonctions communes pour Nsmultismtp
 */

dol_include_once('/nsmultismtp/framework/lib/nsmultismtpfw.lib.php');

/**
 * Prépare l'en-tête des pages d'administration
 *
 * @return array
 */
function nsmultismtpAdminPrepareHead()
{
	global $db, $langs, $conf;

	$langs->loadLangs(array("admin", "nsmultismtpfw@nsmultismtp", "nsmultismtp@nsmultismtp"));

	$h = 0;
	$head = array();

	$head[$h][0] = dol_buildpath("/nsmultismtp/admin/setup.php", 1);
	$head[$h][1] = nsmultismtpIcon('cogs', '#5A2D82').$langs->trans("Settings");
	$head[$h][2] = 'settings';
	$h++;

	// Onglet principal des extrafields des objets (un sous-onglet par objet : nsmultismtpExtrafieldsPrepareHead())
	$nbextrafields = 0;
	$extrafieldshead = nsmultismtpExtrafieldsPrepareHead($nbextrafields);
	if (count($extrafieldshead)) {
		$head[$h][0] = $extrafieldshead[0][0];
		$head[$h][1] = nsmultismtpIcon('th-list', '#22A7D8').$langs->trans('ExtraFields');
		if ($nbextrafields > 0) {
			$head[$h][1] .= '<span class="badge marginleftonlyshort">'.$nbextrafields.'</span>';
		}
		$head[$h][2] = 'extrafields';
		$h++;
	}

	if (getDolGlobalString('MAIN_MULTILANGS')) {
		$head[$h][0] = dol_buildpath("/nsmultismtp/framework/admin/trad_module.php?namemodule=nsmultismtp", 1);
		$head[$h][1] = nsmultismtpIcon('robot', '#2E7D32').$langs->trans("NsinfoTradTab");
		$head[$h][2] = 'trad';
		$h++;
	}

	$head[$h][0] = dol_buildpath("/nsmultismtp/framework/admin/config_module.php?namemodule=nsmultismtp", 1);
	$head[$h][1] = nsmultismtpIcon('save', '#2E9E5B').$langs->trans("NsinfoCfgTab");
	$head[$h][2] = 'configmodule';
	$h++;

	$head[$h][0] = dol_buildpath("/nsmultismtp/framework/admin/changelog_module.php?namemodule=nsmultismtp", 1);
	$head[$h][1] = nsmultismtpIcon('code-branch', '#3879B2').$langs->trans("NSINFOChangeLog");
	$head[$h][2] = 'changelog';
	$h++;


	$head[$h][0] = dol_buildpath("/nsmultismtp/framework/admin/about_module.php?namemodule=nsmultismtp", 1);
	$head[$h][1] = nsmultismtpIcon('readme', '#14182B', 'brands').$langs->trans("About");
	$head[$h][2] = 'about';
	$h++;

	complete_head_from_modules($conf, $langs, null, $head, $h, 'nsmultismtp');

	return $head;
}

/**
 * Prépare les sous-onglets des extrafields des objets du module (configuration, onglet « Extrafields »)
 *
 * @param	int		$total		Nombre total d'extrafields des objets (sortie)
 * @return	array<int,array<int,string>>
 */
function nsmultismtpExtrafieldsPrepareHead(&$total = 0)
{
	global $db, $langs;

	require_once DOL_DOCUMENT_ROOT.'/core/class/extrafields.class.php';
	$langs->loadLangs(array("admin", "nsmultismtp@nsmultismtp"));

	// Objets du module avec extrafields : clé de l'objet => array(clé de traduction du libellé, picto de l'objet)
	$objects = array(
		// BEGIN OBJECTS WITH EXTRAFIELDS (completed by scripts/objet_aligner.py of the skill)
		'smtpprofile' => array('SmtpProfile', 'fa-paper-plane_fas_#3879B2'),
		// END OBJECTS WITH EXTRAFIELDS
	);

	$extrafields = new ExtraFields($db);
	$total = 0;
	$h = 0;
	$head = array();
	foreach ($objects as $objectkey => $objectdesc) {
		list($objectlabel, $objectpicto) = (is_array($objectdesc) ? $objectdesc : array($objectdesc, ''));
		$extrafields->fetch_name_optionals_label('nsmultismtp_'.$objectkey);
		$nb = (isset($extrafields->attributes['nsmultismtp_'.$objectkey]['label']) && is_countable($extrafields->attributes['nsmultismtp_'.$objectkey]['label'])) ? count($extrafields->attributes['nsmultismtp_'.$objectkey]['label']) : 0;
		$total += $nb;
		$head[$h][0] = dol_buildpath('/nsmultismtp/admin/'.$objectkey.'_extrafields.php', 1);
		$pictohtml = '';
		if (preg_match('/^fa-([a-z0-9-]+)_(fas|far|fab)_(#[0-9A-Fa-f]{6})$/', (string) $objectpicto, $m)) {
			// Picto Font Awesome coloré : rendu en Font Awesome 7 (framework NSINFO)
			$pictohtml = nsmultismtpIcon($m[1], $m[3], ($m[2] == 'fab' ? 'brands' : ($m[2] == 'far' ? 'regular' : 'solid')));
		} elseif ($objectpicto) {
			$pictohtml = img_picto('', $objectpicto, 'class="pictofixedwidth"');
		}
		$head[$h][1] = $pictohtml.$langs->trans($objectlabel).($nb > 0 ? '<span class="badge marginleftonlyshort">'.$nb.'</span>' : '');
		$head[$h][2] = $objectkey.'_extrafields';
		$h++;
	}

	return $head;
}

/**
 * Picto Font Awesome 7 coloré (framework NSINFO), repli sur le Font Awesome de Dolibarr
 *
 * @param	string	$name	Nom du picto sans « fa- »
 * @param	string	$color	Couleur
 * @param	string	$style	solid, regular ou brands
 * @param	string	$class	Classes CSS
 * @return	string
 */
function nsmultismtpIcon($name, $color, $style = 'solid', $class = 'paddingright pictofixedwidth valignmiddle')
{
	if (function_exists('nsmultismtpfw_nsinfoFaIcon')) {
		return nsmultismtpfw_nsinfoFaIcon($name, $color, $style, $class);
	}
	return '<i class="'.($style == 'brands' ? 'fab' : ($style == 'regular' ? 'far' : 'fas')).' fa-'.$name.' '.$class.'" style="color: '.$color.'"></i>';
}

/**
 * Le mail doit-il partir par le profil SMTP de l'utilisateur ? (contexte d'envoi et réglages du module)
 *
 * @param	CMailFile	$mail	Mail en cours d'envoi
 * @return	bool
 */
function nsmultismtpIsRouted($mail)
{
	$ctx = strtolower((string) $mail->sendcontext);
	if ($ctx === '') {
		$ctx = 'standard';
	}
	if (in_array($ctx, array('password', 'passwordreset'))) {
		return false;	// Mot de passe oublié : jamais (pas d'utilisateur connecté)
	}
	if ($ctx == 'emailing') {
		return (bool) getDolGlobalInt('NSMULTISMTP_ROUTE_EMAILING');
	}
	if ($ctx == 'ticket') {
		return (bool) getDolGlobalInt('NSMULTISMTP_ROUTE_TICKET');
	}
	if ($ctx == 'standard') {
		// Notifications automatiques (module Notifications) : repère de suivi ctc<id> ou use<id>
		if (preg_match('/^(ctc|use)\d+$/', (string) $mail->trackid)) {
			return (bool) getDolGlobalInt('NSMULTISMTP_ROUTE_NOTIFICATION');
		}
		return (bool) getDolGlobalInt('NSMULTISMTP_ROUTE_STANDARD');
	}
	return (bool) getDolGlobalInt('NSMULTISMTP_ROUTE_OTHER');
}

/**
 * Adresse e-mail d'un expéditeur « Nom <adresse> »
 *
 * @param	string	$from	Expéditeur
 * @return	string
 */
function nsmultismtpExtractEmail($from)
{
	if (preg_match('/<([^>]+)>/', (string) $from, $m)) {
		return trim($m[1]);
	}
	return trim((string) $from);
}

/**
 * Nom d'un expéditeur « Nom <adresse> »
 *
 * @param	string	$from	Expéditeur
 * @return	string
 */
function nsmultismtpExtractName($from)
{
	if (preg_match('/^\s*"?([^"<]*?)"?\s*</', (string) $from, $m)) {
		return trim($m[1]);
	}
	return '';
}

/**
 * Services OAuth2 configurés dans Dolibarr (Accueil > Configuration > Modules > OAuth)
 *
 * @return	array<string,string>	Clé du service (ex. GOOGLE-jdupont) => libellé
 */
function nsmultismtpOauthServices()
{
	global $conf, $langs;

	$list = array();
	foreach ($conf->global as $key => $val) {
		if (!empty($val) && preg_match('/^OAUTH_(.*)_ID$/', $key, $m)) {
			$service = $m[1];
			$name = (strpos($service, '-') !== false ? preg_replace('/^.*?-/', '', $service) : $langs->trans('NoName'));
			$provider = ucfirst(strtolower(preg_replace('/-.*$/', '', $service)));
			$list[$service] = $name.' ('.$provider.')';
		}
	}
	return $list;
}

/**
 * État du jeton OAuth2 d'un service (jeton généré dans Dolibarr ou non)
 *
 * @param	string	$service	Clé du service (ex. GOOGLE-jdupont)
 * @return	int					1 jeton présent, 0 absent, -1 service inconnu
 */
function nsmultismtpOauthTokenStatus($service)
{
	global $db, $conf;

	if ($service === '' || !getDolGlobalString('OAUTH_'.$service.'_ID')) {
		return -1;
	}
	// Nom du service calculé comme CMailFile au moment de l'envoi (fichier de rappel du fournisseur + nom du service)
	require_once DOL_DOCUMENT_ROOT.'/core/lib/oauth.lib.php';
	$supported = getSupportedOauth2Array();
	$provider = preg_replace('/-.*$/', '', $service);
	$name = (strpos($service, '-') !== false ? preg_replace('/^.*-/', '', $service) : '');
	$callback = empty($supported['OAUTH_'.$provider.'_NAME']['callbackfile']) ? strtolower($provider) : $supported['OAUTH_'.$provider.'_NAME']['callbackfile'];
	$servicename = ucfirst(strtolower($callback)).($name !== '' ? '-'.$name : '');
	// Jeton OAuth2 enregistré par Dolibarr (DoliStorage) dans la colonne token ; tokenstring sert aux autres services
	$sql = "SELECT rowid FROM ".$db->prefix()."oauth_token WHERE service = '".$db->escape($servicename)."' AND entity IN (".getEntity('oauth_token').")";
	$sql .= " AND ((token IS NOT NULL AND token <> '') OR (tokenstring IS NOT NULL AND tokenstring <> ''))";
	$resql = $db->query($sql);
	return ($resql && $db->num_rows($resql) > 0) ? 1 : 0;
}

/**
 * Test de connexion au serveur SMTP du profil : connexion, chiffrement, puis authentification (identifiant et mot de passe),
 * sans envoyer de mail
 *
 * @param	SmtpProfile	$profile	Profil
 * @param	string[]	$steps		Étapes réussies (sortie)
 * @return	string					Message d'erreur, vide si la connexion réussit
 */
function nsmultismtpTestConnection($profile, &$steps = array())
{
	global $langs;

	$steps = array();
	$timeout = 15;
	$context = stream_context_create(array('ssl' => array(
		'verify_peer' => empty($profile->allow_selfsigned),
		'verify_peer_name' => empty($profile->allow_selfsigned),
		'allow_self_signed' => !empty($profile->allow_selfsigned),
	)));
	$remote = ($profile->smtp_security == 'ssl' ? 'ssl://' : 'tcp://').$profile->smtp_host.':'.((int) $profile->smtp_port);
	$errno = 0;
	$errstr = '';
	$fp = @stream_socket_client($remote, $errno, $errstr, $timeout, STREAM_CLIENT_CONNECT, $context);
	if (!$fp) {
		return $langs->trans('NsmultismtpTestErrConnect', $profile->smtp_host, $profile->smtp_port).($errstr ? ' : '.$errstr : '');
	}
	stream_set_timeout($fp, $timeout);
	$read = function () use ($fp) {
		$data = '';
		while (($line = fgets($fp, 1024)) !== false) {
			$data .= $line;
			if (strlen($line) < 4 || $line[3] == ' ') {
				break;
			}
		}
		return $data;
	};
	$cmd = function ($command) use ($fp, $read) {
		fwrite($fp, $command."\r\n");
		return $read();
	};
	$code = function ($resp) {
		return (int) substr((string) $resp, 0, 3);
	};

	$resp = $read();
	if ($code($resp) != 220) {
		fclose($fp);
		return $langs->trans('NsmultismtpTestErrBanner').' : '.dol_trunc(trim($resp), 200);
	}
	$steps[] = $langs->trans('NsmultismtpTestStepConnect', $profile->smtp_host, $profile->smtp_port);
	$helo = 'EHLO '.(empty($_SERVER['SERVER_NAME']) ? 'dolibarr.local' : preg_replace('/[^a-z0-9.\-]/i', '', $_SERVER['SERVER_NAME']));
	$resp = $cmd($helo);
	if ($code($resp) != 250) {
		fclose($fp);
		return 'EHLO : '.dol_trunc(trim($resp), 200);
	}
	if ($profile->smtp_security == 'starttls') {
		$resp = $cmd('STARTTLS');
		if ($code($resp) != 220) {
			fclose($fp);
			return $langs->trans('NsmultismtpTestErrStarttls').' : '.dol_trunc(trim($resp), 200);
		}
		$method = STREAM_CRYPTO_METHOD_TLS_CLIENT;
		if (defined('STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT')) {
			$method |= STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT;
		}
		if (defined('STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT')) {
			$method |= STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT;
		}
		if (!@stream_socket_enable_crypto($fp, true, $method)) {
			fclose($fp);
			return $langs->trans('NsmultismtpTestErrStarttls');
		}
		$resp = $cmd($helo);
		if ($code($resp) != 250) {
			fclose($fp);
			return 'EHLO : '.dol_trunc(trim($resp), 200);
		}
	}
	if ($profile->smtp_security != 'none') {
		$steps[] = $langs->trans('NsmultismtpTestStepTls');
	}

	if ($profile->auth_type == 'XOAUTH2') {
		$cmd('QUIT');
		fclose($fp);
		$tokenstatus = nsmultismtpOauthTokenStatus((string) $profile->oauth_service);
		if ($tokenstatus <= 0) {
			return $langs->trans($tokenstatus < 0 ? 'NsmultismtpOauthServiceUnknown' : 'NsmultismtpOauthNoToken');
		}
		$steps[] = $langs->trans('NsmultismtpTestStepToken');
		return '';
	}

	$login = (string) $profile->smtp_login;
	$password = $profile->getPassword();
	if ($profile->auth_type == 'PLAIN') {
		$resp = $cmd('AUTH PLAIN '.base64_encode("\0".$login."\0".$password));
	} else {
		$resp = $cmd('AUTH LOGIN');
		if ($code($resp) == 334) {
			$resp = $cmd(base64_encode($login));
			if ($code($resp) == 334) {
				$resp = $cmd(base64_encode($password));
			}
		}
	}
	$cmd('QUIT');
	fclose($fp);
	if ($code($resp) != 235) {
		return $langs->trans('NsmultismtpTestErrAuth').' : '.dol_trunc(trim(preg_replace("/\\s+/", " ", (string) $resp)), 200);
	}
	$steps[] = $langs->trans('NsmultismtpTestStepAuth', $login);
	return '';
}

/**
 * Envoi d'un mail de test par le profil
 *
 * @param	SmtpProfile	$profile	Profil
 * @param	string		$to			Destinataire
 * @return	string					Message d'erreur, vide si l'envoi réussit
 */
function nsmultismtpSendTest($profile, $to)
{
	global $langs, $mysoc;

	require_once DOL_DOCUMENT_ROOT.'/core/class/CMailFile.class.php';
	dol_include_once('/nsmultismtp/class/actions_nsmultismtp.class.php');

	$subject = $langs->transnoentities('NsmultismtpTestMailSubject', $profile->ref);
	$body = '<p>'.dol_escape_htmltag($langs->transnoentities('NsmultismtpTestMailBody', $profile->smtp_host, $profile->smtp_port)).'</p>';
	$from = ($profile->from_name ? '"'.str_replace('"', '', $profile->from_name).'" <'.$profile->from_email.'>' : $profile->from_email);

	ActionsNsmultismtp::$forceProfile = $profile;
	try {
		$mail = new CMailFile($subject, $to, $from, $body, array(), array(), array(), '', '', 0, 1, '', '', 'nsmultismtptest'.$profile->id, '', 'standard');
		$ok = $mail->sendfile();
	} catch (Throwable $e) {
		ActionsNsmultismtp::$forceProfile = null;
		ActionsNsmultismtp::restoreConf();
		return $e->getMessage();
	}
	ActionsNsmultismtp::$forceProfile = null;
	ActionsNsmultismtp::restoreConf();

	return $ok ? '' : ($mail->error ? $mail->error : $langs->trans('ErrorFailedToSendMail', $from, $to));
}

/**
 * Ce qu'il faut pour se connecter au fournisseur et accès à ses interfaces (panneau d'aide)
 *
 * @param	string	$key	Fournisseur
 * @return	string			HTML
 */
function nsmultismtpProviderGuide($key)
{
	global $langs;

	$providers = SmtpProfile::providers();
	if (empty($providers[$key])) {
		return '';
	}
	$p = $providers[$key];
	$html = '<div class="nsms-guide" data-provider="'.dol_escape_htmltag($key).'">';
	$html .= '<div class="nsms-guide-title">'.nsmultismtpIcon('circle-info', '#3879B2').$langs->trans('NsmultismtpGuideTitle', $langs->trans('NsmultismtpProvider'.ucfirst($key == 'microsoft365' ? 'Microsoft365' : ($key == 'ovhexchange' ? 'OvhExchange' : $key)))).'</div>';
	$html .= '<div class="nsms-guide-text">'.$langs->trans($p['need']).'</div>';
	if (!empty($p['links'])) {
		$html .= '<div class="nsms-guide-links">';
		foreach ($p['links'] as $label => $url) {
			$html .= '<a class="nsms-chip" href="'.dol_escape_htmltag($url).'" target="_blank" rel="noopener noreferrer">'.nsmultismtpIcon('arrow-up-right-from-square', '#3879B2', 'solid', 'paddingright').$langs->trans($label).'</a>';
		}
		$html .= '</div>';
	}
	if (!empty($p['oauth'])) {
		$html .= '<div class="nsms-guide-links"><a class="nsms-chip" href="'.DOL_URL_ROOT.'/admin/oauth.php">'.nsmultismtpIcon('key', '#5A2D82', 'solid', 'paddingright').$langs->trans('NsmultismtpLinkDolibarrOauth').'</a>';
		$html .= '<a class="nsms-chip" href="'.DOL_URL_ROOT.'/admin/oauthlogintokens.php">'.nsmultismtpIcon('ticket', '#5A2D82', 'solid', 'paddingright').$langs->trans('NsmultismtpLinkDolibarrOauthTokens').'</a></div>';
	}
	$html .= '</div>';
	return $html;
}

/**
 * Tuiles de choix du fournisseur (création et modification d'un profil)
 *
 * @param	string	$selected	Fournisseur choisi
 * @return	string				HTML
 */
function nsmultismtpProviderTiles($selected = '')
{
	global $langs;

	$html = '<div class="nsms-tiles-title">'.nsmultismtpIcon('hand-pointer', '#3879B2').$langs->trans('NsmultismtpChooseProvider').'</div>';
	$html .= '<div class="nsms-tiles">';
	foreach (SmtpProfile::providers() as $key => $p) {
		$label = $langs->trans('NsmultismtpProvider'.ucfirst($key == 'ovhexchange' ? 'OvhExchange' : $key));
		$style = in_array($p['icon'], array('google', 'microsoft', 'yahoo', 'apple')) ? 'brands' : 'solid';
		$html .= '<button type="button" class="nsms-tile'.($key == $selected ? ' nsms-tile-on' : '').'" data-provider="'.dol_escape_htmltag($key).'" style="--c: '.$p['color'].'">';
		$html .= '<span class="nsms-tile-icon">'.nsmultismtpIcon($p['icon'], '#ffffff', $style, '').'</span>';
		$html .= '<span class="nsms-tile-label">'.dol_escape_htmltag($label).'</span>';
		if ($p['auth'] == 'XOAUTH2') {
			$html .= '<span class="nsms-tile-badge">OAuth2</span>';
		}
		$html .= '</button>';
	}
	$html .= '</div>';
	return $html;
}

/**
 * Ligne du mot de passe dans le formulaire (jamais réaffiché)
 *
 * @param	SmtpProfile	$object	Profil
 * @param	int			$edit	1 en modification
 * @return	string				HTML
 */
function nsmultismtpPasswordRow($object, $edit = 0)
{
	global $langs;

	$html = '<tr class="nsms-row-password"><td class="titlefieldcreate">'.$langs->trans('NsmultismtpPassword').'</td><td>';
	$html .= '<input type="password" name="nsms_password" id="nsms_password" class="minwidth300" value="" autocomplete="new-password"';
	$html .= ' placeholder="'.dol_escape_htmltag($edit && (string) $object->smtp_password !== '' ? $langs->trans('NsmultismtpPasswordKeep') : $langs->trans('NsmultismtpPasswordPlaceholder')).'">';
	$html .= ' <span class="nsms-eye" title="'.dol_escape_htmltag($langs->trans('NsmultismtpShowPassword')).'">'.nsmultismtpIcon('eye', '#3879B2', 'solid', '').'</span>';
	if ($edit && (string) $object->smtp_password !== '') {
		$html .= '<br><label class="opacitymedium"><input type="checkbox" name="nsms_password_clear" value="1"> '.$langs->trans('NsmultismtpPasswordClear').'</label>';
	}
	$html .= '<div class="opacitymedium small">'.$langs->trans('NsmultismtpPasswordHelp').'</div>';
	$html .= '</td></tr>';
	return $html;
}

/**
 * Lignes ajoutées à la fiche en lecture : mot de passe, jeton OAuth2
 *
 * @param	SmtpProfile	$object	Profil
 * @return	string				HTML
 */
function nsmultismtpViewRows($object)
{
	global $langs;

	$html = '';
	if ($object->auth_type == 'XOAUTH2') {
		$st = nsmultismtpOauthTokenStatus((string) $object->oauth_service);
		$html .= '<tr><td class="titlefield">'.$langs->trans('NsmultismtpOauthToken').'</td><td>';
		if ($st > 0) {
			$html .= dolGetStatus($langs->trans('NsmultismtpOauthTokenOk'), '', '', 'status4', 1);
		} else {
			$html .= dolGetStatus($langs->trans($st < 0 ? 'NsmultismtpOauthServiceUnknown' : 'NsmultismtpOauthNoToken'), '', '', 'status8', 1);
			$html .= ' <a href="'.DOL_URL_ROOT.'/admin/oauthlogintokens.php">'.$langs->trans('NsmultismtpLinkDolibarrOauthTokens').'</a>';
		}
		$html .= '</td></tr>';
	} else {
		$html .= '<tr><td class="titlefield">'.$langs->trans('NsmultismtpPassword').'</td><td>';
		$html .= ((string) $object->smtp_password !== '' ? '<span class="opacitymedium">••••••••</span> '.$langs->trans('NsmultismtpPasswordSaved') : '<span class="opacitymedium">'.$langs->trans('NsmultismtpPasswordNone').'</span>');
		$html .= '</td></tr>';
	}
	return $html;
}

/**
 * Panneau d'état du profil : dernier test, dernier envoi, nombre de mails, test par mail
 *
 * @param	SmtpProfile	$object		Profil
 * @param	int			$canwrite	Droit de tester
 * @return	string					HTML
 */
function nsmultismtpStatusPanel($object, $canwrite = 0)
{
	global $langs, $db;

	$state = (int) $object->last_status;
	$color = ($state > 0 ? '#2E9E5B' : ($state < 0 ? '#C0392B' : '#8A8F98'));
	$label = ($state > 0 ? 'NsmultismtpStateOk' : ($state < 0 ? 'NsmultismtpStateKo' : 'NsmultismtpStateNever'));
	$html = '<div class="nsms-panel" style="--c: '.$color.'">';
	$html .= '<div class="nsms-panel-head">'.nsmultismtpIcon($state > 0 ? 'circle-check' : ($state < 0 ? 'triangle-exclamation' : 'circle-question'), $color).'<b>'.$langs->trans($label).'</b></div>';
	$html .= '<div class="nsms-stats">';
	$html .= '<div><span class="nsms-stat">'.((int) $object->nb_sent).'</span><span class="opacitymedium">'.$langs->trans('NsmultismtpNbSent').'</span></div>';
	$html .= '<div><span class="nsms-stat-date">'.($object->date_last_use ? dol_print_date($object->date_last_use, 'dayhour', 'tzuserrel') : '-').'</span><span class="opacitymedium">'.$langs->trans('NsmultismtpDateLastUse').'</span></div>';
	$html .= '<div><span class="nsms-stat-date">'.($object->date_last_test ? dol_print_date($object->date_last_test, 'dayhour', 'tzuserrel') : '-').'</span><span class="opacitymedium">'.$langs->trans('NsmultismtpDateLastTest').'</span></div>';
	$html .= '</div>';
	if ($state < 0 && (string) $object->last_message !== '') {
		$html .= '<div class="nsms-error">'.dol_escape_htmltag($object->last_message).'</div>';
	}
	if ($canwrite) {
		$html .= '<form method="POST" action="'.dol_escape_htmltag($_SERVER['PHP_SELF']).'" class="nsms-testform">';
		$html .= '<input type="hidden" name="token" value="'.newToken().'">';
		$html .= '<input type="hidden" name="action" value="testmail">';
		$html .= '<input type="hidden" name="id" value="'.((int) $object->id).'">';
		$html .= nsmultismtpIcon('paper-plane', '#3879B2').'<input type="email" name="testto" class="minwidth200" value="'.dol_escape_htmltag($object->from_email).'"> ';
		$html .= '<input type="submit" class="button smallpaddingimp" value="'.dol_escape_htmltag($langs->trans('NsmultismtpTestMail')).'">';
		$html .= '</form>';
	}
	$html .= '</div>';
	return $html;
}

/**
 * Script du formulaire : tuiles, préréglages, choix du service OAuth2, aide du fournisseur
 *
 * @return	string	HTML
 */
function nsmultismtpFormScript()
{
	global $langs;

	$providers = SmtpProfile::providers();
	$presets = array();
	$guides = array();
	foreach ($providers as $key => $p) {
		$presets[$key] = array('host' => $p['host'], 'port' => $p['port'], 'security' => $p['security'], 'auth' => $p['auth'], 'oauth' => $p['oauth']);
		$guides[$key] = nsmultismtpProviderGuide($key);
	}
	$opts = array(
		'presets' => $presets,
		'guides' => $guides,
		'oauth' => nsmultismtpOauthServices(),
		'labels' => array('none' => $langs->transnoentities('NsmultismtpOauthChoose'), 'noservice' => $langs->transnoentities('NsmultismtpOauthNoService')),
	);
	$jsfile = dol_buildpath('/nsmultismtp/js/nsmultismtp.js', 0);
	$html = '<div id="nsms-guide-zone"></div>';
	$html .= '<script src="'.dol_buildpath('/nsmultismtp/js/nsmultismtp.js', 1).'?v='.(is_file($jsfile) ? filemtime($jsfile) : 1).'"></script>';
	$html .= '<script>jQuery(function() { nsmultismtpInit('.json_encode($opts, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT).'); });</script>';
	return $html;
}

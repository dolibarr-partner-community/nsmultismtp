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
 * \file    nsmultismtp/class/actions_nsmultismtp.class.php
 * \ingroup nsmultismtp
 * \brief   Accroches du module : envoi des mails par le SMTP du profil de l'utilisateur
 */

require_once DOL_DOCUMENT_ROOT.'/core/class/commonhookactions.class.php';

/**
 * Accroches du module Nsmultismtp
 */
class ActionsNsmultismtp extends CommonHookActions
{
	/**
	 * @var DoliDB
	 */
	public $db;

	/**
	 * @var string
	 */
	public $error = '';

	/**
	 * @var string[]
	 */
	public $errors = array();

	/**
	 * @var array<string,mixed>
	 */
	public $results = array();

	/**
	 * @var string
	 */
	public $resprints;

	/**
	 * Profil imposé (mail de test) : utilisé quel que soit l'utilisateur ou le contexte
	 *
	 * @var SmtpProfile|null
	 */
	public static $forceProfile = null;

	/**
	 * Vrai pendant la reconstruction du mail (évite de repasser dans l'accroche)
	 *
	 * @var bool
	 */
	private static $inside = false;

	/**
	 * Valeurs d'origine des constantes d'envoi remplacées (null = rien à remettre)
	 *
	 * @var array<string,array{0:bool,1:mixed}>|null
	 */
	private static $saved = null;

	/**
	 * Mails envoyés par un profil, à comptabiliser en fin de requête
	 *
	 * @var array<int,array{0:CMailFile,1:int}>
	 */
	private static $pending = array();

	/**
	 * Mail en cours d'envoi par un profil : son résultat n'est connu qu'après l'envoi
	 *
	 * @var array{0:CMailFile,1:int}|null
	 */
	private static $current = null;

	/**
	 * Constructeur
	 *
	 * @param DoliDB $db Base de données
	 */
	public function __construct($db)
	{
		$this->db = $db;
	}

	/**
	 * Accroche sendMail (contexte « mail ») : appelée par CMailFile::sendfile() avant l'envoi.
	 * Si l'utilisateur a un profil actif, le mail est reconstruit avec la configuration SMTP du profil, puis Dolibarr
	 * l'envoie normalement (messages d'erreur d'origine conservés).
	 *
	 * @param array<string,mixed>	$parameters	Paramètres
	 * @param CMailFile				$object		Mail en cours d'envoi
	 * @param string				$action		Action
	 * @param HookManager			$hookmanager	Gestionnaire d'accroches
	 * @return int								0 : l'envoi standard continue
	 */
	public function sendMail($parameters, &$object, &$action, $hookmanager)
	{
		global $conf, $user;

		if (self::$inside) {
			return 0;
		}
		// Constantes remplacées pour un envoi précédent de la même requête : remises d'abord, et résultat des
		// envois précédents (terminés) enregistré tout de suite
		self::restoreConf();
		self::recordPending(false);

		if (!isModEnabled('nsmultismtp') || !is_object($object) || !($object instanceof CMailFile)) {
			return 0;
		}
		// Tout envoi SMTPs (par un profil ou non) : en-têtes des images en ligne conformes pour l'application Outlook
		self::fixSmtps($object);

		dol_include_once('/nsmultismtp/class/smtpprofile.class.php');
		dol_include_once('/nsmultismtp/lib/nsmultismtp.lib.php');

		$profile = self::$forceProfile;
		if (!is_object($profile)) {
			if (!is_object($user) || empty($user->id) || !nsmultismtpIsRouted($object)) {
				return 0;
			}
			$profile = SmtpProfile::fetchActiveForUser($this->db, $user->id);
			if (!is_object($profile)) {
				return 0;
			}
		}

		// Expéditeur : adresse du profil (les serveurs de messagerie refusent ou réécrivent une autre adresse)
		$from = (string) $object->addr_from;
		$replyto = (string) (isset($object->reply_to) ? $object->reply_to : '');
		if (getDolGlobalInt('NSMULTISMTP_FORCE_FROM')) {
			$fromemail = nsmultismtpExtractEmail($from);
			if (strtolower($fromemail) !== strtolower((string) $profile->from_email)) {
				$name = trim((string) $profile->from_name);
				if ($name === '') {
					$name = nsmultismtpExtractName($from);
				}
				$name = trim(str_replace(array("\r", "\n", '"'), ' ', $name));
				if ($replyto === '' && $fromemail !== '' && getDolGlobalInt('NSMULTISMTP_REPLYTO_ORIGINAL')) {
					$replyto = $from;
				}
				$from = ($name !== '' ? '"'.str_replace('"', '', $name).'" <'.$profile->from_email.'>' : $profile->from_email);
			}
		}

		$upload_dir_tmp = (!empty($conf->nsmultismtp->dir_temp) ? $conf->nsmultismtp->dir_temp : DOL_DATA_ROOT.'/nsmultismtp/temp');
		dol_mkdir($upload_dir_tmp);

		// Configuration du profil, et pas de seconde copie automatique (déjà ajoutée aux destinataires cachés)
		$override = $profile->getMailConf();
		$override['MAIN_MAIL_AUTOCOPY_TO'] = '';
		// Le profil parle SMTP directement (SMTPs, Swift Mailer) : fins de ligne CRLF obligatoires. MAIN_FIX_FOR_BUGGED_MTA (prévu pour
		// la fonction mail() de PHP) passe Dolibarr en LF seul, notamment dans les images en ligne (base64) : l'application Outlook
		// les affiche alors en carré à croix rouge, alors qu'Outlook Web les affiche
		$override['MAIN_FIX_FOR_BUGGED_MTA'] = '';
		$ctx = strtoupper((string) $object->sendcontext);
		if ($ctx !== '') {
			$override['MAIN_MAIL_SENDMODE_'.$ctx] = '';
		}
		self::applyConf($override);

		$moreinheader = '';
		if (!empty($object->smtps) && is_object($object->smtps) && method_exists($object->smtps, 'getMoreInHeader')) {
			$moreinheader = (string) $object->smtps->getMoreInHeader();
		}
		// En-têtes supplémentaires du mail d'origine (Feedback-ID...) construits avec ses fins de ligne : remis en CRLF
		$moreinheader = preg_replace("/(?<!\r)\n/", "\r\n", $moreinheader);

		// Pièces jointes d'origine seulement : les images intégrées (src="data:image…" converties par Dolibarr en
		// fichiers « cid ») sont recréées à partir du message ; reprises ici, elles partiraient aussi en pièces jointes
		$filelist = $mimelist = $mimenamelist = array();
		$cidlist = (isset($object->cid_list) && is_array($object->cid_list)) ? $object->cid_list : array();
		if (is_array($object->filename_list)) {
			foreach ($object->filename_list as $i => $file) {
				if (!empty($cidlist[$i])) {
					continue;
				}
				$filelist[] = $file;
				$mimelist[] = (is_array($object->mimetype_list) && isset($object->mimetype_list[$i])) ? $object->mimetype_list[$i] : '';
				$mimenamelist[] = (is_array($object->mimefilename_list) && isset($object->mimefilename_list[$i])) ? $object->mimefilename_list[$i] : '';
			}
		}

		self::$inside = true;
		try {
			$newmail = new CMailFile(
				$object->subject,
				$object->addr_to,
				$from,
				$object->msg,
				$filelist,
				$mimelist,
				$mimenamelist,
				$object->addr_cc,
				$object->addr_bcc,
				$object->deliveryreceipt,
				$object->msgishtml,
				(string) $object->errors_to,
				(isset($object->css) ? $object->css : ''),
				(string) $object->trackid,
				$moreinheader,
				(string) $object->sendcontext,
				$replyto,
				$upload_dir_tmp,
				(isset($object->in_reply_to) ? $object->in_reply_to : ''),
				(isset($object->references) ? $object->references : '')
			);
		} catch (Throwable $e) {
			// Mail non envoyé plutôt que parti par un autre serveur que celui du profil
			self::$inside = false;
			self::restoreConf();
			dol_syslog(__METHOD__.' '.$e->getMessage(), LOG_ERR);
			$this->error = 'nsmultismtp: '.$e->getMessage();
			$this->errors[] = $this->error;
			return -1;
		}
		self::$inside = false;

		// Le mail d'origine prend le contenu reconstruit : Dolibarr poursuit l'envoi avec le mode du profil
		foreach (get_object_vars($newmail) as $key => $val) {
			$object->$key = $val;
		}
		self::fixSmtps($object);

		dol_syslog(__METHOD__.' mail routed by SMTP profile id='.$profile->id.' host='.$profile->smtp_host, LOG_DEBUG);

		if (is_object(self::$forceProfile)) {
			return 0;	// Mail de test : résultat noté par la page de test
		}
		static $registered = false;
		if (!$registered) {
			register_shutdown_function(array('ActionsNsmultismtp', 'recordPending'));
			$registered = true;
		}
		self::$current = array($object, (int) $profile->id);

		return 0;
	}

	/**
	 * Envoi SMTPs : l'objet SMTPs du mail est remplacé par NsmultismtpSMTPs, qui retire l'espace écrite par Dolibarr après
	 * « Content-ID: <…> » (images en ligne affichées en croix rouge dans l'application Outlook) et complète multipart/related
	 *
	 * @param CMailFile $mail Mail
	 * @return void
	 */
	private static function fixSmtps($mail)
	{
		if (empty($mail->smtps) || !is_object($mail->smtps) || get_class($mail->smtps) !== 'SMTPs') {
			return;
		}
		dol_include_once('/nsmultismtp/class/nsmultismtpsmtps.class.php');
		if (class_exists('NsmultismtpSMTPs')) {
			$mail->smtps = NsmultismtpSMTPs::fromSmtps($mail->smtps);
		}
	}

	/**
	 * Remplace en mémoire les constantes d'envoi de Dolibarr (jamais en base)
	 *
	 * @param array<string,mixed> $values Constantes à poser
	 * @return void
	 */
	private static function applyConf($values)
	{
		global $conf;

		self::$saved = array();
		foreach ($values as $key => $val) {
			self::$saved[$key] = array(property_exists($conf->global, $key), property_exists($conf->global, $key) ? $conf->global->$key : null);
			$conf->global->$key = $val;
		}
	}

	/**
	 * Remet les constantes d'envoi d'origine
	 *
	 * @return void
	 */
	public static function restoreConf()
	{
		global $conf;

		if (!is_array(self::$saved)) {
			return;
		}
		foreach (self::$saved as $key => $old) {
			if ($old[0]) {
				$conf->global->$key = $old[1];
			} else {
				unset($conf->global->$key);
			}
		}
		self::$saved = null;
	}

	/**
	 * Résultat des envois par un profil noté sur chaque profil (au mail suivant ou en fin de requête), constantes remises
	 * en fin de requête
	 *
	 * @param	bool	$shutdown	true en fin de requête
	 * @return	void
	 */
	public static function recordPending($shutdown = true)
	{
		global $db, $conf;

		if ($shutdown) {
			self::restoreConf();
		}
		// Mail précédent terminé : seule son erreur est gardée (pas l'objet mail, pour les envois en nombre)
		if (is_array(self::$current)) {
			self::$pending[] = array(trim((string) self::$current[0]->error), self::$current[1]);
			self::$current = null;
		}
		if (empty(self::$pending)) {
			return;
		}
		$pending = self::$pending;
		self::$pending = array();
		$dbh = $db;
		if ($shutdown && (!is_object($dbh) || empty($dbh->connected))) {
			// Base déjà fermée par la page (llxFooter puis $db->close()) : nouvelle connexion
			if (!function_exists('getDoliDBInstance') || empty($conf->db->type)) {
				return;
			}
			$dbh = getDoliDBInstance($conf->db->type, $conf->db->host, $conf->db->user, $conf->db->pass, $conf->db->name, (int) $conf->db->port);
			if (empty($dbh->connected)) {
				return;
			}
		}
		dol_include_once('/nsmultismtp/class/smtpprofile.class.php');
		foreach ($pending as $item) {
			list($error, $profileid) = $item;
			$profile = new SmtpProfile($dbh);
			$profile->id = $profileid;
			$profile->recordResult($error === '' ? 1 : 0, $error, 0);
		}
		if ($dbh !== $db) {
			$dbh->close();
		}
	}
}

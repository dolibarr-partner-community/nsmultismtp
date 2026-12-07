<?php
/* Copyright (C) 2026 NS INFO <https://www.ns-info.fr>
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
 * \file    nsmultismtp/class/nsmultismtpsmtps.class.php
 * \ingroup nsmultismtp
 * \brief   Envoi SMTPs de Dolibarr avec des en-têtes MIME conformes pour les images en ligne.
 *
 * Dolibarr (versions 20 à 24) écrit « Content-ID: <cid> » suivi d'une espace : l'application Outlook ne rattache alors
 * plus les images en ligne au texte (carré à croix rouge), alors qu'Outlook Web les affiche. Le groupe multipart/related
 * n'a pas non plus le paramètre type (RFC 2387). Cette classe reprend l'objet SMTPs construit par Dolibarr et ne corrige
 * que ces en-têtes dans le corps produit, sans modifier le cœur.
 */

require_once DOL_DOCUMENT_ROOT.'/core/class/smtps.class.php';

/**
 * SMTPs aux en-têtes d'images corrigés
 */
class NsmultismtpSMTPs extends SMTPs
{
	/**
	 * Corps du message (MIME) aux en-têtes corrigés
	 *
	 * @return string
	 */
	public function getBodyContent()
	{
		return self::fixMime((string) parent::getBodyContent());
	}

	/**
	 * Corrige les en-têtes des images en ligne : espaces en fin de ligne après Content-ID retirées, type="text/html" ajouté
	 * au groupe multipart/related qui ne l'a pas
	 *
	 * @param	string	$content	Corps MIME
	 * @return	string
	 */
	public static function fixMime($content)
	{
		$content = preg_replace('/^(Content-ID:[ \t]*<[^>\r\n]*>)[ \t]+(?=\r?\n)/mi', '$1', $content);
		$content = preg_replace('/^(Content-Type:[ \t]*multipart\/related;)(?![^\r\n]*\btype=)/mi', '$1 type="text/html";', $content);
		$content = preg_replace_callback('/<img\b[^>]*>/i', array(__CLASS__, 'imgSize'), $content);
		return $content;
	}

	/**
	 * Image : attributs width / height repris de son style (en pixels) quand ils manquent. L'application Outlook (moteur de
	 * Word) ignore la taille donnée en CSS et affiche sinon l'image à sa taille réelle.
	 *
	 * @param	array<int,string>	$m	Balise img trouvée
	 * @return	string					Balise complétée
	 */
	public static function imgSize($m)
	{
		$tag = $m[0];
		if (!preg_match('/\bstyle\s*=\s*("([^"]*)"|\'([^\']*)\')/i', $tag, $s)) {
			return $tag;
		}
		$style = isset($s[3]) && $s[3] !== '' ? $s[3] : $s[2];
		$add = '';
		foreach (array('width', 'height') as $dim) {
			if (preg_match('/\s'.$dim.'\s*=/i', $tag)) {
				continue;	// Attribut déjà présent
			}
			if (preg_match('/(?:^|;)\s*'.$dim.'\s*:\s*(\d+(?:\.\d+)?)\s*px/i', $style, $v)) {
				$add .= ' '.$dim.'="'.((int) round((float) $v[1])).'"';
			}
		}
		if ($add === '') {
			return $tag;
		}
		return preg_replace('/^<img\b/i', '<img'.$add, $tag);
	}

	/**
	 * Copie d'un objet SMTPs de Dolibarr dans cette classe (mêmes destinataires, contenu, serveur, options...)
	 *
	 * @param	SMTPs	$source	Objet construit par CMailFile
	 * @return	NsmultismtpSMTPs
	 */
	public static function fromSmtps($source)
	{
		$ref = new ReflectionClass(__CLASS__);
		$copy = $ref->newInstanceWithoutConstructor();
		// Les propriétés de SMTPs sont privées : la copie se fait dans la portée de SMTPs
		$fn = Closure::bind(function ($src) {
			foreach (get_object_vars($src) as $key => $val) {
				$this->$key = $val;
			}
		}, $copy, 'SMTPs');
		$fn($source);
		return $copy;
	}
}

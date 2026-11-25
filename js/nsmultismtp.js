/* Copyright (C) 2026 Nicolas Silobre <contact@ns-info.fr>
 *
 * Formulaire des profils SMTP : tuiles des fournisseurs, préréglages, service OAuth2, aide du fournisseur.
 * Licence GPL v3 ou ultérieure.
 */
function nsmultismtpInit(opts) {
	var $ = jQuery;
	var provider = $('select[name="provider"]');
	var host = $('input[name="smtp_host"]');
	var port = $('input[name="smtp_port"]');
	var security = $('select[name="smtp_security"]');
	var auth = $('select[name="auth_type"]');
	var login = $('input[name="smtp_login"]');
	var email = $('input[name="from_email"]');
	var oauthinput = $('input[name="oauth_service"]');

	// Liste des services OAuth2 de Dolibarr à la place de la saisie libre
	if (oauthinput.length) {
		var current = oauthinput.val();
		var select = $('<select name="oauth_service" id="oauth_service" class="minwidth300"></select>');
		var keys = Object.keys(opts.oauth || {});
		select.append($('<option value=""></option>').text(keys.length ? opts.labels.none : opts.labels.noservice));
		keys.forEach(function (k) {
			select.append($('<option></option>').attr('value', k).text(opts.oauth[k]));
		});
		if (current && keys.indexOf(current) < 0) {
			select.append($('<option></option>').attr('value', current).text(current));
		}
		select.val(current);
		oauthinput.replaceWith(select);
	}
	var oauthselect = $('select[name="oauth_service"]');

	function setSelect(el, val) {
		if (!el.length) { return; }
		el.val(val);
		el.trigger('change.select2');
	}

	function rowOf(el) { return el.closest('tr'); }

	// Lignes affichées selon l'authentification : mot de passe ou service OAuth2
	function toggleAuth() {
		var isoauth = (auth.val() === 'XOAUTH2');
		rowOf(oauthselect).toggle(isoauth);
		$('.nsms-row-password').toggle(!isoauth);
	}

	// Aide du fournisseur sous le formulaire
	function showGuide(key) {
		$('#nsms-guide-zone').html(opts.guides[key] || '');
		$('.nsms-tile').removeClass('nsms-tile-on').filter('[data-provider="' + key + '"]').addClass('nsms-tile-on');
	}

	// Préréglages du fournisseur : serveur, port, sécurité, authentification
	function applyPreset(key) {
		var p = opts.presets[key];
		if (!p) { return; }
		host.val(p.host);
		port.val(p.port);
		setSelect(security, p.security);
		setSelect(auth, p.auth);
		if (p.oauth && oauthselect.length && !oauthselect.val()) {
			oauthselect.find('option').each(function () {
				var v = $(this).attr('value') || '';
				if (v.indexOf(p.oauth) === 0) { oauthselect.val(v); return false; }
			});
		}
		if (login.length && !login.val() && email.length) { login.val(email.val()); }
		toggleAuth();
		showGuide(key);
		if (!p.host) { host.focus(); }
	}

	$('.nsms-tile').on('click', function () {
		var key = $(this).data('provider');
		setSelect(provider, key);
		applyPreset(key);
	});
	provider.on('change', function () { applyPreset($(this).val()); });
	auth.on('change', toggleAuth);
	email.on('change', function () { if (login.length && !login.val()) { login.val(email.val()); } });

	// Afficher / masquer le mot de passe
	$('.nsms-eye').on('click', function () {
		var f = $('#nsms_password');
		f.attr('type', f.attr('type') === 'password' ? 'text' : 'password');
	});

	toggleAuth();
	showGuide(provider.val() || 'custom');
}

<?php

if (!defined('_ECRIRE_INC_VERSION')) {
	return;
}
include_spip('plandalf_fonctions');
include_spip('inc/autoriser');

function formulaires_configurer_plandalf_charger_dist() {
	return autoriser('webmestre') ? [
		'host' => lire_config('plandalf/host', 'admin.plandalf.dev'),
		'mode' => lire_config('plandalf/mode', 'live'),
		'always' => lire_config('plandalf/always', '')
	] : false;
}

function formulaires_configurer_plandalf_verifier_dist() {
	return autoriser('webmestre') && is_string(_request('host')) && Plandalf\Markup::host(_request('host'))
		&& in_array(_request('mode'), ['live', 'test'], true)
		? [] : ['message_erreur' => _T('plandalf:invalid_host')];
}

function formulaires_configurer_plandalf_traiter_dist() {
	if ($errors = formulaires_configurer_plandalf_verifier_dist()) {
		return $errors;
	}
	ecrire_config('plandalf', ['host' => strtolower(_request('host')), 'mode' => _request('mode'), 'always' => _request('always') === '1' ? '1' : '']);
	include_spip('inc/invalideur');
	suivre_invalideur("id='plandalf/1'");
	return ['message_ok' => _T('config_info_enregistree'), 'editable' => true];
}

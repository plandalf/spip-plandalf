<?php

if (!defined('_ECRIRE_INC_VERSION')) {
	return;
}

function plandalf_affichage_final($html) {
	if (test_espace_prive()) {
		return $html;
	}
	include_spip('plandalf_fonctions');
	$host = lire_config('plandalf/host', 'admin.plandalf.dev');
	return Plandalf\Markup::script($html, is_string($host) ? $host : '', lire_config('plandalf/always') === '1');
}

function plandalf_affiche_gauche($flux) {
	if (($flux['args']['exec'] ?? _request('exec')) === 'article_edit') {
		$flux['data'] .= recuperer_fond('prive/plandalf');
	}
	return $flux;
}

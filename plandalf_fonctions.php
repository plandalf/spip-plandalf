<?php

if (!defined('_ECRIRE_INC_VERSION')) {
	return;
}
require_once __DIR__ . '/Markup.php';
include_spip('inc/config');

function plandalf_element($link, $kind, $timer, $label, $mode, $frame, $size, $align, $class) {
	$args = compact('link', 'timer', 'label', 'mode', 'frame', 'size', 'align', 'class');
	foreach ($args as $key => $value) {
		if (!is_string($value)) {
			return '';
		}
		$args[$key] = html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
	}
	$host = lire_config('plandalf/host', 'admin.plandalf.dev');
	$html = is_string($host) && Plandalf\Markup::host($host)
		? Plandalf\Markup::render($kind, $args, lire_config('plandalf/mode') === 'test' ? 'test' : 'live') : '';
	return !$html && test_espace_prive() ? _T('plandalf:invalid') : $html;
}

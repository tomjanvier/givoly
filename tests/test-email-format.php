<?php
// Régression du corps des e-mails, sans envoi et sans WordPress réel.
require_once __DIR__ . '/stubs.php';
require_once dirname( __DIR__ ) . '/includes/Mail/EmailRenderer.php';

$format = new ReflectionMethod( \Givoly\Mail\EmailRenderer::class, 'format_message' );
$format->setAccessible( true );
$html = $format->invoke( null, "Bonjour,\n\nhttps://example.org/donor?token=test&action=open\n\nMerci." );
givoly_assert( ! preg_match( '~<p[^>]*>\s*<table~', $html ), 'bouton sans tableau invalide dans un paragraphe' );
givoly_assert_same( 1, substr_count( $html, '<a href=' ), 'un seul lien pour le bouton donateur' );
givoly_assert( str_contains( $html, 'token=test&action=open' ), 'parametres du lien conserves' );
$html = $format->invoke( null, "<script>alert(1)</script>\nTexte" );
givoly_assert( ! str_contains( $html, '<script>' ), 'texte du corps echappe' );
givoly_assert( str_contains( $html, '<br>' ), 'saut de ligne conserve' );

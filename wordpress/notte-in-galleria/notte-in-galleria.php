<?php
/**
 * Plugin Name:       Notte in galleria
 * Description:       Gioco 3D ambientato in una galleria d'arte con diciotto capolavori di pubblico dominio. Inserisci lo shortcode [notte_in_galleria] in una pagina o in un articolo. Con [nig_avviso]testo[/nig_avviso] metti un avviso in evidenza (si vede anche prima della password).
 * Version:           1.2.1
 * Requires at least: 5.0
 * Requires PHP:      5.6
 * License:           MIT
 * Text Domain:       notte-in-galleria
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'NIG_VERSIONE', '1.2.1' );

/**
 * Indirizzo del gioco: sono file statici dentro la cartella "gioco" di questo plugin.
 */
function nig_url_gioco() {
	return add_query_arg( 'v', NIG_VERSIONE, plugins_url( 'gioco/index.html', __FILE__ ) );
}

/**
 * Stile del riquadro, stampato una volta sola. Su telefono (schermo piccolo e a tocco) il riquadro 3:2 sarebbe
 * troppo piccolo: al suo posto c'è un pulsante che apre il gioco a tutta pagina, da giocare col telefono in orizzontale.
 */
function nig_stile() {
	static $fatto = false;
	if ( $fatto ) {
		return '';
	}
	$fatto = true;
	return '<style>'
		. '.nig-gioco .nig-telefono{display:none}'
		. '@media (pointer:coarse) and (max-width:900px){'
		. '.nig-gioco .nig-riquadro,.nig-gioco .nig-comandi{display:none}'
		. '.nig-gioco .nig-telefono{display:block;text-align:center;padding:1em 0}'
		. '.nig-gioco .nig-telefono a.nig-bottone{display:inline-block;padding:.9em 1.6em;background:#0b0b17;color:#d9b45a;border:1px solid #d9b45a;text-decoration:none;font-size:1.1em}'
		. '}'
		. '.nig-riservata .ssba,.nig-riservata .ssba-wrap,.nig-riservata .sharedaddy,.nig-riservata .sd-sharing-enabled{display:none!important}'
		. '.nig-avviso{border:2px solid currentColor;padding:.8em 1em;margin:0 0 1.4em;text-align:center;font-weight:700;letter-spacing:.06em;text-transform:uppercase;font-size:.95em;line-height:1.4}'
		. '</style>';
}

/**
 * Avviso in evidenza, per esempio «Vietata la diffusione».
 */
function nig_avviso_html( $testo ) {
	return nig_stile() . '<p class="nig-avviso" role="note">' . esc_html( wp_strip_all_tags( $testo ) ) . '</p>';
}

/**
 * Shortcode [nig_avviso]Vietata la diffusione[/nig_avviso].
 */
function nig_shortcode_avviso( $atts, $contenuto = '' ) {
	return $contenuto ? nig_avviso_html( $contenuto ) : '';
}
add_shortcode( 'nig_avviso', 'nig_shortcode_avviso' );

/**
 * Le pagine con un avviso sono riservate: niente pulsanti di condivisione sui social (li aggiungono altri plugin sotto il contenuto).
 */
function nig_classe_riservata( $classi ) {
	$pagina = is_singular() ? get_queried_object() : null;
	if ( $pagina && isset( $pagina->post_content ) && false !== strpos( $pagina->post_content, '[nig_avviso' ) ) {
		$classi[] = 'nig-riservata';
	}
	return $classi;
}
add_filter( 'body_class', 'nig_classe_riservata' );

/**
 * Una pagina protetta da password mostra solo il modulo per inserirla: se la pagina contiene un avviso,
 * lo si mette sopra il modulo, così si legge prima di entrare.
 */
function nig_modulo_password( $modulo, $articolo = null ) {
	$articolo = get_post( $articolo );
	if ( $articolo && preg_match( '/\[nig_avviso\](.*?)\[\/nig_avviso\]/s', $articolo->post_content, $trovato ) ) {
		return nig_avviso_html( $trovato[1] ) . $modulo;
	}
	return $modulo;
}
add_filter( 'the_password_form', 'nig_modulo_password', 10, 2 );

/**
 * Shortcode [notte_in_galleria larghezza="1200"]: mostra il gioco in un riquadro
 * che si adatta alla larghezza della pagina, con i pulsanti per lo schermo intero.
 * Su telefono mostra invece un pulsante che apre il gioco a tutta pagina.
 */
function nig_shortcode( $atts ) {
	static $n = 0;
	$n++;

	$atts = shortcode_atts( array( 'larghezza' => '1200' ), $atts, 'notte_in_galleria' );
	$max  = max( 320, absint( $atts['larghezza'] ) );
	$id   = 'nig-gioco-' . $n;
	$url  = nig_url_gioco();

	$html  = nig_stile();
	$html .= '<div class="nig-gioco" style="max-width:' . $max . 'px;margin:1.5em auto;">';
	$html .= '<div class="nig-telefono"><p><a class="nig-bottone" href="' . esc_url( $url ) . '" target="_blank" rel="noopener">Gioca a tutto schermo</a></p>';
	$html .= '<p style="font-size:.9em;">Col telefono in orizzontale: a sinistra la leva per muoverti, trascina un dito per guardarti intorno.</p></div>';
	$html .= '<div class="nig-riquadro" style="position:relative;box-sizing:content-box;aspect-ratio:3/2;padding-bottom:46px;background:#0b0b17;">';
	$html .= '<iframe id="' . esc_attr( $id ) . '" src="' . esc_url( $url ) . '" title="Notte in galleria" loading="lazy" allow="fullscreen; autoplay" allowfullscreen style="position:absolute;top:0;left:0;width:100%;height:100%;border:0;display:block;"></iframe>';
	$html .= '</div>';
	$html .= '<p class="nig-comandi" style="text-align:center;font-size:.9em;margin:.6em 0 0;">';
	$html .= '<button type="button" onclick="var f=document.getElementById(\'' . esc_js( $id ) . '\');(f.requestFullscreen||f.webkitRequestFullscreen||function(){}).call(f);">Schermo intero</button>';
	$html .= ' &nbsp;·&nbsp; <a href="' . esc_url( $url ) . '" target="_blank" rel="noopener">Apri il gioco in una nuova scheda</a>';
	$html .= '</p></div>';

	return $html;
}
add_shortcode( 'notte_in_galleria', 'nig_shortcode' );

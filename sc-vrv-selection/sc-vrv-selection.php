<?php
/**
 * Plugin Name: SC VRV Selection
 * Description: Nhúng phần mềm tính chọn điều hòa trung tâm VRV, sơ đồ Piping/Wiring/Centralized Controllers, xuất CAD DXF & BOQ Excel bằng shortcode [sc_vrv] hoặc [siscom_vrv].
 * Version: 1.0.6
 * Author: SISCOM
 * Requires at least: 5.6
 * Requires PHP: 7.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SC_VRV_VERSION', '1.0.6' );

function sc_vrv_shortcode( $atts = array() ) {
	static $instance = 0;
	$instance++;

	$atts = shortcode_atts(
		array(
			'height'     => 'calc(100vh - 130px)',
			'min_height' => '680px',
			'title'      => 'SC VRV Selection – Tính chọn điều hòa trung tâm VRV, sơ đồ Piping/Wiring, xuất CAD DXF & BOQ',
			'open_link'  => '1',
		),
		$atts,
		'sc_vrv'
	);

	$app_url   = plugin_dir_url( __FILE__ ) . 'app/index.html?v=' . rawurlencode( SC_VRV_VERSION );
	$embed_url = $app_url . '&embed=1';
	$wrap_id   = 'sc-vrv-wrap-' . $instance;
	$frame_id  = 'sc-vrv-' . $instance;

	$height     = preg_replace( '/[^a-zA-Z0-9()%.,\-\s]/', '', (string) $atts['height'] );
	$min_height = preg_replace( '/[^a-zA-Z0-9()%.,\-\s]/', '', (string) $atts['min_height'] );
	if ( '' === trim( $height ) ) {
		$height = 'calc(100vh - 130px)';
	}
	if ( '' === trim( $min_height ) ) {
		$min_height = '680px';
	}

	$head_assets = '';
	if ( 1 === $instance ) {
		$head_assets = '<style>'
			. 'pre:has(.sc-vrv-embed),code:has(.sc-vrv-embed){background:transparent!important;border:0!important;padding:0!important;margin:0!important;white-space:normal!important;display:block!important;overflow:visible!important;box-shadow:none!important;}'
			. '.sc-vrv-embed{width:100%!important;max-width:100%!important;margin:0!important;padding:0!important;background:transparent!important;}'
			. '.sc-vrv-frame{display:block;width:100%!important;border:1px solid #b8cdd9!important;border-radius:6px;overflow:hidden;background:#d9effc;margin:0!important;padding:0!important;}'
			. '.sc-vrv-open{margin:5px 2px 0!important;padding:0!important;text-align:right;font-size:13px;line-height:1.3;}'
			. '.sc-vrv-embed.sc-vrv-expanded{position:fixed!important;left:0!important;right:0!important;bottom:0!important;width:100vw!important;max-width:100vw!important;z-index:99990!important;background:#d9effc!important;margin:0!important;padding:0!important;}'
			. '.sc-vrv-embed.sc-vrv-expanded .sc-vrv-frame{height:100%!important;min-height:0!important;border:0!important;border-radius:0!important;}'
			. '.sc-vrv-embed.sc-vrv-expanded .sc-vrv-open{display:none!important;}'
			. '</style>'
			. '<script>(function(){'
			. 'var activeWrap=null;'
			. 'function getHeaderBottom(){'
			. 'var sels=["#header",".header-wrapper","header.header","header"];'
			. 'var b=0;'
			. 'for(var i=0;i<sels.length;i++){var el=document.querySelector(sels[i]);if(el){var r=el.getBoundingClientRect();if(r.height>40&&r.bottom>b&&r.bottom<260)b=Math.ceil(r.bottom);}}'
			. 'var ab=document.getElementById("wpadminbar");if(ab){var ar=ab.getBoundingClientRect();if(ar.bottom>b)b=Math.ceil(ar.bottom);}'
			. 'return b||0;'
			. '}'
			. 'function setExpanded(wrap,on){'
			. 'if(!wrap)return;'
			. 'if(on){'
			. 'var topPx=getHeaderBottom();'
			. 'wrap.style.setProperty("top",topPx+"px","important");'
			. 'wrap.style.setProperty("height","calc(100vh - "+topPx+"px)","important");'
			. 'wrap.classList.add("sc-vrv-expanded");'
			. 'document.documentElement.style.overflow="hidden";'
			. 'document.body.style.overflow="hidden";'
			. 'activeWrap=wrap;'
			. '}else{'
			. 'wrap.classList.remove("sc-vrv-expanded");'
			. 'wrap.style.removeProperty("top");'
			. 'wrap.style.removeProperty("height");'
			. 'document.documentElement.style.overflow="";'
			. 'document.body.style.overflow="";'
			. 'if(activeWrap===wrap)activeWrap=null;'
			. '}'
			. '}'
			. 'window.addEventListener("message",function(ev){'
			. 'if(ev.origin!==location.origin||!ev.data||ev.data.type!=="SC_VRV_EXPAND")return;'
			. 'var frames=document.querySelectorAll(".sc-vrv-frame");'
			. 'for(var i=0;i<frames.length;i++){if(frames[i].contentWindow===ev.source){setExpanded(frames[i].closest(".sc-vrv-embed"),Boolean(ev.data.expanded));break;}}'
			. '});'
			. 'window.addEventListener("keydown",function(ev){'
			. 'if(ev.key==="Escape"&&activeWrap){'
			. 'var f=activeWrap.querySelector(".sc-vrv-frame");'
			. 'setExpanded(activeWrap,false);'
			. 'if(f&&f.contentWindow)try{f.contentWindow.postMessage({type:"SC_VRV_EXPAND_STATE",expanded:false},location.origin);}catch(e){}'
			. '}'
			. '});'
			. 'window.addEventListener("resize",function(){if(activeWrap)setExpanded(activeWrap,true);});'
			. '})();</script>';
	}

	$open = '';
	if ( '0' !== (string) $atts['open_link'] ) {
		$open = '<p class="sc-vrv-open"><a href="' . esc_url( $app_url ) . '" target="_blank" rel="noopener noreferrer">Mở toàn màn hình ↗</a></p>';
	}

	return $head_assets
		. '<div id="' . esc_attr( $wrap_id ) . '" class="sc-vrv-embed">'
		. '<iframe id="' . esc_attr( $frame_id ) . '" class="sc-vrv-frame" src="' . esc_url( $embed_url ) . '" title="' . esc_attr( $atts['title'] ) . '" data-height="' . esc_attr( $height ) . '" style="height:' . esc_attr( $height ) . ';min-height:' . esc_attr( $min_height ) . ';" allow="fullscreen; clipboard-write" allowfullscreen loading="eager"></iframe>'
		. $open
		. '<noscript>Vui lòng bật JavaScript để dùng phần mềm SC VRV Selection.</noscript>'
		. '</div>';
}
add_shortcode( 'sc_vrv', 'sc_vrv_shortcode' );
add_shortcode( 'siscom_vrv', 'sc_vrv_shortcode' );

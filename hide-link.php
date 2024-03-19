<?php
/*
Plugin Name: Hide Link
Description: Add links to your website that aren\&#039;t seen as links by Google bot and other SEO bots
Author: Jose Mortellaro
Author URI: https://josemortellaro.com
Domain Path: /languages/
Version: 0.0.2
*/
/*  This program is free software; you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation; either version 2 of the License, or
(at your option) any later version.
This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
GNU General Public License for more details.
*/
defined( 'ABSPATH' ) || exit; // Exit if accessed directly

add_action( 'the_content',function( $content ){
  //Replace links with spans
  if( false !== stripos( $content,'#hide-this-link' ) && class_exists( 'DOMDocument' ) ){
    $dom = new DOMDocument();
    $dom->loadHTML( $content );
    $links = $dom->getElementsByTagName( 'a' );
    $replace_urls = array();
    for( $n=$links->length - 1;$n>=0;--$n ){
		  $link = $links[$n];
      $url = $link->getAttribute( 'href' );
      if( false !== stripos( $url,'#hide-this-link') ){
		    $link->nodeValue = $link->textContent;
        $target = $link->getAttribute( 'target' );
        $download = $link->getAttribute( 'download' );
        $classes = $link->getAttribute( 'class' );
		    $style = $link->getAttribute( 'style' );
		    $id = $link->getAttribute( 'id' );
        $classes = $classes ? explode( ' ',$classes ) : array();
        $classes[] = 'eos-hl';
        $classes = implode( ' ',$classes );
        $span = $link->ownerDocument->createElement( 'span',$link->textContent );
    		$span->setAttribute( 'class',$classes );
    		if( $style ) $span->setAttribute( 'style',$style );
    		if( $id ) $span->setAttribute( 'id',$id );
        if( !$download ){
          $script = $target ? "window.open('".str_replace( '#hide-this-link','',esc_js( esc_url( $url ) ) ).'\'),\''.esc_js( esc_attr( $target ) ).'\'' : "location.href='".str_replace( '#hide-this-link','',esc_js( esc_url( $url ) ) ).'\'';
        }
        else{
          $script = "var hl_a = document.createElement('a');hl_a.id='hl_a-download-link';hl_a.href='".esc_js( esc_url( $url ) )."';hl_a.download = '".esc_attr( $download )."';document.body.appendChild(hl_a);hl_a.click();document.getElementById('hl_a-download-link').remove();";
        }
        $span->setAttribute( 'onclick',$script );
    		$link->parentNode->replaceChild( $span,$link );
      }
    }
	   $content = $dom->saveHTML();
  }
  return $content;
} );

add_action( 'wp_footer',function(){
  //Add inline style
  ?>
  <style id="hide-links-css">.eos-hl{cursor:pointer}</style>
	<script id="hide-links-js">
		function eos_hl_set_colors(){
			var hl_style = document.getElementById('hide-links-css'), a = document.createElement("a");
			a.style.display = 'hidden';
			document.body.appendChild(a);
			col = window.getComputedStyle(a,null).getPropertyValue("color");
			if(col && '' !== col){
				hl_style.innerHTML = hl_style.innerHTML.replace('{cursor:pointer}','{cursor:pointer;color:' + col);
			}
			a.remove();
		}
		eos_hl_set_colors();
		document.getElementById('hide-links-js').remove();
	</script>
  <?php
} );

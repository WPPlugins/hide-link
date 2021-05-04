<?php
/*
Plugin Name: Hide Link
Description: Add links to your website that aren\&#039;t seen as links by Google bot and other SEO bots
Author: Jose Mortellaro
Author URI: https://josemortellaro.com
Domain Path: /languages/
Version: 0.0.1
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
  if( false !== stripos( $content,'#hide-this-link' ) && class_exists( 'DOMDocument' ) ){
    $dom = new DOMDocument();
    $dom->loadHTML( $content );
    $links = $dom->getElementsByTagName( 'a' );
    $replace_urls = array();
    foreach( $links as $link ){
      $url = $link->getAttribute( 'href' );
      if( false !== stripos( $url,'#hide-this-link') ){
        $replace_urls[] = $url;
      }
    }
    if( !empty( $replace_urls ) ){
      foreach( $replace_urls as $url ){
        $content = str_replace( $url,'javascript:void(0)" onclick="location.href=\''.str_replace( '#hide-this-link','',esc_url( $url ) ).'\'',$content );
      }
    }
  }
  return $content;
} );

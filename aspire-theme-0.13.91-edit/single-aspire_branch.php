<?php
/** No individual branch detail pages: send direct legacy URLs to the card directory. @package Aspire_Lab */
declare( strict_types=1 );
if ( ! defined( 'ABSPATH' ) ) { exit; }
$directory = aspire_lab_page_url( 'collection-centres' );
if ( '' === $directory ) { $directory = (string) get_post_type_archive_link( Aspire_Lab_Core_Bridge::BRANCH_POST_TYPE ); }
if ( '' === $directory ) { $directory = home_url( '/branches/' ); }
wp_safe_redirect( $directory, 302 );
exit;

<?php
/**
 * www → non-www 영구 이동(301).
 *
 * 서버 설정(.htaccess)은 이 저장소(테마 폴더)에 없어서 테마 코드로 처리합니다.
 * 운영 도메인(수원성범죄전문변호사.kr)에서만 동작하고, 로컬·테스트 도메인에는 영향이 없습니다.
 *
 * @package Della_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function della_theme_redirect_www_to_non_www() {
	$host = isset( $_SERVER['HTTP_HOST'] ) ? strtolower( preg_replace( '/:\d+$/', '', wp_unslash( $_SERVER['HTTP_HOST'] ) ) ) : '';
	if ( 0 !== strpos( $host, 'www.' ) ) {
		return;
	}
	$bare = substr( $host, 4 );
	if ( ! in_array( $bare, array( 'xn--z92bxy2dq4n5saj7bv7qqocm5bd62e.kr', '수원성범죄전문변호사.kr' ), true ) ) {
		return;
	}
	$uri = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '/';
	if ( '' === $uri || '/' !== $uri[0] ) {
		$uri = '/';
	}
	wp_redirect( 'https://' . $bare . $uri, 301 ); // phpcs:ignore WordPress.Security.SafeRedirect.wp_redirect_wp_redirect -- 고정 도메인만 허용.
	exit;
}
add_action( 'init', 'della_theme_redirect_www_to_non_www', 0 );

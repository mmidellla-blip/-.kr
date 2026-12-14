<?php
/**
 * IndexNow 소유 확인 키 파일(/<키>.txt) 응답.
 *
 * 운영실이 네이버·빙에 색인 신청(IndexNow)을 보낼 때 사이트 루트의 <키>.txt 에 키가 있어야 합니다.
 * 이 키는 공개되는 값입니다(다른 동주 사이트들도 같은 키 파일을 루트에 둠). 웹 루트에 같은 이름의 실제 파일이 있으면
 * 웹서버가 먼저 응답하므로 이 코드는 실행되지 않습니다.
 *
 * @package Della_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const DELLA_THEME_INDEXNOW_KEY = 'a3dfaff7167759283dc0af4dd3342fc0';

function della_theme_serve_indexnow_key() {
	$path = isset( $_SERVER['REQUEST_URI'] ) ? wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH ) : '';
	if ( '/' . DELLA_THEME_INDEXNOW_KEY . '.txt' !== $path ) {
		return;
	}
	if ( ! in_array( $_SERVER['REQUEST_METHOD'] ?? 'GET', array( 'GET', 'HEAD' ), true ) ) {
		return;
	}

	status_header( 200 );
	header( 'Content-Type: text/plain; charset=UTF-8' );
	header( 'Cache-Control: public, max-age=3600' );
	header( 'X-Content-Type-Options: nosniff' );

	if ( 'HEAD' !== ( $_SERVER['REQUEST_METHOD'] ?? 'GET' ) ) {
		echo DELLA_THEME_INDEXNOW_KEY . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- plain text.
	}
	exit;
}
add_action( 'init', 'della_theme_serve_indexnow_key', 0 );

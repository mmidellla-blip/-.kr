<?php
/**
 * 두 번 발행된 글(4238, 주소 끝 -2) → 남긴 글(4231) 영구 이동(301).
 *
 * 4238이 발행 상태여도, 임시글이어도 동작합니다. 4231이 발행 상태가 아니면 보내지 않습니다.
 *
 * @package Della_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function della_theme_redirect_duplicate_post() {
	$uri  = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- 고정 문자열과 비교하고, 뒤의 ?값은 wp_safe_redirect가 거른다.
	$path = rawurldecode( (string) wp_parse_url( $uri, PHP_URL_PATH ) );
	if ( '/직장내-몰카-촬영-관련-판례-합의된-촬영이었지만-2' !== untrailingslashit( $path ) || 'publish' !== get_post_status( 4231 ) ) {
		return;
	}
	// utm 같은 ?값은 이어 준다. p=4238처럼 글을 고르는 워드프레스 값은 되돌아와 돌 수 있어 뺀다.
	$query = (string) wp_parse_url( remove_query_arg( $GLOBALS['wp']->public_query_vars, $uri ), PHP_URL_QUERY );
	// 캐시에 남으면 ?값이 떨어지고, 301을 되돌려도 계속 이동한다.
	do_action( 'litespeed_control_set_nocache', 'della 301' );
	wp_safe_redirect( get_permalink( 4231 ) . ( '' !== $query ? '?' . $query : '' ), 301 );
	exit;
}
add_action( 'template_redirect', 'della_theme_redirect_duplicate_post', 1 );

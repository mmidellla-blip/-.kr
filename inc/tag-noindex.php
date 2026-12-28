<?php
/**
 * 태그 쪽은 검색에 올리지 않고(noindex, follow) 사이트맵에서도 뺍니다. 분류 쪽은 그대로 둡니다.
 *
 * @package Della_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// 로봇 표시는 header.php에서 한 번만 낸다.
add_filter( 'della_theme_robots_content', function ( $content ) {
	return is_tag() && ! is_search() ? 'noindex, follow' : $content;
} );

// AIOSEO는 값이 비면 로봇 표시를 내지 않는다.
add_filter( 'aioseo_robots_meta', function ( $attributes ) {
	return is_tag() && ! is_search() && della_theme_should_run_seo() ? array() : $attributes;
} );

// indexName은 사이트맵을 만드는 요청에만 있다. 사이트맵 색인에서 빠지고 post_tag-sitemap.xml은 404가 된다.
add_filter( 'aioseo_public_taxonomies', function ( $taxonomies, $names_only = false ) {
	if ( ! $names_only || is_admin() || ! function_exists( 'aioseo' ) || empty( aioseo()->sitemap->indexName ) ) {
		return $taxonomies;
	}
	return array_values( array_diff( $taxonomies, array( 'post_tag' ) ) );
}, 20, 2 );

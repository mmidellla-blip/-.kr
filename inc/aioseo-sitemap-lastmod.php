<?php
/**
 * 분류·태그 사이트맵의 수정일(lastmod)을 실제 글 수정일로 바꿉니다.
 *
 * AIOSEO 5.0.x는 하위 분류가 없는 분류·태그의 수정일을 1970-01-01로 내보냅니다.
 *
 * @package Della_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * @param array<string, mixed> $entry    사이트맵 항목.
 * @param int                  $term_id  분류·태그 번호.
 * @param string               $taxonomy 분류 체계 이름.
 * @return array<string, mixed>
 */
function della_theme_sitemap_term_lastmod( $entry, $term_id, $taxonomy ) {
	if ( ! in_array( $taxonomy, array( 'category', 'post_tag' ), true ) ) {
		return $entry;
	}
	$ids = get_posts( array(
		'post_type'              => 'post',
		'post_status'            => 'publish',
		'posts_per_page'         => 1,
		'orderby'                => 'modified',
		'order'                  => 'DESC',
		'fields'                 => 'ids',
		'update_post_meta_cache' => false,
		'update_post_term_cache' => false,
		// 하위 분류의 글도 포함(tax_query 기본값).
		'tax_query'              => array( array( 'taxonomy' => $taxonomy, 'terms' => (int) $term_id ) ), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
	) );
	$date = $ids ? get_post_modified_time( 'c', true, $ids[0] ) : '';
	if ( $date ) {
		$entry['lastmod'] = $date;
	} else {
		unset( $entry['lastmod'] );
	}
	return $entry;
}
add_filter( 'aioseo_sitemap_term', 'della_theme_sitemap_term_lastmod', 10, 3 );

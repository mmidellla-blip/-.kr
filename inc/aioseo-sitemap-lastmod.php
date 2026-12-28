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
	static $latest = array();
	if ( ! isset( $latest[ $taxonomy ] ) ) {
		global $wpdb;
		$latest[ $taxonomy ] = array_column( (array) $wpdb->get_results( $wpdb->prepare( // phpcs:ignore WordPress.DB.DirectDatabaseQuery -- 분류마다 묻지 않고 한 번에 가져온다.
			"SELECT tt.term_id, MAX(p.post_modified_gmt) AS latest
			FROM {$wpdb->term_taxonomy} tt
			INNER JOIN {$wpdb->term_relationships} tr ON tr.term_taxonomy_id = tt.term_taxonomy_id
			INNER JOIN {$wpdb->posts} p ON p.ID = tr.object_id
			WHERE tt.taxonomy = %s AND p.post_type = 'post' AND p.post_status = 'publish'
			GROUP BY tt.term_id",
			$taxonomy
		), ARRAY_A ), 'latest', 'term_id' );
	}
	// 하위 분류의 글도 포함.
	$ids   = array_merge( array( (int) $term_id ), (array) get_term_children( (int) $term_id, $taxonomy ) );
	$dates = array_intersect_key( $latest[ $taxonomy ], array_flip( $ids ) );
	$date  = $dates ? str_replace( ' ', 'T', max( $dates ) ) . '+00:00' : '';
	if ( $date ) {
		$entry['lastmod'] = $date;
	} else {
		unset( $entry['lastmod'] );
	}
	return $entry;
}
add_filter( 'aioseo_sitemap_term', 'della_theme_sitemap_term_lastmod', 10, 3 );

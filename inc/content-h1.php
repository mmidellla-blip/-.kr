<?php
/**
 * 글 본문의 제목 단계를 글 제목(H1) 아래로 맞춰 내보냅니다. 저장된 글은 그대로입니다.
 *
 * @package Della_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 본문 제목을 놓인 깊이대로 H2부터 다시 매긴다. H1 → H2, 그 아래 H2 → H3, 그 아래 H3 → H4.
 * 단계가 바뀐 제목에는 원래 크기와 간격을 지키는 클래스(common.css의 della-was-h1~h4)를 더한다.
 * 주석, 스크립트, 코드 상자, 다른 태그의 속성 안에 있는 글자는 통째로 건너뛴다.
 */
function della_theme_nest_headings( $html ) {
	$attrs   = '(?:"[^"]*"|\'[^\']*\'|[^\'">])*+';
	$parents = array();
	$level   = 0;
	$out     = preg_replace_callback(
		'~<!--.*?-->|<(script|style|pre|code|textarea)\b' . $attrs . '>.*?</\1\s*>|<h(?<open>[1-6])(?=[\s/>])(?<attrs>' . $attrs . ')>|</h(?<close>[1-6])\s*>|</?[a-z]' . $attrs . '>~is',
		function ( $m ) use ( &$parents, &$level ) {
			if ( ! empty( $m['close'] ) ) {
				return $level ? '</h' . $level . '>' : $m[0];
			}
			if ( empty( $m['open'] ) ) {
				return $m[0];
			}
			$was = (int) $m['open'];
			while ( $parents && end( $parents ) >= $was ) {
				array_pop( $parents );
			}
			$parents[] = $was;
			$level     = min( 6, count( $parents ) + 1 );
			if ( $level === $was ) {
				return $m[0];
			}
			$attrs = preg_replace( '~(\sclass\s*=\s*["\'])~i', '$1della-was-h' . $was . ' ', $m['attrs'], 1, $has_class );
			return '<h' . $level . ( $has_class ? $attrs : ' class="della-was-h' . $was . '"' . $m['attrs'] ) . '>';
		},
		$html
	);
	return is_string( $out ) ? $out : $html;
}

// FAQ 구조화 데이터(100000)가 원래 제목 단계를 읽은 뒤에 바꾼다. 5068은 그대로 두기로 한 글이다.
add_filter( 'the_content', function ( $content ) {
	if ( ! is_string( $content ) || false === stripos( $content, '<h1' ) || ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() || 5068 === get_the_ID() ) {
		return $content;
	}
	return della_theme_nest_headings( $content );
}, 100001 );

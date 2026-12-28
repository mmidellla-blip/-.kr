<?php
/**
 * 글 제목 뒤에 사무실 이름을 붙이고, 목차가 섞인 설명문을 바꿉니다. 분류 쪽은 건드리지 않습니다.
 *
 * @package Della_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// 필터가 한 제목에 여러 번 걸려도 이름은 한 번만 붙는다.
add_filter( 'aioseo_title', function ( $title ) {
	if ( ! is_string( $title ) || '' === trim( $title ) || ! is_singular() || ! della_theme_should_run_seo() || false !== strpos( $title, '동주' ) ) {
		return $title;
	}
	return $title . ' | 법무법인 동주';
} );

// 글에 있는 내용만 쓴다. 관리자가 설명문을 고쳐 "목차"로 시작하지 않게 되면 고친 것이 나온다.
add_filter( 'aioseo_description', function ( $description ) {
	if ( ! is_string( $description ) || ! is_single() || ! della_theme_should_run_seo() || 0 !== strpos( ltrim( $description ), '목차' ) ) {
		return $description;
	}
	$leaked = '촬영에 합의한 영상이라도 관계가 나빠진 뒤 메신저로 제3자에게 보내면 유포로 처벌될 수 있습니다. 직장 동료 사이의 사건에서 법원이 촬영 동의와 유포 동의를 나누어 판단한 이유와 핵심 쟁점을 정리했습니다.';
	$fixed  = array(
		4231 => $leaked,
		4238 => $leaked,
		5204 => '공무원이 성매매 혐의로 경찰조사를 받을 때 알아 둘 내용입니다. 소속 기관에 가는 수사 개시 통보, 피의자 신문조서가 만들어지는 과정, 사실대로 진술하는 방법, 서명 전 조서 확인, 형사처벌과 별도로 진행되는 징계를 정리했습니다.',
		5252 => '공무원성매매 사건이 공소청으로 송치된 뒤 검사가 살펴보는 기준을 설명합니다. 혐의를 다툴 때 내는 의견서, 인정할 때 준비하는 양형 자료, 기소유예를 받아도 따로 진행될 수 있는 징계까지 정리했습니다.',
		5256 => '공무원이 성매매 혐의로 정식 재판(구공판)에 넘겨진 뒤의 절차를 설명합니다. 직위해제와 당연퇴직 기준, 증거기록을 분석해 다투는 방법, 혐의를 인정할 때 준비할 양형 자료를 나누어 정리했습니다.',
		5264 => '공무원성매매의 법정형과 양형기준을 정리했습니다. 성인 사이의 성매매와 아동·청소년의 성을 사는 행위가 어떻게 다른지, 벌금형과 징역형이 당연퇴직과 징계에 어떤 영향을 주는지 표로 비교합니다.',
	);
	return $fixed[ get_queried_object_id() ] ?? $description;
} );

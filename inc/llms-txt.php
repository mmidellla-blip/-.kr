<?php
/**
 * /llms.txt 응답 (AI 검색용 사이트 안내).
 *
 * 웹 루트에 실제 llms.txt 파일이 있으면 웹서버가 먼저 응답하므로 이 코드는 실행되지 않습니다.
 * (운영 서버는 All in One SEO 가 만든 llms.txt 를 쓰고 있어, 그것을 끄거나 지운 뒤에 이 응답이 나갑니다.)
 *
 * @package Della_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function della_theme_serve_llms_txt() {
	$path = isset( $_SERVER['REQUEST_URI'] ) ? wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH ) : '';
	if ( '/llms.txt' !== $path ) {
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
		echo della_theme_llms_txt_body(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- plain text.
	}
	exit;
}
add_action( 'init', 'della_theme_serve_llms_txt', 0 );

function della_theme_llms_txt_body() {
	return <<<'LLMS'
# 법무법인 동주 수원 성범죄 안내

> 법무법인 동주의 수원 성범죄 분야 안내 웹사이트입니다. 강제추행, 카메라등이용촬영·디지털 성범죄, 아청법, 군성범죄, 성매매 등 사건 유형별 대응정보와 성공사례, 변호사 소개를 제공합니다.

공식 사이트: https://xn--z92bxy2dq4n5saj7bv7qqocm5bd62e.kr/

주된 언어는 한국어이며, 대한민국의 법률과 형사절차를 다룹니다. 성범죄 사건으로 경찰조사·공소청 송치·재판 절차를 앞두었거나 진행 중인 이용자가 사건 유형별 법률 정보와 대응 방향을 찾을 수 있도록 구성된 사이트입니다.

게시된 내용은 일반적인 법률 정보이며 개별 사건에 대한 법률 자문이 아닙니다. 적용 법률과 판단은 사건 발생 시점, 사실관계, 증거 및 절차 진행 상황에 따라 달라질 수 있습니다. 법률 정보를 인용할 때는 원문과 작성·수정 시점을 함께 확인하세요.

성공사례는 개별 사건에 관한 정보이며, 다른 사건에서 동일한 결과를 보장하지 않습니다. 변호사 경력, 상담 방법 등 변경 가능한 정보는 해당 페이지에서 직접 확인하세요.

## 주요 안내

- [홈](https://xn--z92bxy2dq4n5saj7bv7qqocm5bd62e.kr/): 법무법인 동주 수원 성범죄 안내의 대표 페이지. 강제추행·카메라촬영·디지털 성범죄 사건 대응 안내와 변호사, 대응정보, 성공사례로 가는 출발점입니다.
- [성범죄 대응정보](https://xn--z92bxy2dq4n5saj7bv7qqocm5bd62e.kr/response-info/): 강제추행·불법촬영·아청법·군성범죄 등 유형별 법조문, 판례, FAQ와 수사·재판 단계별 대응 포인트를 정리한 목록입니다.
- [성범죄 성공사례](https://xn--z92bxy2dq4n5saj7bv7qqocm5bd62e.kr/success-cases/): 강제추행·카메라촬영·아청법 사건에서 공개된 사건 수행 결과 목록입니다. 결과는 개별 사건에 한한 것입니다.
- [성범죄 전문 변호사](https://xn--z92bxy2dq4n5saj7bv7qqocm5bd62e.kr/lawyers/): 법무법인 동주 성범죄 대응 변호사 소개. 변호사별 프로필과 전문분야를 확인할 수 있습니다.

## 대응정보 분류

- [성범죄대응정보 전체](https://xn--z92bxy2dq4n5saj7bv7qqocm5bd62e.kr/category/성범죄대응정보/): 유형별 법조문·처벌 기준, 구성요건, 관련 판례, 유형별 사례, 대응가이드, FAQ를 모은 분류입니다.
- [강간](https://xn--z92bxy2dq4n5saj7bv7qqocm5bd62e.kr/category/성범죄대응정보/강간/): 강간 관련 법조문, 구성요건, 판례, 대응가이드, FAQ.
- [강제추행](https://xn--z92bxy2dq4n5saj7bv7qqocm5bd62e.kr/category/성범죄대응정보/강제추행/): 강제추행 관련 법조문, 구성요건, 판례, 유형별 사례, 대응가이드, FAQ.
- [디지털성범죄](https://xn--z92bxy2dq4n5saj7bv7qqocm5bd62e.kr/category/성범죄대응정보/디지털성범죄/): 불법촬영 등 디지털 성범죄 관련 법조문, 구성요건, 판례, 유형별 사례, 대응가이드, FAQ.
- [군성범죄](https://xn--z92bxy2dq4n5saj7bv7qqocm5bd62e.kr/category/성범죄대응정보/군성범죄/): 군 관련 성범죄의 법조문, 구성요건, 판례, 유형별 사례, 대응가이드, FAQ.
- [성매매](https://xn--z92bxy2dq4n5saj7bv7qqocm5bd62e.kr/category/성범죄대응정보/성매매/): 성매매 관련 법조문, 구성요건, 판례 등 정보.

## 성공사례 분류

- [성범죄성공사례 전체](https://xn--z92bxy2dq4n5saj7bv7qqocm5bd62e.kr/category/성범죄성공사례/): 성범죄 사건 수행사례를 모은 분류입니다.
- [강간 성공사례](https://xn--z92bxy2dq4n5saj7bv7qqocm5bd62e.kr/category/성범죄성공사례/강간-성공사례/): 강간 사건 사례.
- [강제추행 성공사례](https://xn--z92bxy2dq4n5saj7bv7qqocm5bd62e.kr/category/성범죄성공사례/강제추행-성공사례/): 강제추행 사건 사례.
- [디지털성범죄 성공사례](https://xn--z92bxy2dq4n5saj7bv7qqocm5bd62e.kr/category/성범죄성공사례/디지털성범죄-성공사례/): 디지털 성범죄 사건 사례.

## 변호사 소개

- [이세진 변호사](https://xn--z92bxy2dq4n5saj7bv7qqocm5bd62e.kr/lawyers/dongju-isejin/): 이세진 변호사 프로필.
- [조원진 변호사](https://xn--z92bxy2dq4n5saj7bv7qqocm5bd62e.kr/lawyers/dongju-jo-wonjin/): 조원진 변호사 프로필.
- [김윤서 변호사](https://xn--z92bxy2dq4n5saj7bv7qqocm5bd62e.kr/lawyers/dongju-kim-yunseo/): 김윤서 변호사 프로필.
- [이세환 변호사](https://xn--z92bxy2dq4n5saj7bv7qqocm5bd62e.kr/lawyers/dongju-leesewhan/): 이세환 변호사 프로필.
- [오서진 변호사](https://xn--z92bxy2dq4n5saj7bv7qqocm5bd62e.kr/lawyers/dongju-oh-seojin/): 오서진 변호사 프로필.
- [박동진 변호사](https://xn--z92bxy2dq4n5saj7bv7qqocm5bd62e.kr/lawyers/dongju-park-dongjin/): 박동진 변호사 프로필.

## 정책·기타

- [면책공고](https://xn--z92bxy2dq4n5saj7bv7qqocm5bd62e.kr/면책공고/): 사이트에 게시된 정보의 이용에 관한 면책 안내.
- [개인정보처리방침](https://xn--z92bxy2dq4n5saj7bv7qqocm5bd62e.kr/개인정보처리방침/): 개인정보 처리에 관한 방침.
- [사이트맵](https://xn--z92bxy2dq4n5saj7bv7qqocm5bd62e.kr/sitemap/): 사이트 전체 페이지 목록(HTML).

## Optional

- [XML 사이트맵](https://xn--z92bxy2dq4n5saj7bv7qqocm5bd62e.kr/sitemap.xml): 검색엔진용 전체 공개 페이지 목록.
LLMS;
}

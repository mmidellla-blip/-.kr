<?php
/**
 * 글의 검색용 제목 끝을 사무실 이름으로 줄이고, 목차가 섞인 설명문을 본문 첫 설명으로 바꿉니다.
 * 화면의 글 제목, 분류, 태그, 고정 쪽, 글 5068은 건드리지 않습니다.
 *
 * @package Della_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 제목 끝에 붙은 광고용 이름만 떼고 " | 법무법인 동주"를 붙인다. 아는 모양이 아니면 그대로 둔다.
 */
function della_theme_short_title( $title ) {
	$topic = '(?:강제추행·카메라촬영|카메라촬영|성폭행(?:\s?사건)?|성매매|미성년자\s?성매매|(?:미성년자\s?|디지털\s?)?성범죄)';
	$head  = preg_replace( '/\s*[|｜]\s*법무법인 동주\s*$/u', '', $title );
	$head  = preg_replace( '/\s*\|\s*' . $topic . '\s?(?:대응|전문)?\s?변호사(?:\s상담?)?\s*$/u', '', $head );
	$head  = preg_replace( '/[\s|]+수원\s?(?:미성년자\s?|디지털\s?)?성범죄\s?(?:전문)?\s?변호사\s*$/u', '', $head );
	if ( ! is_string( $head ) || '' === trim( $head ) || false !== strpos( $head, '동주' ) ) {
		return $title;
	}
	return trim( $head ) . ' | 법무법인 동주';
}

/**
 * 본문에서 목차 상자, 소제목, 목록, 표를 빼고 첫 설명을 문장 끝까지 80~160자로 만든다. 알맞은 문장이 없으면 빈 값.
 */
function della_theme_intro_description( $content ) {
	$html = preg_replace( '#<!--.*?-->|<(script|style)\b.*?</\1>#su', ' ', strip_shortcodes( $content ) );
	if ( ! is_string( $html ) || ! preg_match_all( '#<(h[1-6]|p|ul|ol|table|blockquote|pre)\b[^>]*>(.*?)</\1>|<hr\b#su', $html, $blocks, PREG_SET_ORDER ) ) {
		return '';
	}
	$end    = '[다요죠까][.?!][”"’\']?';
	// 광고로 읽히거나 피해자를 의뢰인으로 부르는 문장은 쓰지 않는다.
	$banned = '/24시간|무료|결과를? 보장|보장(?:해|합)|승소|100%|최고의|최선|국선|의뢰인|상담|저희|고소를 원|고소하려|피해를 (?:입으|당하)|접근금지|불송치/u';
	$text   = '';
	$short  = ''; // 80자를 못 채운 글에 쓸 첫 55자 이상(없으면 45자 이상) 문장.
	$carry  = ''; // 문단이 문장 중간에서 끝나면 다음 문단과 잇는다.
	$in_toc = false;
	$broken = false; // 끝나지 않은 문장 뒤에 목록이 오면 그다음 문장("등이 …")도 버린다.
	foreach ( $blocks as $block ) {
		$tag  = $block[1] ?? 'hr';
		$line = html_entity_decode( wp_strip_all_tags( preg_replace( '/<br\s*\/?>/i', ' ', str_replace( '**', '', $block[2] ?? '' ) ) ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
		$line = trim( preg_replace( '/[\s\x{200B}\x{FE0F}\x{1F300}-\x{1FAFF}]+/u', ' ', $line ) );
		if ( '목차' === $line || 'hr' === $tag || 'h' === $tag[0] ) {
			$in_toc = '목차' === $line;
			$carry  = '';
			$broken = false;
			continue;
		}
		if ( 'p' !== $tag ) {
			$broken = '' !== $carry;
			$carry  = '';
			continue;
		}
		if ( $in_toc || '' === $line ) {
			continue;
		}
		$parts = preg_split( '/(?<=[다요죠까][.?!])(?=[\s가-힣“‘])|(?<=[다요죠까][.?!][”"’\'])\s+/u', trim( $carry . ' ' . $line ) );
		$carry = '';
		foreach ( $parts as $sentence ) {
			$sentence = trim( $sentence );
			if ( ! preg_match( "/$end$/u", $sentence ) ) {
				// 조사나 쉼표, 쌍점으로 끝나면 이어지는 문장이고, 아니면 작은 제목이다.
				$carry = preg_match( '/(?:[은는이가을를의에서며고만면나로도와과여해,:]|이후|특히|결과|또는|경우|즉)$/u', $sentence ) && ! preg_match( '/^[■▣▶※①-⑳\d]/u', $sentence ) ? $sentence : '';
				continue;
			}
			if ( $broken ) {
				$broken = false;
				continue;
			}
			$usable = preg_match( '/(?:니다|[요죠까])[.?!][”"’\']?$/u', $sentence ) // 법조문은 "…한다."로 끝난다.
				&& ! preg_match( '/^(?:[■▣▶※①-⑳]|\d+\.|(?:등|모두|으로|로|는|은|를|을|가|와|과|및|또는|에|에서|이며|라는|라고|같은|중|까지|이라|의|이 (?:모두|동시에?|함께|모든|네|세|두|요소|기준|결합된|인정된다면|종합적으로|존재하는))\s|이 요소들|위 (?:표|네|세|두)|등[이을의은으과])|\s(?:까지|를|을|은|는|가|으로|에서)\s|:|✔|다음|아래|(?:가지|이것|이유)입니다|이렇게 생각|앞서 본|유일한 목표|아청법미성년자|[\p{Devanagari}\p{Cyrillic}\p{Arabic}\p{Thai}]/u', $sentence )
				&& mb_strlen( $sentence ) >= ( '' === $text ? 28 : 16 ) // 앞말 없이 끊긴 짧은 문장은 뜻이 통하지 않는다.
				&& ! preg_match( $banned, $sentence )
				&& ! ( '' === $text && preg_match( '/^(?:하지만|그러나|그런데|그래서|그리고|따라서|또한|또|특히|즉|이때|이는|이로|이처럼|이런|이러한|이와 같은|이 중|이 과정|이 유형은 앞서|이후|이렇게|이 경우|이 조문|이 조항|이 규정|이 말|이 점|반면|반대로|다만|결국|여기서|여기에|그 |그렇|왜냐|예를 들어|물론|때문|등)/u', $sentence ) );
			foreach ( array( '()', '「」', '“”', '‘’', '『』' ) as $pair ) {
				$usable = $usable && mb_substr_count( $sentence, mb_substr( $pair, 0, 1 ) ) === mb_substr_count( $sentence, mb_substr( $pair, 1, 1 ) );
			}
			$next = trim( $text . ' ' . $sentence );
			if ( $usable && mb_strlen( $next ) <= 160 ) {
				$text = $next;
				if ( mb_strlen( $text ) < 110 ) {
					continue;
				}
			}
			if ( mb_strlen( $text ) >= 80 ) {
				break 2;
			}
			$short = mb_strlen( $text ) >= 55 && mb_strlen( $short ) < 55 || mb_strlen( $text ) >= 45 && '' === $short ? $text : $short;
			$text  = '';
		}
	}
	return mb_strlen( $text ) >= 80 ? $text : $short;
}

// 필터는 한 쪽에서 여러 번 불리지만 제목은 두 번 줄여도 같고, 설명문은 글마다 한 번만 계산한다.
add_filter( 'aioseo_title', function ( $title ) {
	if ( ! is_string( $title ) || ! is_singular( 'post' ) || 5068 === get_queried_object_id() || ! della_theme_should_run_seo() ) {
		return $title;
	}
	return della_theme_short_title( $title );
} );

add_filter( 'aioseo_description', function ( $description ) {
	static $made = array();
	$id = get_queried_object_id();
	// 관리자가 설명문을 고쳐 "목차"라는 낱말이 없어지면 고친 것이 나온다.
	if ( ! is_string( $description ) || ! is_singular( 'post' ) || 5068 === $id || ! della_theme_should_run_seo() || ! preg_match( '/(?:^|\s)목차(?:\s|$)/u', $description ) ) {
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
	if ( ! isset( $made[ $id ] ) ) {
		$made[ $id ] = $fixed[ $id ] ?? della_theme_intro_description( (string) get_post_field( 'post_content', $id ) );
	}
	return '' !== $made[ $id ] ? $made[ $id ] : $description;
} );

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
		// 자동으로 고른 문장이 법 설명이나 말투에 맞지 않은 글.
		2430 => '대법원 94도630 판결은 강제추행죄에서 말하는 폭행을 지나치게 좁게 보지 않고, 상대방 의사에 반하는 유형력 행사 자체가 추행과 결합하면 강제추행이 성립할 수 있다는 기준을 세운 판례입니다. 그래서 지금도 강제추행 사건에서 “폭행이 약했다”는 주장을 검토할 때 자주 인용됩니다.',
		3542 => '기습추행은 상대방이 저항할 틈 없이 갑작스럽게 이루어진 신체 접촉이 강제추행으로 문제 되는 경우를 말합니다. 경찰조사 전에 고소장 정보공개청구로 신고된 일시, 장소, 접촉 부위를 확인하는 방법과 조사에서 진술할 때 주의할 점을 정리했습니다.',
		4002 => '직장내 스토킹에서 “호감”이라는 이유는 법적 판단 기준이 되지 않습니다. 같은 행동이라도 직장에서는 더 엄격하게 평가됩니다. 행위자의 의도보다 상대방의 수용 여부가 더 중요합니다.',
		4155 => '직장내 몰카 촬영 사건은 단순히 “촬영했냐 안 했냐”가 아니라 어떤 의도로, 어떤 방식으로 촬영했는지에 따라 결과가 완전히 달라집니다. 같은 촬영이라도 우연인지 고의인지에 따라 범죄 성립 여부 자체가 달라질 수 있습니다.',
		4456 => '법률적으로 ‘공소청 송치’란 경찰이 수사 결과에 혐의 인정 여부에 대한 의견을 붙여, 재판에 넘길지 결정할 권한이 있는 검사에게 사건 기록을 모두 넘겼음을 뜻합니다. 우리나라에서 피의자를 재판에 넘길 수 있는 권한(기소권)은 오직 검사만이 가지고 있습니다.',
		4606 => '형법상 ‘음주성추행’이라는 별도의 죄명은 없습니다. 재판에 넘겨진 피고인에게 판사가 형벌을 내릴 때는 대법원 양형위원회에서 정한 ‘양형기준’이라는 공통된 규칙을 따르게 됩니다.',
		4827 => '약물이 들어간 성범죄로 조사가 시작되면, 경찰은 가장 먼저 피해자의 피, 소변, 머리카락을 뽑아 국립과학수사연구원(국과수)에 정밀 검사를 맡깁니다. 요즘 과학수사는 몸에 아주 조금 남은 수면제나 마약 성분까지도 정확하게 찾아냅니다.',
		4906 => '실무에서 흔히 말하는 ‘미성년자장애인강간’은 독립된 죄명이 아니라, 신체적 또는 정신적 장애가 있는 미성년자를 대상으로 한 강간 행위를 의미하는 표현으로 사용됩니다. 미성년 여부는 사건 당시의 생년월일을 기준으로 판단하며, 연령에 따라 적용 법률과 법정형이 달라질 수 있습니다.',
		4910 => '미성년자장애인강간 사건에서는 여러 구성요건이 모두 입증되어야 합니다. 장애인은 단순히 장애 등록 여부만으로 판단되는 것이 아니라 실제로 성적 의사결정 능력에 어떠한 영향을 받았는지가 중요하게 검토됩니다.',
		4926 => '원나잇준강간이란 처음 만난 사람과 술을 마신 뒤, 상대방이 만취하여 정신을 잃은 상태를 이용해 성관계를 맺었을 때 성립하는 범죄입니다. 대한민국 형법 제299조는 폭행이나 협박이 없었더라도 피해자가 저항할 수 없는 상태였다면 강간죄와 똑같이 3년 이상의 유기징역으로 처벌하도록 규정하고 있습니다.',
		5028 => '술자리 이후 상대방이 정신을 잃은 상태에서 성관계가 이루어지면 보통 준강간죄가 적용됩니다. 성적 자기결정권이란 자신이 누구와 언제 성관계를 할지 스스로 결정할 권리를 말합니다.',
		5084 => '일반적으로 말하는 ‘미성년자장애인강제추행죄’는 하나의 독립된 죄명이 아닙니다. 단순히 신체 접촉이 있었다는 사실만으로 곧바로 추행이 되는 것은 아니며, 접촉 부위와 방법, 당시 상황, 행위자의 의도 등을 종합적으로 판단합니다.',
		5196 => '만약 두 사람이 랜덤 채팅 앱이나 성매매 알선 사이트에서 만났다면 연인 관계 주장은 거의 받아들여지지 않습니다. 반면, 평소 알고 지낸 사이였고 만남 이후에도 꾸준히 일상적인 대화를 나눈 기록이 있다면 대가성이 부정되어 무죄를 받을 가능성이 생깁니다.',
		5260 => '공무원이 성매매 혐의로 1심 재판에서 예상보다 무거운 판결을 받았다면, 그 결과에 불복하여 상급 법원에 다시 판단을 요청할 수 있습니다. 판결이 선고된 날로부터 정확히 7일 이내에 1심 법원에 항소장을 제출해야 합니다.',
		5286 => '주거침입강제추행은 쉽게 말해 타인의 주거 등에 침입한 사람이 그 안이나 그 기회에 강제추행까지 한 경우를 말합니다. 주거침입강제추행에서 먼저 확인할 부분은 피의자가 들어간 장소가 법적으로 보호되는 공간인지입니다.',
		5412 => '13세 미만 강간은 아동·청소년 보호를 위해 매우 엄격하게 규율되는 범죄입니다. 구성요건이란 특정 범죄가 성립하기 위해 법에서 정한 조건을 말합니다. 수사기관과 법원은 해당 사건이 이러한 조건을 모두 충족하는지를 검토하게 됩니다.',
		5416 => '13세미만강간 사건에서는 주로 연령, 간음행위의 존재, 행위자의 인식 여부, 증거의 신빙성 등이 중요한 판단 요소가 됩니다. 법률상 나이는 주민등록부, 가족관계등록부, 출생기록 등 객관적 자료를 통해 판단합니다.',
		5558 => '헌팅성추행 사건이 공소청으로 송치되면 검사가 경찰의 수사기록을 검토해 재판에 넘길지 판단합니다. 경찰 조서에 남은 문장이 CCTV, 대화 기록과 맞는지, 강제추행·공중밀집장소추행·준강제추행 중 어떤 죄명이 문제 되는지 확인해야 합니다.',
	);
	if ( ! isset( $made[ $id ] ) ) {
		$made[ $id ] = $fixed[ $id ] ?? della_theme_intro_description( (string) get_post_field( 'post_content', $id ) );
	}
	return '' !== $made[ $id ] ? $made[ $id ] : $description;
} );

/**
 * "쪽 이름 사이트 이름[ Page N]" 모양의 제목을 "쪽 이름[ N쪽] | 법무법인 동주"로 바꾼다. 그 모양이 아니면 그대로 둔다.
 */
function della_theme_list_title( $title, $site, $lawyer = '' ) {
	if ( '' === $site || ! preg_match( '/^(.+?)\s+' . preg_quote( $site, '/' ) . '(?:(?:\s|&nbsp;)+Page\s+(\d+))?$/us', trim( $title ), $m ) ) {
		return $title;
	}
	// 변호사 6명의 소개 쪽은 쪽 이름이 모두 같아 이름으로 나눈다.
	$name = '' !== $lawyer ? $lawyer . ' 변호사 프로필' : trim( $m[1] );
	return $name . ( empty( $m[2] ) ? '' : ' ' . $m[2] . '쪽' ) . ' | 법무법인 동주';
}

// 목록·분류·태그·검색·고정 쪽: AIOSEO가 쪽 이름 뒤에 구분자 없이 긴 사이트 이름을 붙인다. 글과 첫 화면은 건드리지 않는다.
add_filter( 'aioseo_title', function ( $title ) {
	if ( ! is_string( $title ) || is_singular( 'post' ) || is_front_page() || ! della_theme_should_run_seo() ) {
		return $title;
	}
	$slug   = get_query_var( 'lawyer_slug' );
	$lawyer = $slug && function_exists( 'della_theme_get_lawyer_by_slug' ) ? della_theme_get_lawyer_by_slug( $slug ) : null;
	return della_theme_list_title( $title, wp_specialchars_decode( (string) get_bloginfo( 'name' ), ENT_QUOTES ), is_array( $lawyer ) && ! empty( $lawyer['name'] ) ? (string) $lawyer['name'] : '' );
} );

<?php
/**
 * Header template - semantic HTML5
 *
 * @package Della_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
	<meta name="theme-color" content="#ffffff">
	<meta name="format-detection" content="telephone=yes">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php
	// LCP: 히어로 이미지 preload (상대경로로 출력 — 도메인 변경 시에도 동작)
	if ( is_front_page() ) {
		$della_ud = wp_upload_dir();
		if ( ! empty( $della_ud['baseurl'] ) ) {
			$upload_path = wp_parse_url( $della_ud['baseurl'], PHP_URL_PATH );
			$hero_url    = ( $upload_path ? rtrim( $upload_path, '/' ) : '' ) . '/2026/02/dongju-law-hero-banner.webp';
			echo '<link rel="preload" href="' . esc_attr( $hero_url ) . '" as="image" fetchpriority="high">' . "\n";
			$parsed = parse_url( $della_ud['baseurl'] );
			if ( ! empty( $parsed['scheme'] ) && ! empty( $parsed['host'] ) ) {
				echo '<link rel="preconnect" href="' . esc_attr( $parsed['scheme'] . '://' . $parsed['host'] ) . '">' . "\n";
			}
		}
	}
	?>
	<?php
	// AIOSEO는 쪽마다 내보내는 메타가 달라서, 실제 출력에 없는 것만 테마가 채운다.
	// 속성 순서·따옴표가 달라도 찾도록 태그로 읽는다.
	ob_start();
	wp_head();
	$della_head = (string) ob_get_clean();
	echo $della_head; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_head 출력 그대로.
	$della_has  = array();
	$della_tags = new WP_HTML_Tag_Processor( $della_head );
	while ( $della_tags->next_tag() ) {
		if ( 'META' === $della_tags->get_tag() && '' !== trim( (string) $della_tags->get_attribute( 'content' ) ) ) {
			$della_has[ strtolower( (string) $della_tags->get_attribute( 'name' ) ) ]     = true;
			$della_has[ strtolower( (string) $della_tags->get_attribute( 'property' ) ) ] = true;
		} elseif ( 'LINK' === $della_tags->get_tag() && 'canonical' === strtolower( trim( (string) $della_tags->get_attribute( 'rel' ) ) ) ) {
			$della_has['canonical'] = true;
		}
	}
	// 로봇 표시는 쪽마다 한 줄: wp_head(AIOSEO)가 이미 냈으면 테마는 내지 않는다. 테마가 noindex로 정한 쪽(태그)은 반드시 낸다.
	if ( function_exists( 'della_theme_should_run_seo' ) && della_theme_should_run_seo() && ! is_front_page() ) {
		$della_robots = function_exists( 'della_theme_robots_content' ) ? della_theme_robots_content() : 'index,follow,max-image-preview:large';
		if ( empty( $della_has['robots'] ) || false !== strpos( $della_robots, 'noindex' ) ) {
			echo '<meta name="robots" content="' . esc_attr( $della_robots ) . '" />' . "\n";
		}
	}
	if ( function_exists( 'della_theme_output_non_home_og_twitter_meta' ) ) {
		della_theme_output_non_home_og_twitter_meta( empty( $della_has['og:title'] ), empty( $della_has['twitter:title'] ) );
	}
	// Canonical: DELLA_CANONICAL_BASE_URL + REQUEST_URI 경로.
	if ( empty( $della_has['canonical'] ) && function_exists( 'della_theme_should_run_seo' ) && della_theme_should_run_seo() && function_exists( 'della_theme_get_canonical_url' ) ) {
		$canonical_url = della_theme_get_canonical_url();
		if ( $canonical_url ) {
			echo '<link rel="canonical" href="' . esc_url( $canonical_url ) . '">' . "\n";
		}
	}
	// 설명문이 없을 때만 테마가 1회 출력 (홈은 홈 전용 메타에서 처리하므로 제외)
	if ( empty( $della_has['description'] ) && ! is_front_page() && ( ! function_exists( 'della_theme_should_run_seo' ) || della_theme_should_run_seo() ) && function_exists( 'della_theme_get_fallback_description' ) ) {
		$della_desc = della_theme_get_fallback_description();
		if ( is_string( $della_desc ) && trim( $della_desc ) !== '' ) {
			echo '<meta name="description" content="' . esc_attr( trim( $della_desc ) ) . '" />' . "\n";
		}
	}
	?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php
// 맨 위/스크롤 body 클래스를 즉시 적용 (footer 전에 한 번 실행 → header-at-top CSS 적용)
if ( is_front_page() ) :
	?>
	<script>
	(function(){
		var d=document.body;
		if(!d) return;
		var on=window.scrollY<=50;
		d.classList.toggle('header-scrolled',!on);
		d.classList.toggle('header-at-top',on);
	})();
	</script>
	<?php
endif;
?>

<a class="skip-link screen-reader-text" href="#main-content"><?php esc_html_e( 'Skip to content', 'della-theme' ); ?></a>

<div id="page" class="site">

	<header id="masthead" class="site-header" role="banner">
		<div class="header-inner">
			<div class="site-branding">
				<?php if ( has_custom_logo() ) : ?>
					<div class="site-logo"><?php the_custom_logo(); ?></div>
				<?php endif; ?>
				<div class="site-brand-text">
					<p class="site-title">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
					</p>
					<?php if ( get_bloginfo( 'description' ) ) : ?>
						<p class="site-description"><?php bloginfo( 'description' ); ?></p>
					<?php endif; ?>
				</div>
				<?php if ( get_theme_mod( 'della_header_specialty', '' ) !== '' ) : ?>
					<span class="header-sep" aria-hidden="true">|</span>
					<span class="header-specialty"><?php echo esc_html( get_theme_mod( 'della_header_specialty', '' ) ); ?></span>
				<?php endif; ?>
			</div>

			<button type="button" class="menu-toggle" id="menu-toggle" aria-controls="primary-menu" aria-expanded="false" aria-label="<?php esc_attr_e( 'Open menu', 'della-theme' ); ?>">
				<svg class="menu-toggle-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
					<path class="menu-toggle-bar" d="M1.5 3H22.5"/>
					<path class="menu-toggle-bar" d="M1.5 12H22.5"/>
					<path class="menu-toggle-bar" d="M1.5 21H22.5"/>
				</svg>
			</button>

			<nav id="site-navigation" class="main-navigation" role="navigation" aria-label="<?php esc_attr_e( 'Primary menu', 'della-theme' ); ?>">
				<div class="mobile-menu-backdrop" id="mobile-menu-backdrop" aria-hidden="true"></div>
				<div class="mobile-menu-panel">
					<div class="mobile-menu-content">
						<button type="button" class="mobile-menu-close" id="mobile-menu-close" aria-label="<?php esc_attr_e( 'Close menu', 'della-theme' ); ?>">
							<svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true" focusable="false"><path d="M1 1l18 18M19 1L1 19"/></svg>
						</button>
						<?php
						wp_nav_menu( array(
							'theme_location' => 'primary',
							'menu_id'        => 'primary-menu',
							'menu_class'     => 'nav-menu',
							'container'      => false,
							'fallback_cb'    => false,
						) );
						?>
						<?php if ( ! has_nav_menu( 'primary' ) ) : ?>
							<ul class="nav-menu" id="primary-menu">
								<li><a href="<?php echo esc_url( della_theme_lawyers_page_url() ); ?>"><?php esc_html_e( '성범죄 전문 변호사', 'della-theme' ); ?></a></li>
								<li><a href="<?php echo esc_url( della_theme_response_board_page_url() ); ?>"><?php esc_html_e( '성범죄 대응정보', 'della-theme' ); ?></a></li>
								<li><a href="<?php echo esc_url( function_exists( 'della_theme_success_cases_page_url' ) ? della_theme_success_cases_page_url() : home_url( '/성범죄-성공사례/' ) ); ?>"><?php esc_html_e( '성범죄 성공사례', 'della-theme' ); ?></a></li>
							</ul>
						<?php endif; ?>
					</div>
				</div>
			</nav>
		</div>
	</header>

	<?php
	$show_board_breadcrumb = is_singular( 'page' ) && in_array( get_page_template_slug(), array( 'page-response-board.php', 'page-success-cases.php' ), true );
	if ( $show_board_breadcrumb ) :
		?>
		<div class="response-board-breadcrumb-wrap"><?php get_template_part( 'template-parts/breadcrumb' ); ?></div>
	<?php endif; ?>

	<div id="content" class="content-sidebar-wrap">

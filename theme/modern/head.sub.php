<?php
// 이 파일은 새로운 파일 생성시 반드시 포함되어야 함
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가

$g5_debug['php']['begin_time'] = $begin_time = get_microtime();

if (!isset($g5['title'])) {
    $g5['title'] = $config['cf_title'];
    $g5_head_title = $g5['title'];
}
else {
    // 상태바에 표시될 제목
    $g5_head_title = implode(' | ', array_filter(array($g5['title'], $config['cf_title'])));
}

$g5['title'] = strip_tags($g5['title']);
$g5_head_title = strip_tags($g5_head_title);

// 현재 접속자
// 게시판 제목에 ' 포함되면 오류 발생
$g5['lo_location'] = addslashes($g5['title']);
if (!$g5['lo_location'])
    $g5['lo_location'] = addslashes(clean_xss_tags($_SERVER['REQUEST_URI']));
$g5['lo_url'] = addslashes(clean_xss_tags($_SERVER['REQUEST_URI']));
if (strstr($g5['lo_url'], '/'.G5_ADMIN_DIR.'/') || $is_admin == 'super') $g5['lo_url'] = '';

/*
// 만료된 페이지로 사용하시는 경우
header("Cache-Control: no-cache"); // HTTP/1.1
header("Expires: 0"); // rfc2616 - Section 14.21
header("Pragma: no-cache"); // HTTP/1.0
*/
?>
<!doctype html>
<html lang="ko">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=5.0">
<?php
if (G5_IS_MOBILE) {
    echo '<meta name="HandheldFriendly" content="true">'.PHP_EOL;
    echo '<meta name="format-detection" content="telephone=no">'.PHP_EOL;
} else {
    echo '<meta http-equiv="imagetoolbar" content="no">'.PHP_EOL;
    echo '<meta http-equiv="X-UA-Compatible" content="IE=edge">'.PHP_EOL;
}

if($config['cf_add_meta'])
    echo $config['cf_add_meta'].PHP_EOL;
?>
<title><?php echo $g5_head_title; ?></title>
<?php
$shop_css = '';
if (defined('_SHOP_')) $shop_css = '_shop';
echo '<link rel="stylesheet" href="'.run_replace('head_css_url', G5_THEME_CSS_URL.'/'.(G5_IS_MOBILE?'mobile':'default').$shop_css.'.css?ver='.G5_CSS_VER, G5_THEME_URL).'">'.PHP_EOL;
?>
<!--[if lte IE 8]>
<script src="<?php echo G5_JS_URL ?>/html5.js"></script>
<![endif]-->
<script>
// 자바스크립트에서 사용하는 전역변수 선언
var g5_url       = "<?php echo G5_URL ?>";
var g5_bbs_url   = "<?php echo G5_BBS_URL ?>";
var g5_is_member = "<?php echo isset($is_member)?$is_member:''; ?>";
var g5_is_admin  = "<?php echo isset($is_admin)?$is_admin:''; ?>";
var g5_is_mobile = "<?php echo G5_IS_MOBILE ?>";
var g5_bo_table  = "<?php echo isset($bo_table)?$bo_table:''; ?>";
var g5_sca       = "<?php echo isset($sca)?$sca:''; ?>";
var g5_editor    = "<?php echo ($config['cf_editor'] && $board['bo_use_dhtml_editor'])?$config['cf_editor']:''; ?>";
var g5_cookie_domain = "<?php echo G5_COOKIE_DOMAIN ?>";
<?php if (defined('G5_USE_SHOP') && G5_USE_SHOP) { ?>
var g5_theme_shop_url = "<?php echo G5_THEME_SHOP_URL; ?>";
var g5_shop_url = "<?php echo G5_SHOP_URL; ?>";
<?php } ?>
<?php if(defined('G5_IS_ADMIN')) { ?>
var g5_admin_url = "<?php echo G5_ADMIN_URL; ?>";
<?php } ?>
</script>
<?php
add_javascript('<script src="'.G5_JS_URL.'/jquery-1.12.4.min.js"></script>', 0);
add_javascript('<script src="'.G5_JS_URL.'/jquery-migrate-1.4.1.min.js"></script>', 0);
if (defined('_SHOP_')) {
    if(!G5_IS_MOBILE) {
        add_javascript('<script src="'.G5_JS_URL.'/jquery.shop.menu.js?ver='.G5_JS_VER.'"></script>', 0);
    }
} else {
    add_javascript('<script src="'.G5_JS_URL.'/jquery.menu.js?ver='.G5_JS_VER.'"></script>', 0);
}
add_javascript('<script src="'.G5_JS_URL.'/common.js?ver='.G5_JS_VER.'"></script>', 0);
add_javascript('<script src="'.G5_JS_URL.'/wrest.js?ver='.G5_JS_VER.'"></script>', 0);
add_javascript('<script src="'.G5_JS_URL.'/placeholders.min.js"></script>', 0);
add_stylesheet('<link rel="stylesheet" href="'.G5_JS_URL.'/font-awesome/css/font-awesome.min.css">', 0);
add_stylesheet('<link rel="stylesheet" href="'.G5_THEME_CSS_URL.'/phantom_sidebar.css?ver='.G5_CSS_VER.'">', 0);

// Swiper.js
if(defined('_INDEX_')) {
    add_stylesheet('<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">', 0);
    add_javascript('<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>', 10);
}

// FAQ Slide Panel CSS
add_stylesheet('<link rel="stylesheet" href="'.G5_THEME_URL.'/faq/faq_panel.css?ver='.G5_CSS_VER.'">', 0);

// FAQ Slide Panel Scripts
add_javascript('<script>
// FAQ 슬라이드 패널 열기
function openFaqPanel() {
    var panel = document.getElementById("faq_slide_panel");
    var content = document.getElementById("faq_panel_content");

    panel.classList.add("active");
    document.body.style.overflow = "hidden";

    // AJAX로 데이터 로드
    if (!content.hasAttribute("data-loaded")) {
        jQuery.ajax({
            url: "'.G5_THEME_URL.'/faq/faq_data.php",
            method: "GET",
            success: function(data) {
                content.innerHTML = data;
                content.setAttribute("data-loaded", "true");
                initFaqPanel();
            },
            error: function() {
                content.innerHTML = "<div class=\"empty_message\"><p>데이터를 불러오는데 실패했습니다.</p></div>";
            }
        });
    }
}

// FAQ 패널 닫기
function closeFaqPanel() {
    document.getElementById("faq_slide_panel").classList.remove("active");
    document.body.style.overflow = "";
}

// FAQ 패널 초기화
function initFaqPanel() {
    // 카테고리 전환
    jQuery(".faq_categories .category_btn").on("click", function() {
        var category = jQuery(this).data("category");

        jQuery(".faq_categories .category_btn").removeClass("active");
        jQuery(this).addClass("active");

        jQuery(".faq_category_group").removeClass("active");
        jQuery(".faq_category_group[data-category=\"" + category + "\"]").addClass("active");
    });

    // 아코디언
    jQuery(document).on("click", ".faq_question_btn", function() {
        var item = jQuery(this).closest(".faq_item");
        var wasActive = item.hasClass("active");

        // 현재 보이는 카테고리 그룹의 모든 FAQ 닫기
        jQuery(".faq_category_group.active .faq_item").removeClass("active");

        // 토글
        if (!wasActive) {
            item.addClass("active");
        }
    });
}

// FAQ 관리자 팝업 열기
function openFaqAdmin() {
    var width = 1100;
    var height = 800;
    var left = (screen.width - width) / 2;
    var top = (screen.height - height) / 2;

    window.open(
        "'.G5_THEME_URL.'/faq/faq_admin.php",
        "faq_admin",
        "width=" + width + ",height=" + height + ",left=" + left + ",top=" + top + ",scrollbars=yes,resizable=yes"
    );
}

// 테마 설정 팝업 열기
function openThemeConfig() {
    var width = 900;
    var height = 700;
    var left = (screen.width - width) / 2;
    var top = (screen.height - height) / 2;

    window.open(
        "'.G5_THEME_URL.'/theme_config_admin.php",
        "theme_config",
        "width=" + width + ",height=" + height + ",left=" + left + ",top=" + top + ",scrollbars=yes,resizable=yes"
    );
}

// 오버레이 클릭시 닫기
jQuery(document).ready(function($) {
    $(".slide_panel_overlay").on("click", function() {
        closeFaqPanel();
    });

    // ESC 키로 닫기
    $(document).on("keydown", function(e) {
        if (e.key === "Escape") {
            if ($("#faq_slide_panel").hasClass("active")) {
                closeFaqPanel();
            }
        }
    });
});

</script>', 100);

if(G5_IS_MOBILE) {
    add_javascript('<script src="'.G5_JS_URL.'/modernizr.custom.70111.js"></script>', 1); // overflow scroll 감지
}
if(!defined('G5_IS_ADMIN'))
    echo $config['cf_add_script'];
?>
</head>
<body<?php echo isset($g5['body_script']) ? $g5['body_script'] : ''; ?>>
<?php
if ($is_member) { // 회원이라면 로그인 중이라는 메세지를 출력해준다.
    $sr_admin_msg = '';
    if ($is_admin == 'super') $sr_admin_msg = "최고관리자 ";
    else if ($is_admin == 'group') $sr_admin_msg = "그룹관리자 ";
    else if ($is_admin == 'board') $sr_admin_msg = "게시판관리자 ";

    echo '<div id="hd_login_msg">'.$sr_admin_msg.get_text($member['mb_nick']).'님 로그인 중 ';
    echo '<a href="'.G5_BBS_URL.'/logout.php">로그아웃</a></div>';
}
<?php
/**
 * 서브페이지 설정 관리
 * 자동 생성 파일 - 수동 편집 가능
 */

$page_configs = [
    'company_ceo' => [
        'title' => 'CEO 인사말!',
        'category' => '회사소개',
        'desc' => '고객을 가장 먼저 생각하는 기업이 되겠습니다',
        'bg_image' => 'https://sms.phantomdesign.kr/theme/modern/img/sub_bg_20251112233401_69149ad9d3635.jpg',
        'bg_size' => 'cover',
        'bg_color' => '#111111',
        'text_color' => '#ffffff',
        'bg_opacity' => 48,
    ],
    'company_history' => [
        'title' => '회사연혁',
        'category' => '회사소개',
        'desc' => '함께 성장해온 우리의 발자취',
        'bg_image' => 'https://sms.phantomdesign.kr/theme/modern/img/sub_bg_history.jpg',
        'bg_size' => 'cover',
        'bg_color' => '#f5f5f5',
        'text_color' => '#111111',
        'bg_opacity' => 50,
    ],
    'company_map' => [
        'title' => '오시는 길',
        'category' => '회사소개',
        'desc' => '찾아오시는 길을 안내해드립니다',
        'bg_image' => '',
        'bg_size' => 'cover',
        'bg_color' => '#fafafa',
        'text_color' => '#111111',
        'bg_opacity' => 50,
    ],
    'company_vision' => [
        'title' => '비전',
        'category' => '회사소개',
        'desc' => '우리가 꿈꾸는 미래',
        'bg_image' => 'https://sms.phantomdesign.kr/theme/modern/img/sub_bg_vision.jpg',
        'bg_size' => 'cover',
        'bg_color' => '#2c3e50',
        'text_color' => '#ffffff',
        'bg_opacity' => 50,
    ],
    'company_organization' => [
        'title' => '조직도',
        'category' => '회사소개',
        'desc' => '체계적인 조직 구조',
        'bg_image' => '',
        'bg_size' => 'cover',
        'bg_color' => '#ecf0f1',
        'text_color' => '#111111',
        'bg_opacity' => 50,
    ],
];

function get_page_config($page_id) {
    global $page_configs;
    if (isset($page_configs[$page_id])) {
        return $page_configs[$page_id];
    }
    return [
        'title' => '',
        'category' => '',
        'desc' => '',
        'bg_image' => '',
        'bg_size' => 'cover',
        'bg_color' => '#fafafa',
        'text_color' => '#111111',
        'bg_opacity' => 50,
    ];
}

function apply_sub_header($page_id) {
    $config = get_page_config($page_id);
    global $sub_title, $sub_category, $sub_desc, $sub_bg_image, $sub_bg_size, $sub_bg_color, $sub_text_color, $sub_bg_opacity, $current_page_id;
    $sub_title = $config['title'];
    $sub_category = $config['category'];
    $sub_desc = $config['desc'];
    $sub_bg_image = $config['bg_image'];
    $sub_bg_size = isset($config['bg_size']) ? $config['bg_size'] : 'cover';
    $sub_bg_color = $config['bg_color'];
    $sub_text_color = $config['text_color'];
    $sub_bg_opacity = isset($config['bg_opacity']) ? intval($config['bg_opacity']) : 50;
    $current_page_id = $page_id;
    include_once(G5_THEME_PATH.'/sub_header.php');
}
?>

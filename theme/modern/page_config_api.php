<?php
include_once('./_common.php');

header('Content-Type: application/json');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

// 관리자만 접근
if (!$is_admin) {
    echo json_encode(['success' => false, 'message' => '권한이 없습니다']);
    exit;
}

$action = $_GET['action'] ?? '';

// 설정 파일 경로
$config_file = G5_THEME_PATH.'/page_config.php';

// 권한 체크
if ($action === 'check_permission') {
    $checks = [
        'config_writable' => is_writable($config_file),
        'config_path' => $config_file,
        'img_dir' => G5_THEME_PATH.'/img/',
        'img_writable' => is_writable(G5_THEME_PATH.'/img/'),
        'is_admin' => $is_admin,
    ];

    echo json_encode([
        'success' => true,
        'checks' => $checks,
        'all_ok' => $checks['config_writable'] && $checks['img_writable']
    ]);
    exit;
}

// 캐시 초기화 후 설정 불러오기
if (function_exists('opcache_invalidate')) {
    opcache_invalidate($config_file, true);
}
clearstatcache(true, $config_file);

include_once($config_file);

if ($action === 'get') {
    // 특정 페이지 설정 가져오기
    $page_id = $_GET['page_id'] ?? '';

    if (empty($page_id)) {
        echo json_encode(['success' => false, 'message' => 'page_id 필요']);
        exit;
    }

    $config = get_page_config($page_id);

    echo json_encode([
        'success' => true,
        'config' => $config
    ]);
    exit;
}

if ($action === 'save') {
    // 설정 저장
    $page_id = $_POST['page_id'] ?? '';
    $title = $_POST['title'] ?? '';
    $category = $_POST['category'] ?? '';
    $desc = $_POST['desc'] ?? '';
    $bg_image = $_POST['bg_image'] ?? '';
    $bg_size = $_POST['bg_size'] ?? 'cover';
    $bg_color = $_POST['bg_color'] ?? '#fafafa';
    $text_color = $_POST['text_color'] ?? '#111111';
    $bg_opacity = intval($_POST['bg_opacity'] ?? 50);

    // 디버깅
    error_log("저장 요청: page_id={$page_id}, bg_image={$bg_image}, bg_size={$bg_size}");

    if (empty($page_id)) {
        echo json_encode(['success' => false, 'message' => 'page_id 필요']);
        exit;
    }

    // 기존 설정 업데이트
    $page_configs[$page_id] = [
        'title' => $title,
        'category' => $category,
        'desc' => $desc,
        'bg_image' => $bg_image,
        'bg_size' => $bg_size,
        'bg_color' => $bg_color,
        'text_color' => $text_color,
        'bg_opacity' => $bg_opacity,
    ];

    // 파일에 저장
    $config_content = "<?php\n";
    $config_content .= "/**\n";
    $config_content .= " * 서브페이지 설정 관리\n";
    $config_content .= " * 자동 생성 파일 - 수동 편집 가능\n";
    $config_content .= " */\n\n";
    $config_content .= "\$page_configs = [\n";

    foreach ($page_configs as $pid => $config) {
        $config_content .= "    '{$pid}' => [\n";
        $config_content .= "        'title' => '" . addslashes($config['title']) . "',\n";
        $config_content .= "        'category' => '" . addslashes($config['category']) . "',\n";
        $config_content .= "        'desc' => '" . addslashes($config['desc']) . "',\n";
        $config_content .= "        'bg_image' => '" . addslashes($config['bg_image']) . "',\n";
        $config_content .= "        'bg_size' => '" . addslashes($config['bg_size'] ?? 'cover') . "',\n";
        $config_content .= "        'bg_color' => '" . addslashes($config['bg_color']) . "',\n";
        $config_content .= "        'text_color' => '" . addslashes($config['text_color']) . "',\n";
        $config_content .= "        'bg_opacity' => " . intval($config['bg_opacity'] ?? 50) . ",\n";
        $config_content .= "    ],\n";
    }

    $config_content .= "];\n\n";
    $config_content .= "function get_page_config(\$page_id) {\n";
    $config_content .= "    global \$page_configs;\n";
    $config_content .= "    if (isset(\$page_configs[\$page_id])) {\n";
    $config_content .= "        return \$page_configs[\$page_id];\n";
    $config_content .= "    }\n";
    $config_content .= "    return [\n";
    $config_content .= "        'title' => '',\n";
    $config_content .= "        'category' => '',\n";
    $config_content .= "        'desc' => '',\n";
    $config_content .= "        'bg_image' => '',\n";
    $config_content .= "        'bg_size' => 'cover',\n";
    $config_content .= "        'bg_color' => '#fafafa',\n";
    $config_content .= "        'text_color' => '#111111',\n";
    $config_content .= "        'bg_opacity' => 50,\n";
    $config_content .= "    ];\n";
    $config_content .= "}\n\n";
    $config_content .= "function apply_sub_header(\$page_id) {\n";
    $config_content .= "    \$config = get_page_config(\$page_id);\n";
    $config_content .= "    global \$sub_title, \$sub_category, \$sub_desc, \$sub_bg_image, \$sub_bg_size, \$sub_bg_color, \$sub_text_color, \$sub_bg_opacity, \$current_page_id;\n";
    $config_content .= "    \$sub_title = \$config['title'];\n";
    $config_content .= "    \$sub_category = \$config['category'];\n";
    $config_content .= "    \$sub_desc = \$config['desc'];\n";
    $config_content .= "    \$sub_bg_image = \$config['bg_image'];\n";
    $config_content .= "    \$sub_bg_size = isset(\$config['bg_size']) ? \$config['bg_size'] : 'cover';\n";
    $config_content .= "    \$sub_bg_color = \$config['bg_color'];\n";
    $config_content .= "    \$sub_text_color = \$config['text_color'];\n";
    $config_content .= "    \$sub_bg_opacity = isset(\$config['bg_opacity']) ? intval(\$config['bg_opacity']) : 50;\n";
    $config_content .= "    \$current_page_id = \$page_id;\n";
    $config_content .= "    include_once(G5_THEME_PATH.'/sub_header.php');\n";
    $config_content .= "}\n";
    $config_content .= "?>\n";

    if (file_put_contents($config_file, $config_content)) {
        // 저장 후 강제 캐시 초기화
        if (function_exists('opcache_reset')) {
            opcache_reset(); // 전체 OPcache 초기화
        }
        if (function_exists('opcache_invalidate')) {
            opcache_invalidate($config_file, true);
        }
        clearstatcache(true, $config_file);

        // 잠깐 대기 (파일 시스템 동기화)
        usleep(100000); // 0.1초

        echo json_encode(['success' => true, 'message' => '저장 완료']);
    } else {
        echo json_encode(['success' => false, 'message' => '파일 저장 실패']);
    }
    exit;
}

echo json_encode(['success' => false, 'message' => '알 수 없는 액션']);
?>

<?php
/**
 * Visual Slider CRUD 처리
 */
include_once('../../common.php');

header('Content-Type: application/json; charset=utf-8');

if (!$is_admin) {
    die(json_encode(['success' => false, 'message' => '관리자만 접근 가능합니다.']));
}

$action = isset($_POST['action']) ? $_POST['action'] : (isset($_GET['action']) ? $_GET['action'] : '');

// 슬라이드 조회
if ($action == 'get') {
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

    if ($id > 0) {
        $sql = "SELECT * FROM g5_visual_slider WHERE vs_id = $id";
        $result = sql_query($sql);
        $slide = sql_fetch_array($result);

        if ($slide) {
            echo json_encode(['success' => true, 'slide' => $slide]);
        } else {
            echo json_encode(['success' => false, 'message' => '슬라이드를 찾을 수 없습니다.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => '잘못된 요청입니다.']);
    }
    exit;
}

// 슬라이드 추가
if ($action == 'add') {
    $vs_type = isset($_POST['vs_type']) ? clean_xss_tags($_POST['vs_type']) : 'image';
    $vs_title = isset($_POST['vs_title']) ? clean_xss_tags($_POST['vs_title']) : '';
    $vs_desc = isset($_POST['vs_desc']) ? $_POST['vs_desc'] : '';
    $vs_link = isset($_POST['vs_link']) ? clean_xss_tags($_POST['vs_link']) : '';
    $vs_link_text = isset($_POST['vs_link_text']) ? clean_xss_tags($_POST['vs_link_text']) : '';
    $vs_use = isset($_POST['vs_use']) ? 1 : 0;

    // 순서 자동 계산
    $order_sql = "SELECT IFNULL(MAX(vs_order), 0) + 1 as next_order FROM g5_visual_slider";
    $order_result = sql_fetch($order_sql);
    $vs_order = $order_result['next_order'];

    $vs_image = '';
    $vs_youtube_id = '';
    $vs_youtube_start = 0;

    // 이미지 타입
    if ($vs_type == 'image') {
        // 이미지 업로드 처리
        if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] == 0) {
            $upload_dir = G5_DATA_PATH . '/visual_slider';
            if (!is_dir($upload_dir)) {
                @mkdir($upload_dir, G5_DIR_PERMISSION, true);
                @chmod($upload_dir, G5_DIR_PERMISSION);
            }

            $file_ext = strtolower(pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION));
            $allowed_ext = array('jpg', 'jpeg', 'png', 'gif', 'webp');

            if (in_array($file_ext, $allowed_ext)) {
                $file_name = 'slide_' . time() . '_' . uniqid() . '.' . $file_ext;
                $file_path = $upload_dir . '/' . $file_name;

                if (move_uploaded_file($_FILES['image_file']['tmp_name'], $file_path)) {
                    @chmod($file_path, G5_FILE_PERMISSION);
                    $vs_image = G5_DATA_URL . '/visual_slider/' . $file_name;
                }
            }
        }

        if (empty($vs_image)) {
            echo json_encode(['success' => false, 'message' => '이미지를 업로드해주세요.']);
            exit;
        }
    }
    // 유튜브 타입
    else {
        $vs_youtube_id = isset($_POST['vs_youtube_id']) ? clean_xss_tags($_POST['vs_youtube_id']) : '';
        $vs_youtube_start = isset($_POST['vs_youtube_start']) ? (int)$_POST['vs_youtube_start'] : 0;

        if (empty($vs_youtube_id)) {
            echo json_encode(['success' => false, 'message' => '유튜브 비디오 ID를 입력해주세요.']);
            exit;
        }
    }

    $sql = "INSERT INTO g5_visual_slider SET
            vs_type = '$vs_type',
            vs_title = '$vs_title',
            vs_desc = '$vs_desc',
            vs_image = '$vs_image',
            vs_youtube_id = '$vs_youtube_id',
            vs_youtube_start = $vs_youtube_start,
            vs_link = '$vs_link',
            vs_link_text = '$vs_link_text',
            vs_order = $vs_order,
            vs_use = $vs_use,
            vs_datetime = NOW()";

    if (sql_query($sql)) {
        echo json_encode(['success' => true, 'message' => '슬라이드가 추가되었습니다.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'DB 오류가 발생했습니다.']);
    }
    exit;
}

// 슬라이드 수정
if ($action == 'edit') {
    $vs_id = isset($_POST['vs_id']) ? (int)$_POST['vs_id'] : 0;

    if ($vs_id <= 0) {
        echo json_encode(['success' => false, 'message' => '잘못된 요청입니다.']);
        exit;
    }

    $vs_type = isset($_POST['vs_type']) ? clean_xss_tags($_POST['vs_type']) : 'image';
    $vs_title = isset($_POST['vs_title']) ? clean_xss_tags($_POST['vs_title']) : '';
    $vs_desc = isset($_POST['vs_desc']) ? $_POST['vs_desc'] : '';
    $vs_link = isset($_POST['vs_link']) ? clean_xss_tags($_POST['vs_link']) : '';
    $vs_link_text = isset($_POST['vs_link_text']) ? clean_xss_tags($_POST['vs_link_text']) : '';
    $vs_use = isset($_POST['vs_use']) ? 1 : 0;

    // 기존 데이터 가져오기
    $old_sql = "SELECT * FROM g5_visual_slider WHERE vs_id = $vs_id";
    $old_result = sql_query($old_sql);
    $old_data = sql_fetch_array($old_result);

    if (!$old_data) {
        echo json_encode(['success' => false, 'message' => '슬라이드를 찾을 수 없습니다.']);
        exit;
    }

    $vs_image = $old_data['vs_image'];
    $vs_youtube_id = $old_data['vs_youtube_id'];
    $vs_youtube_start = $old_data['vs_youtube_start'];

    // 이미지 타입
    if ($vs_type == 'image') {
        // 새 이미지 업로드
        if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] == 0) {
            $upload_dir = G5_DATA_PATH . '/visual_slider';
            if (!is_dir($upload_dir)) {
                @mkdir($upload_dir, G5_DIR_PERMISSION, true);
                @chmod($upload_dir, G5_DIR_PERMISSION);
            }

            $file_ext = strtolower(pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION));
            $allowed_ext = array('jpg', 'jpeg', 'png', 'gif', 'webp');

            if (in_array($file_ext, $allowed_ext)) {
                $file_name = 'slide_' . time() . '_' . uniqid() . '.' . $file_ext;
                $file_path = $upload_dir . '/' . $file_name;

                if (move_uploaded_file($_FILES['image_file']['tmp_name'], $file_path)) {
                    @chmod($file_path, G5_FILE_PERMISSION);

                    // 기존 이미지 삭제
                    if ($old_data['vs_image']) {
                        $old_file = str_replace(G5_DATA_URL, G5_DATA_PATH, $old_data['vs_image']);
                        if (file_exists($old_file)) {
                            @unlink($old_file);
                        }
                    }

                    $vs_image = G5_DATA_URL . '/visual_slider/' . $file_name;
                }
            }
        }

        $vs_youtube_id = '';
        $vs_youtube_start = 0;
    }
    // 유튜브 타입
    else {
        $vs_youtube_id = isset($_POST['vs_youtube_id']) ? clean_xss_tags($_POST['vs_youtube_id']) : '';
        $vs_youtube_start = isset($_POST['vs_youtube_start']) ? (int)$_POST['vs_youtube_start'] : 0;

        if (empty($vs_youtube_id)) {
            echo json_encode(['success' => false, 'message' => '유튜브 비디오 ID를 입력해주세요.']);
            exit;
        }

        // 기존 이미지 삭제
        if ($old_data['vs_type'] == 'image' && $old_data['vs_image']) {
            $old_file = str_replace(G5_DATA_URL, G5_DATA_PATH, $old_data['vs_image']);
            if (file_exists($old_file)) {
                @unlink($old_file);
            }
        }

        $vs_image = '';
    }

    $sql = "UPDATE g5_visual_slider SET
            vs_type = '$vs_type',
            vs_title = '$vs_title',
            vs_desc = '$vs_desc',
            vs_image = '$vs_image',
            vs_youtube_id = '$vs_youtube_id',
            vs_youtube_start = $vs_youtube_start,
            vs_link = '$vs_link',
            vs_link_text = '$vs_link_text',
            vs_use = $vs_use
            WHERE vs_id = $vs_id";

    if (sql_query($sql)) {
        echo json_encode(['success' => true, 'message' => '슬라이드가 수정되었습니다.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'DB 오류가 발생했습니다.']);
    }
    exit;
}

// 슬라이드 삭제
if ($action == 'delete') {
    $vs_id = isset($_POST['vs_id']) ? (int)$_POST['vs_id'] : 0;

    if ($vs_id <= 0) {
        echo json_encode(['success' => false, 'message' => '잘못된 요청입니다.']);
        exit;
    }

    // 기존 데이터 가져오기
    $sql = "SELECT * FROM g5_visual_slider WHERE vs_id = $vs_id";
    $result = sql_query($sql);
    $data = sql_fetch_array($result);

    if (!$data) {
        echo json_encode(['success' => false, 'message' => '슬라이드를 찾을 수 없습니다.']);
        exit;
    }

    // 이미지 파일 삭제
    if ($data['vs_type'] == 'image' && $data['vs_image']) {
        $file_path = str_replace(G5_DATA_URL, G5_DATA_PATH, $data['vs_image']);
        if (file_exists($file_path)) {
            @unlink($file_path);
        }
    }

    // DB 삭제
    $sql = "DELETE FROM g5_visual_slider WHERE vs_id = $vs_id";

    if (sql_query($sql)) {
        echo json_encode(['success' => true, 'message' => '슬라이드가 삭제되었습니다.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'DB 오류가 발생했습니다.']);
    }
    exit;
}

// 순서 변경
if ($action == 'order') {
    $orders = isset($_POST['orders']) ? json_decode($_POST['orders'], true) : array();

    if (empty($orders)) {
        echo json_encode(['success' => false, 'message' => '잘못된 요청입니다.']);
        exit;
    }

    foreach ($orders as $item) {
        $id = (int)$item['id'];
        $order = (int)$item['order'];

        $sql = "UPDATE g5_visual_slider SET vs_order = $order WHERE vs_id = $id";
        sql_query($sql);
    }

    echo json_encode(['success' => true, 'message' => '순서가 변경되었습니다.']);
    exit;
}

// 슬라이더 설정 저장
if ($action == 'save_config') {
    $vsc_effect = isset($_POST['vsc_effect']) ? clean_xss_tags($_POST['vsc_effect']) : 'fade';
    $vsc_autoplay = isset($_POST['vsc_autoplay']) ? 1 : 0;
    $vsc_delay = isset($_POST['vsc_delay']) ? (float)$_POST['vsc_delay'] * 1000 : 5000;
    $vsc_speed = isset($_POST['vsc_speed']) ? (float)$_POST['vsc_speed'] * 1000 : 1000;
    $vsc_loop = isset($_POST['vsc_loop']) ? 1 : 0;

    // 허용된 효과만 저장
    $allowed_effects = array('slide', 'fade', 'cube', 'coverflow', 'flip');
    if (!in_array($vsc_effect, $allowed_effects)) {
        $vsc_effect = 'fade';
    }

    // 설정이 이미 있는지 확인
    $check_sql = "SELECT vsc_id FROM g5_visual_slider_config LIMIT 1";
    $check_result = sql_query($check_sql);

    if (sql_num_rows($check_result) > 0) {
        // 업데이트
        $sql = "UPDATE g5_visual_slider_config SET
                vsc_effect = '$vsc_effect',
                vsc_autoplay = $vsc_autoplay,
                vsc_delay = $vsc_delay,
                vsc_speed = $vsc_speed,
                vsc_loop = $vsc_loop
                LIMIT 1";
    } else {
        // 삽입
        $sql = "INSERT INTO g5_visual_slider_config SET
                vsc_effect = '$vsc_effect',
                vsc_autoplay = $vsc_autoplay,
                vsc_delay = $vsc_delay,
                vsc_speed = $vsc_speed,
                vsc_loop = $vsc_loop";
    }

    if (sql_query($sql)) {
        echo json_encode(['success' => true, 'message' => '설정이 저장되었습니다.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'DB 오류가 발생했습니다.']);
    }
    exit;
}

echo json_encode(['success' => false, 'message' => '알 수 없는 요청입니다.']);
?>

<?php
/**
 * Phantom Design Modern Theme - Page Process
 * 페이지 저장/수정/삭제 처리
 */
include_once('../../common.php');

header('Content-Type: application/json; charset=utf-8');

if (!$is_admin) {
    echo json_encode(['success' => false, 'message' => '관리자만 접근 가능합니다.']);
    exit;
}

$action = isset($_POST['action']) ? $_POST['action'] : '';

if (empty($action)) {
    echo json_encode(['success' => false, 'message' => 'action 파라미터가 필요합니다.']);
    exit;
}

try {
    switch ($action) {
        case 'update':
            // 페이지 수정
            $tp_id = isset($_POST['tp_id']) ? trim($_POST['tp_id']) : '';
            $tp_title = isset($_POST['tp_title']) ? trim($_POST['tp_title']) : '';
            $tp_subtitle = isset($_POST['tp_subtitle']) ? trim($_POST['tp_subtitle']) : '';
            $tp_content = isset($_POST['tp_content']) ? $_POST['tp_content'] : '';
            $tp_data = isset($_POST['tp_data']) ? $_POST['tp_data'] : '';
            $tp_use = isset($_POST['tp_use']) ? 1 : 0;

            if (empty($tp_id)) {
                throw new Exception('페이지 ID가 필요합니다.');
            }

            if (empty($tp_title)) {
                throw new Exception('페이지 제목이 필요합니다.');
            }

            // JSON 유효성 검사 (tp_data가 있을 경우)
            if (!empty($tp_data)) {
                $json_test = json_decode($tp_data);
                if (json_last_error() !== JSON_ERROR_NONE) {
                    throw new Exception('JSON 형식이 올바르지 않습니다: ' . json_last_error_msg());
                }
            }

            // 기존 페이지 확인
            $check_sql = "SELECT tp_id FROM g5_theme_pages WHERE tp_id = '" . sql_real_escape_string($tp_id) . "'";
            $check_result = sql_query($check_sql);
            $exists = $check_result && sql_num_rows($check_result) > 0;

            if ($exists) {
                // 업데이트
                $update_sql = "UPDATE g5_theme_pages SET
                    tp_title = '" . sql_real_escape_string($tp_title) . "',
                    tp_subtitle = '" . sql_real_escape_string($tp_subtitle) . "',
                    tp_content = '" . sql_real_escape_string($tp_content) . "',
                    tp_data = '" . sql_real_escape_string($tp_data) . "',
                    tp_use = {$tp_use},
                    tp_updated_at = NOW()
                    WHERE tp_id = '" . sql_real_escape_string($tp_id) . "'";

                sql_query($update_sql);
            } else {
                // 삽입
                $insert_sql = "INSERT INTO g5_theme_pages
                    (tp_id, tp_category, tp_title, tp_subtitle, tp_content, tp_data, tp_use, tp_created_at, tp_updated_at)
                    VALUES (
                        '" . sql_real_escape_string($tp_id) . "',
                        'company',
                        '" . sql_real_escape_string($tp_title) . "',
                        '" . sql_real_escape_string($tp_subtitle) . "',
                        '" . sql_real_escape_string($tp_content) . "',
                        '" . sql_real_escape_string($tp_data) . "',
                        {$tp_use},
                        NOW(),
                        NOW()
                    )";

                sql_query($insert_sql);
            }

            echo json_encode([
                'success' => true,
                'message' => '저장되었습니다.',
                'tp_id' => $tp_id
            ]);
            break;

        case 'delete':
            // 페이지 삭제
            $tp_id = isset($_POST['tp_id']) ? trim($_POST['tp_id']) : '';

            if (empty($tp_id)) {
                throw new Exception('페이지 ID가 필요합니다.');
            }

            $delete_sql = "DELETE FROM g5_theme_pages WHERE tp_id = '" . sql_real_escape_string($tp_id) . "'";
            sql_query($delete_sql);

            echo json_encode([
                'success' => true,
                'message' => '삭제되었습니다.',
                'tp_id' => $tp_id
            ]);
            break;

        case 'toggle_use':
            // 사용여부 토글
            $tp_id = isset($_POST['tp_id']) ? trim($_POST['tp_id']) : '';

            if (empty($tp_id)) {
                throw new Exception('페이지 ID가 필요합니다.');
            }

            $toggle_sql = "UPDATE g5_theme_pages
                SET tp_use = IF(tp_use = 1, 0, 1), tp_updated_at = NOW()
                WHERE tp_id = '" . sql_real_escape_string($tp_id) . "'";
            sql_query($toggle_sql);

            echo json_encode([
                'success' => true,
                'message' => '사용여부가 변경되었습니다.',
                'tp_id' => $tp_id
            ]);
            break;

        default:
            throw new Exception('알 수 없는 action입니다.');
    }

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>

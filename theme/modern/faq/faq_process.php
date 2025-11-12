<?php
/**
 * FAQ CRUD 처리
 */
include_once('../../../common.php');

header('Content-Type: application/json; charset=utf-8');

if (!$is_admin) {
    die(json_encode(['success' => false, 'message' => '관리자만 접근 가능합니다.']));
}

$action = isset($_POST['action']) ? $_POST['action'] : (isset($_GET['action']) ? $_GET['action'] : '');

// FAQ 조회
if ($action == 'get') {
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

    if ($id > 0) {
        $sql = "SELECT * FROM g5_theme_faq WHERE faq_id = $id";
        $result = sql_query($sql);
        $item = sql_fetch_array($result);

        if ($item) {
            echo json_encode(['success' => true, 'item' => $item]);
        } else {
            echo json_encode(['success' => false, 'message' => 'FAQ를 찾을 수 없습니다.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => '잘못된 요청입니다.']);
    }
    exit;
}

// FAQ 추가
if ($action == 'add') {
    $faq_category = isset($_POST['faq_category']) ? clean_xss_tags($_POST['faq_category']) : '';
    $faq_question = isset($_POST['faq_question']) ? clean_xss_tags($_POST['faq_question']) : '';
    $faq_answer = isset($_POST['faq_answer']) ? $_POST['faq_answer'] : '';
    $faq_use = isset($_POST['faq_use']) ? 1 : 0;

    if (empty($faq_category) || empty($faq_question) || empty($faq_answer)) {
        echo json_encode(['success' => false, 'message' => '모든 필드를 입력해주세요.']);
        exit;
    }

    // 순서 자동 계산
    $order_sql = "SELECT IFNULL(MAX(faq_order), 0) + 1 as next_order FROM g5_theme_faq";
    $order_result = sql_fetch($order_sql);
    $faq_order = $order_result['next_order'];

    $sql = "INSERT INTO g5_theme_faq SET
            faq_category = '$faq_category',
            faq_question = '$faq_question',
            faq_answer = '$faq_answer',
            faq_order = $faq_order,
            faq_use = $faq_use,
            faq_datetime = NOW()";

    if (sql_query($sql)) {
        echo json_encode(['success' => true, 'message' => 'FAQ가 추가되었습니다.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'DB 오류가 발생했습니다.']);
    }
    exit;
}

// FAQ 수정
if ($action == 'edit') {
    $faq_id = isset($_POST['faq_id']) ? (int)$_POST['faq_id'] : 0;

    if ($faq_id <= 0) {
        echo json_encode(['success' => false, 'message' => '잘못된 요청입니다.']);
        exit;
    }

    $faq_category = isset($_POST['faq_category']) ? clean_xss_tags($_POST['faq_category']) : '';
    $faq_question = isset($_POST['faq_question']) ? clean_xss_tags($_POST['faq_question']) : '';
    $faq_answer = isset($_POST['faq_answer']) ? $_POST['faq_answer'] : '';
    $faq_use = isset($_POST['faq_use']) ? 1 : 0;

    if (empty($faq_category) || empty($faq_question) || empty($faq_answer)) {
        echo json_encode(['success' => false, 'message' => '모든 필드를 입력해주세요.']);
        exit;
    }

    $sql = "UPDATE g5_theme_faq SET
            faq_category = '$faq_category',
            faq_question = '$faq_question',
            faq_answer = '$faq_answer',
            faq_use = $faq_use
            WHERE faq_id = $faq_id";

    if (sql_query($sql)) {
        echo json_encode(['success' => true, 'message' => 'FAQ가 수정되었습니다.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'DB 오류가 발생했습니다.']);
    }
    exit;
}

// FAQ 삭제
if ($action == 'delete') {
    $faq_id = isset($_POST['faq_id']) ? (int)$_POST['faq_id'] : 0;

    if ($faq_id <= 0) {
        echo json_encode(['success' => false, 'message' => '잘못된 요청입니다.']);
        exit;
    }

    $sql = "DELETE FROM g5_theme_faq WHERE faq_id = $faq_id";

    if (sql_query($sql)) {
        echo json_encode(['success' => true, 'message' => 'FAQ가 삭제되었습니다.']);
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

        $sql = "UPDATE g5_theme_faq SET faq_order = $order WHERE faq_id = $id";
        sql_query($sql);
    }

    echo json_encode(['success' => true, 'message' => '순서가 변경되었습니다.']);
    exit;
}

echo json_encode(['success' => false, 'message' => '알 수 없는 요청입니다.']);
?>

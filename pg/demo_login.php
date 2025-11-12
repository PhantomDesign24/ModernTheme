<?php
include_once('../common.php');

// 이미 로그인되어 있으면 메인으로
if ($is_member) {
    goto_url(G5_URL . '/pg/');
}

$demo_id = isset($_GET['id']) ? $_GET['id'] : 'test';

// test 또는 demo만 허용
if (!in_array($demo_id, ['test', 'demo'])) {
    echo "<script>alert('잘못된 접근입니다.'); location.href='" . G5_URL . "/pg/';</script>";
    exit;
}

// 회원 정보 조회
$sql = "SELECT mb_id, mb_datetime FROM {$g5['member_table']} WHERE mb_id = '{$demo_id}'";
$result = sql_query($sql);
$mb = sql_fetch_array($result);

if (!$mb) {
    echo "<script>alert('계정을 찾을 수 없습니다.'); location.href='" . G5_URL . "/pg/';</script>";
    exit;
}

// 세션 설정
$_SESSION['ss_mb_id'] = $mb['mb_id'];

// 세션 토큰 업데이트 (있는 경우)
if (function_exists('update_auth_session_token')) {
    update_auth_session_token($mb['mb_datetime']);
}

// 접속 정보 업데이트
$sql = "UPDATE {$g5['member_table']}
        SET mb_login_ip = '{$_SERVER['REMOTE_ADDR']}',
            mb_today_login = '".G5_TIME_YMDHIS."'
        WHERE mb_id = '{$demo_id}'";
sql_query($sql);

// 포인트 선물 페이지로 리다이렉트
goto_url(G5_URL . '/pg/');
?>

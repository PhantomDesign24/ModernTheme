<?php
include_once('../common.php');

// 로그인 체크
if (!$is_member) {
    echo "<script>alert('로그인이 필요합니다.'); location.href='" . G5_BBS_URL . "/login.php?url=" . urlencode($_SERVER['HTTP_REFERER']) . "';</script>";
    exit;
}

// POST 방식만 허용
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "<script>alert('잘못된 접근입니다.'); history.back();</script>";
    exit;
}

// 데이터 받기
$recv_mb_id = isset($_POST['recv_mb_id']) ? clean_xss_tags(trim($_POST['recv_mb_id'])) : '';
$point = isset($_POST['point']) ? (int)$_POST['point'] : 0;
$message = isset($_POST['message']) ? clean_xss_tags(trim($_POST['message'])) : '';

// 기본 유효성 검사
if (!$recv_mb_id) {
    echo "<script>alert('받는 회원아이디를 입력하세요.'); history.back();</script>";
    exit;
}

if ($point < 100) {
    echo "<script>alert('최소 100포인트부터 선물이 가능합니다.'); history.back();</script>";
    exit;
}

// 자기 자신에게 선물 방지
if ($recv_mb_id === $member['mb_id']) {
    echo "<script>alert('자기 자신에게는 선물할 수 없습니다.'); history.back();</script>";
    exit;
}

// 받는 회원 정보 조회
$recv_mb_id_escaped = sql_real_escape_string($recv_mb_id);
$sql = "SELECT mb_id, mb_name, mb_nick, mb_leave_date, mb_intercept_date FROM {$g5['member_table']} WHERE mb_id = '{$recv_mb_id_escaped}'";
$result = sql_query($sql);
$recv_member = sql_fetch_array($result);

if (!$recv_member) {
    echo "<script>alert('존재하지 않는 회원입니다.'); history.back();</script>";
    exit;
}

// 회원 상태 체크
if ($recv_member['mb_leave_date']) {
    echo "<script>alert('탈퇴한 회원입니다.'); history.back();</script>";
    exit;
}

if ($recv_member['mb_intercept_date']) {
    echo "<script>alert('차단된 회원입니다.'); history.back();</script>";
    exit;
}

// 보유 포인트 확인
$my_point = get_point_sum($member['mb_id']);

// 수수료 설정 로드
$config_file = G5_DATA_PATH . '/point_gift_config.json';
$commission = 0;
$commission_receiver = '';
$use_commission = false;

if (file_exists($config_file)) {
    $pg_config = json_decode(file_get_contents($config_file), true);
    if (!empty($pg_config['use_commission'])) {
        $use_commission = true;
        $commission_receiver = $pg_config['commission_receiver'];

        // 수수료 계산
        if ($pg_config['commission_type'] == 'percent') {
            $commission = floor($point * $pg_config['commission_value'] / 100);
        } else {
            $commission = (int)$pg_config['commission_value'];
        }
    }
}

// 총 필요 포인트 (선물 + 수수료)
$total_point = $point + $commission;

if ($total_point > $my_point) {
    $msg = '보유 포인트가 부족합니다.';
    if ($commission > 0) {
        $msg .= "\n(선물: " . number_format($point) . "P + 수수료: " . number_format($commission) . "P = 총 " . number_format($total_point) . "P)";
    }
    echo "<script>alert('" . str_replace("\n", "\\n", addslashes($msg)) . "'); history.back();</script>";
    exit;
}

// 트랜잭션 시작
sql_query("BEGIN");

try {
    // 디버깅: config 확인
    if (empty($config['cf_use_point'])) {
        throw new Exception('포인트 사용 설정이 꺼져있습니다. cf_use_point: ' . var_export($config['cf_use_point'] ?? 'undefined', true));
    }

    // 유니크 ID 생성
    $gift_id = time() . mt_rand(10000, 99999);

    // 1. 보내는 사람 포인트 차감
    $send_content = "[포인트선물] {$recv_member['mb_nick']}({$recv_mb_id})님에게 선물";
    if ($message) {
        $send_content .= " - " . cut_str($message, 50);
    }

    $result = insert_point($member['mb_id'], -$point, $send_content, '@pointgift', $recv_mb_id, $gift_id);

    if ($result <= 0) {
        throw new Exception('포인트 차감 실패 (반환값: ' . $result . ', mb_id: ' . $member['mb_id'] . ', point: ' . $point . ')');
    }

    // 2. 수수료 차감 (있는 경우)
    if ($use_commission && $commission > 0 && $commission_receiver) {
        $commission_content = "[수수료] {$recv_member['mb_nick']}({$recv_mb_id})님에게 선물";

        $result = insert_point($member['mb_id'], -$commission, $commission_content, '@pointgift_fee', $commission_receiver, $gift_id . '_f');

        if ($result <= 0) {
            throw new Exception('수수료 차감 실패');
        }

        // 수수료 받는 사람에게 지급
        $commission_recv_content = "[수수료수익] {$member['mb_nick']}({$member['mb_id']})님";
        insert_point($commission_receiver, $commission, $commission_recv_content, '@pointgift_fee', $member['mb_id'], $gift_id . '_i');
    }

    // 3. 받는 사람 포인트 추가
    $recv_content = "[포인트선물] {$member['mb_nick']}({$member['mb_id']})님으로부터 선물받음";
    if ($message) {
        $recv_content .= " - " . cut_str($message, 50);
    }

    $result = insert_point($recv_mb_id, $point, $recv_content, '@pointgift', $member['mb_id'], $gift_id . '_r');

    if ($result <= 0) {
        throw new Exception('포인트 추가 실패');
    }

    // 커밋
    sql_query("COMMIT");

    // 4. 쪽지 전송
    $send_memo = true;
    $memo_subject_tpl = '포인트 선물 - {sender_nick}님으로부터 {point}P 도착';
    $memo_content_tpl = '{sender_nick}({sender_id})님이 {point}포인트를 선물했습니다.';

    if (file_exists($config_file)) {
        $pg_config = json_decode(file_get_contents($config_file), true);
        $send_memo = !empty($pg_config['send_memo']);
        if (isset($pg_config['memo_subject'])) {
            $memo_subject_tpl = $pg_config['memo_subject'];
        }
        if (isset($pg_config['memo_content'])) {
            $memo_content_tpl = $pg_config['memo_content'];
        }
    }

    if ($send_memo) {
        $replacements = [
            '{sender_nick}' => $member['mb_nick'],
            '{sender_id}' => $member['mb_id'],
            '{point}' => number_format($point),
            '{message}' => $message ? $message : ''
        ];

        $memo_subject = str_replace(array_keys($replacements), array_values($replacements), $memo_subject_tpl);
        $memo_content = str_replace(array_keys($replacements), array_values($replacements), $memo_content_tpl);

        if ($message && strpos($memo_content_tpl, '{message}') === false) {
            $memo_content .= "\n\n메시지: " . $message;
        }

        $me_memo = $memo_subject . "\n\n" . $memo_content;
        $me_memo = sql_real_escape_string($me_memo);

        // 받는 회원 쪽지
        $sql = "INSERT INTO {$g5['memo_table']}
                (me_recv_mb_id, me_send_mb_id, me_send_datetime, me_memo, me_read_datetime, me_type, me_send_ip)
                VALUES ('{$recv_mb_id}', '{$member['mb_id']}', '".G5_TIME_YMDHIS."', '{$me_memo}', '0000-00-00 00:00:00', 'recv', '{$_SERVER['REMOTE_ADDR']}')";
        sql_query($sql);
        $me_id = sql_insert_id();

        if ($me_id) {
            // 보내는 회원 쪽지
            $sql = "INSERT INTO {$g5['memo_table']}
                    (me_recv_mb_id, me_send_mb_id, me_send_datetime, me_memo, me_read_datetime, me_send_id, me_type, me_send_ip)
                    VALUES ('{$recv_mb_id}', '{$member['mb_id']}', '".G5_TIME_YMDHIS."', '{$me_memo}', '0000-00-00 00:00:00', '{$me_id}', 'send', '{$_SERVER['REMOTE_ADDR']}')";
            sql_query($sql);

            // 실시간 쪽지 알림
            $sql = "UPDATE {$g5['member_table']}
                    SET mb_memo_call = '{$member['mb_id']}', mb_memo_cnt = mb_memo_cnt + 1
                    WHERE mb_id = '{$recv_mb_id}'";
            sql_query($sql);
        }
    }

    // 성공
    $success_msg = "{$recv_member['mb_nick']}({$recv_mb_id})님에게 " . number_format($point) . "포인트를 선물했습니다.";
    if ($use_commission && $commission > 0) {
        $success_msg .= "\n(수수료 " . number_format($commission) . "P 차감됨)";
    }
    echo "<script>alert('" . str_replace("\n", "\\n", addslashes($success_msg)) . "'); location.href='" . G5_URL . "/pg/history.php';</script>";

} catch (Exception $e) {
    sql_query("ROLLBACK");
    echo "<script>alert('" . addslashes($e->getMessage()) . "'); history.back();</script>";
}
?>

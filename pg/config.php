<?php
include_once('../common.php');

// 로그인 및 권한 체크
if (!$is_member) {
    alert('로그인이 필요합니다.', G5_BBS_URL.'/login.php?url='.urlencode($_SERVER['REQUEST_URI']));
}

if ($member['mb_level'] < 10) {
    alert('관리자만 접근할 수 있습니다.');
}

$g5['title'] = '포인트 선물 설정';
include_once(G5_PATH.'/_head.php');

// 공통 스타일
include_once(G5_PATH.'/pg/style.php');

// 설정 파일 경로
$config_file = G5_DATA_PATH . '/point_gift_config.json';

// 기본 설정
$default_config = [
    'send_memo' => true,
    'min_point' => 100,
    'per_page' => 20,
    'use_commission' => false,
    'commission_type' => 'percent',
    'commission_value' => 5,
    'commission_receiver' => 'admin',
    'memo_subject' => '[포인트 선물] {sender_nick}님으로부터 포인트 선물이 도착했습니다',
    'memo_content' => '{sender_nick}({sender_id})님이 {point}포인트를 선물했습니다.'
];

// 현재 설정 로드
if (file_exists($config_file)) {
    $config = json_decode(file_get_contents($config_file), true);
    $config = array_merge($default_config, $config);
} else {
    $config = $default_config;
}

// 설정 저장 처리
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'save') {
    $new_config = [
        'send_memo' => isset($_POST['send_memo']) ? true : false,
        'min_point' => (int)$_POST['min_point'],
        'per_page' => (int)$_POST['per_page'],
        'use_commission' => isset($_POST['use_commission']) ? true : false,
        'commission_type' => $_POST['commission_type'],
        'commission_value' => (int)$_POST['commission_value'],
        'commission_receiver' => trim($_POST['commission_receiver']),
        'memo_subject' => trim($_POST['memo_subject']),
        'memo_content' => trim($_POST['memo_content'])
    ];

    if (file_put_contents($config_file, json_encode($new_config, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))) {
        alert('설정이 저장되었습니다.', G5_URL . '/pg/config.php');
    } else {
        alert('설정 저장에 실패했습니다.');
    }
}
?>

<style>
/* 설정 페이지 전용 스타일 */
.config-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    margin-bottom: 20px;
}
.config-section {
    background: #fafafa;
    padding: 16px;
    border-radius: 4px;
    border: 1px solid #e5e5e5;
}
.config-section.full {
    grid-column: 1 / -1;
}
.section-title {
    font-size: 14px;
    font-weight: 600;
    color: #111;
    margin-bottom: 6px;
}
.section-desc {
    font-size: 11px;
    color: #999;
    margin-bottom: 16px;
}
.form-group {
    margin-bottom: 16px;
}
.form-label {
    display: block;
    font-size: 12px;
    font-weight: 600;
    color: #333;
    margin-bottom: 6px;
}
.form-control {
    width: 100%;
    padding: 8px 10px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 13px;
    box-sizing: border-box;
    transition: border-color 0.2s;
}
.form-control:focus {
    outline: none;
    border-color: #000;
}
textarea.form-control {
    resize: vertical;
    font-family: inherit;
}
.checkbox-wrapper {
    display: flex;
    align-items: center;
    gap: 8px;
}
.checkbox-input {
    width: 16px;
    height: 16px;
    cursor: pointer;
}
.checkbox-label {
    font-size: 13px;
    color: #333;
    cursor: pointer;
}
.help-text {
    font-size: 11px;
    color: #999;
    margin-top: 6px;
    line-height: 1.5;
}
.variable-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 5px;
    margin-top: 8px;
}
.variable-tag {
    padding: 4px 8px;
    background: #fafafa;
    border: 1px solid #e5e5e5;
    border-radius: 3px;
    font-size: 11px;
    color: #666;
    cursor: pointer;
    transition: all 0.15s;
    font-family: monospace;
}
.variable-tag:hover {
    background: #f0f0f0;
    border-color: #000;
}
.btn-save {
    width: 100%;
    padding: 10px;
    background: #000;
    color: #fff;
    border: none;
    border-radius: 4px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s;
}
.btn-save:hover {
    background: #333;
}
</style>

<div class="pg-layout">
    <aside class="pg-sidebar">
        <nav class="pg-nav">
            <div class="pg-nav-title">포인트 선물</div>
            <a href="<?php echo G5_URL; ?>/pg/">선물하기</a>
            <a href="<?php echo G5_URL; ?>/pg/history.php">선물내역</a>
            <a href="<?php echo G5_URL; ?>/pg/admin.php">관리자</a>
            <a href="<?php echo G5_URL; ?>/pg/config.php" class="active">설정</a>
        </nav>

    </aside>

    <main class="pg-main">
        <?php include_once(G5_PATH.'/pg/live_status.php'); ?>

        <div class="pg-container">
    <div class="page-title">포인트 선물 설정</div>

    <form method="post" action="">
        <input type="hidden" name="action" value="save">

        <div class="config-grid">
            <div class="config-section">
                <div class="section-title">기본 설정</div>
                <div class="section-desc">포인트 선물의 기본 설정을 관리합니다</div>

                <div class="form-group">
                    <label class="form-label">최소 선물 포인트</label>
                    <input type="number" name="min_point" class="form-control" value="<?php echo $config['min_point']; ?>" min="1" required>
                    <div class="help-text">선물 가능한 최소 포인트</div>
                </div>

                <div class="form-group">
                    <label class="form-label">페이지당 표시 개수</label>
                    <input type="number" name="per_page" class="form-control" value="<?php echo $config['per_page']; ?>" min="10" max="100" required>
                    <div class="help-text">내역/관리자 페이지 목록 개수</div>
                </div>
            </div>

            <div class="config-section">
            <div class="section-title">수수료 설정</div>
            <div class="section-desc">포인트 선물 시 수수료를 부과할 수 있습니다</div>

            <div class="form-group">
                <div class="checkbox-wrapper">
                    <input type="checkbox" name="use_commission" id="use_commission" class="checkbox-input" value="1" <?php echo $config['use_commission'] ? 'checked' : ''; ?>>
                    <label for="use_commission" class="checkbox-label">수수료 사용</label>
                </div>
                <div class="help-text">포인트 선물 시 수수료를 차감합니다</div>
            </div>

            <div class="form-group">
                <label class="form-label">수수료 타입</label>
                <select name="commission_type" class="form-control">
                    <option value="percent" <?php echo $config['commission_type'] == 'percent' ? 'selected' : ''; ?>>퍼센트 (%)</option>
                    <option value="fixed" <?php echo $config['commission_type'] == 'fixed' ? 'selected' : ''; ?>>고정 금액</option>
                </select>
                <div class="help-text">수수료 계산 방식을 선택합니다</div>
            </div>

            <div class="form-group">
                <label class="form-label">수수료 값</label>
                <input type="number" name="commission_value" class="form-control" value="<?php echo $config['commission_value']; ?>" min="0" required>
                <div class="help-text">퍼센트: 5 입력시 5% / 고정금액: 100 입력시 100P</div>
            </div>

            <div class="form-group">
                <label class="form-label">수수료 받는 계정</label>
                <input type="text" name="commission_receiver" class="form-control" value="<?php echo htmlspecialchars($config['commission_receiver']); ?>" placeholder="관리자 아이디" required>
                <div class="help-text">수수료를 받을 회원 아이디 (보통 admin 또는 관리자 계정)</div>
            </div>
        </div>
        </div>

        <div class="config-section full">
            <div class="section-title">쪽지 알림 설정</div>
            <div class="section-desc">포인트 선물 시 받는 사람에게 쪽지를 전송할 수 있습니다</div>

            <div class="form-group">
                <div class="checkbox-wrapper">
                    <input type="checkbox" name="send_memo" id="send_memo" class="checkbox-input" value="1" <?php echo $config['send_memo'] ? 'checked' : ''; ?>>
                    <label for="send_memo" class="checkbox-label">포인트 선물 시 쪽지 전송</label>
                </div>
                <div class="help-text">포인트를 선물하면 받는 사람에게 자동으로 쪽지가 전송됩니다</div>
            </div>

            <div class="form-group">
                <label class="form-label">쪽지 제목</label>
                <input type="text" name="memo_subject" id="memo_subject" class="form-control" value="<?php echo htmlspecialchars($config['memo_subject']); ?>" required>
                <div class="variable-tags">
                    <span class="variable-tag" onclick="insertText('memo_subject', '{sender_nick}')">{sender_nick}</span>
                    <span class="variable-tag" onclick="insertText('memo_subject', '{sender_id}')">{sender_id}</span>
                    <span class="variable-tag" onclick="insertText('memo_subject', '{point}')">{point}</span>
                </div>
                <div class="help-text">사용 가능한 변수를 클릭하면 자동으로 입력됩니다</div>
            </div>

            <div class="form-group">
                <label class="form-label">쪽지 내용</label>
                <textarea name="memo_content" id="memo_content" class="form-control" rows="4" required><?php echo htmlspecialchars($config['memo_content']); ?></textarea>
                <div class="variable-tags">
                    <span class="variable-tag" onclick="insertText('memo_content', '{sender_nick}')">{sender_nick}</span>
                    <span class="variable-tag" onclick="insertText('memo_content', '{sender_id}')">{sender_id}</span>
                    <span class="variable-tag" onclick="insertText('memo_content', '{point}')">{point}</span>
                    <span class="variable-tag" onclick="insertText('memo_content', '{message}')">{message}</span>
                </div>
                <div class="help-text">
                    {sender_nick}: 보낸 사람 닉네임<br>
                    {sender_id}: 보낸 사람 아이디<br>
                    {point}: 선물한 포인트<br>
                    {message}: 보낸 메시지
                </div>
            </div>
        </div>

        <button type="submit" class="btn-save">설정 저장</button>
    </form>
</div>

<script>
function insertText(fieldName, text) {
    const field = document.getElementById(fieldName);
    const cursorPos = field.selectionStart;
    const textBefore = field.value.substring(0, cursorPos);
    const textAfter = field.value.substring(cursorPos);
    field.value = textBefore + text + textAfter;
    field.focus();
    field.selectionStart = field.selectionEnd = cursorPos + text.length;
}
</script>

        </div>
    </main>
</div>

<?php
include_once(G5_PATH.'/_tail.php');
?>
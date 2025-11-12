<?php
include_once('../common.php');

// 로그인 체크
if (!$is_member) {
    // 테스트 계정 안내
    echo '<!DOCTYPE html>
<html lang="ko">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>포인트 선물 시스템 - 테스트</title>
</head>
<body style="margin: 0; padding: 20px; background: #fafafa; font-family: -apple-system, sans-serif;">
<div style="max-width: 500px; margin: 100px auto; background: #fff; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); padding: 40px; text-align: center; border: 1px solid #e5e5e5;">
    <div style="font-size: 32px; margin-bottom: 16px;">🎁</div>
    <h1 style="margin: 0 0 8px 0; font-size: 20px; font-weight: 700; color: #111;">포인트 선물 시스템</h1>
    <p style="margin: 0 0 24px 0; font-size: 13px; color: #999;">제작: 팬텀디자인</p>

    <div style="background: #fafafa; padding: 20px; border-radius: 6px; margin-bottom: 20px; text-align: left;">
        <div style="font-size: 12px; font-weight: 600; color: #666; margin-bottom: 12px;">테스트 계정 (2개)</div>
        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; font-size: 12px;">
            <div style="background: #fff; padding: 12px; border-radius: 4px; border: 1px solid #e5e5e5;">
                <div style="color: #999; font-size: 10px; margin-bottom: 4px;">계정 1</div>
                <div style="color: #111;"><strong>test</strong> / test1234</div>
                <div style="color: #16a34a; font-size: 11px; margin-top: 4px; font-weight: 600;">10,000,000P</div>
            </div>
            <div style="background: #fff; padding: 12px; border-radius: 4px; border: 1px solid #e5e5e5;">
                <div style="color: #999; font-size: 10px; margin-bottom: 4px;">계정 2</div>
                <div style="color: #111;"><strong>demo</strong> / demo1234</div>
                <div style="color: #3b82f6; font-size: 11px; margin-top: 4px; font-weight: 600;">10,000,000P</div>
            </div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px; margin-bottom: 12px;">
        <a href="'.G5_URL.'/pg/demo_login.php?id=test" style="display: block; background: #16a34a; color: #fff; padding: 12px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: 600; text-align: center;">test로 자동 로그인</a>
        <a href="'.G5_URL.'/pg/demo_login.php?id=demo" style="display: block; background: #3b82f6; color: #fff; padding: 12px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: 600; text-align: center;">demo로 자동 로그인</a>
    </div>

    <a href="'.G5_BBS_URL.'/login.php?url='.urlencode($_SERVER['REQUEST_URI']).'" style="display: block; background: #fff; color: #666; padding: 12px; border-radius: 6px; text-decoration: none; font-size: 12px; border: 1px solid #e5e5e5; text-align: center;">직접 로그인하기</a>
</div>
</body>
</html>';
    exit;
}

$g5['title'] = '포인트 선물';
include_once(G5_PATH.'/_head.php');

// 현재 회원의 포인트 조회
$my_point = get_point_sum($member['mb_id']);

// 수수료 설정 로드
$config_file = G5_DATA_PATH . '/point_gift_config.json';
$use_commission = false;
$commission_text = '';

if (file_exists($config_file)) {
    $config = json_decode(file_get_contents($config_file), true);
    if (!empty($config['use_commission'])) {
        $use_commission = true;
        if ($config['commission_type'] == 'percent') {
            $commission_text = '수수료 ' . $config['commission_value'] . '% 차감';
        } else {
            $commission_text = '수수료 ' . number_format($config['commission_value']) . 'P 차감';
        }
    }
}

// 공통 스타일
include_once(G5_PATH.'/pg/style.php');
?>

<style>
/* 포인트 선물 페이지 전용 스타일 */
.page-subtitle {
    font-size: 12px;
    color: #999;
    margin-bottom: 20px;
}
.my-point-info {
    background: #111;
    padding: 14px 16px;
    border-radius: 4px;
    margin-bottom: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.my-point-label {
    font-size: 11px;
    color: #ccc;
}
.my-point-value {
    font-size: 20px;
    font-weight: 700;
    color: #fff;
}
.form-group {
    margin-bottom: 16px;
    position: relative;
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
    font-size: 13px;
    border: 1px solid #ddd;
    border-radius: 4px;
    transition: border-color 0.2s;
    background: #fff;
    box-sizing: border-box;
}
.form-control:focus {
    outline: none;
    border-color: #000;
}
.autocomplete-wrapper {
    position: relative;
}
.autocomplete-results {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: #fff;
    border: 1px solid #ddd;
    border-top: none;
    border-radius: 0 0 4px 4px;
    max-height: 180px;
    overflow-y: auto;
    z-index: 1000;
    display: none;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}
.autocomplete-results.active {
    display: block;
}
.autocomplete-item {
    padding: 8px 10px;
    cursor: pointer;
    transition: background 0.15s;
    border-bottom: 1px solid #f5f5f5;
    font-size: 12px;
}
.autocomplete-item:hover {
    background: #f9f9f9;
}
.autocomplete-item strong {
    color: #111;
    font-weight: 600;
}
.autocomplete-item small {
    color: #999;
    margin-left: 6px;
    font-size: 11px;
}
.member-info {
    background: #f0fdf4;
    border: 1px solid #86efac;
    padding: 8px 10px;
    border-radius: 4px;
    margin-top: 6px;
    display: none;
}
.member-info.active {
    display: block;
}
.member-info-text {
    font-size: 12px;
    color: #166534;
    display: flex;
    align-items: center;
    gap: 6px;
}
.member-info-text:before {
    content: '✓';
    display: inline-block;
    width: 16px;
    height: 16px;
    background: #22c55e;
    color: #fff;
    border-radius: 50%;
    text-align: center;
    line-height: 16px;
    font-size: 10px;
}
.quick-point-btns {
    display: flex;
    gap: 5px;
    margin-top: 6px;
}
.quick-point-btn {
    flex: 1;
    padding: 6px;
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 4px;
    cursor: pointer;
    font-size: 11px;
    color: #666;
    transition: all 0.15s;
}
.quick-point-btn:hover {
    border-color: #000;
    color: #000;
}
.btn-submit {
    width: 100%;
    padding: 10px;
    background: #000;
    color: #fff;
    border: none;
    border-radius: 4px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    margin-top: 8px;
    transition: background 0.2s;
}
.btn-submit:hover:not(:disabled) {
    background: #333;
}
.btn-submit:disabled {
    background: #ccc;
    cursor: not-allowed;
}
.notice-box {
    background: #fff;
    border: 1px solid #e5e5e5;
    border-radius: 4px;
    padding: 0;
    margin-top: 20px;
    overflow: hidden;
}
.notice-title {
    font-size: 11px;
    font-weight: 600;
    color: #111;
    padding: 10px 12px;
    background: #f9f9f9;
    margin: 0;
    border-bottom: 1px solid #e5e5e5;
}
.notice-list {
    font-size: 11px;
    color: #666;
    line-height: 1.7;
    padding: 10px 12px 10px 26px;
    margin: 0;
}
.notice-list li {
    margin-bottom: 4px;
    position: relative;
}
.notice-list li:last-child {
    margin-bottom: 0;
}
.notice-list li:before {
    content: '•';
    position: absolute;
    left: -10px;
    color: #999;
}
.error-message {
    color: #dc2626;
    font-size: 11px;
    margin-top: 6px;
    display: none;
    padding: 6px 8px;
    background: #fef2f2;
    border-radius: 4px;
    border-left: 2px solid #dc2626;
}
</style>

<div class="pg-layout">
    <aside class="pg-sidebar">
        <nav class="pg-nav">
            <div class="pg-nav-title">포인트 선물</div>
            <a href="<?php echo G5_URL; ?>/pg/" class="active">선물하기</a>
            <a href="<?php echo G5_URL; ?>/pg/history.php">선물내역</a>
            <?php if ($member['mb_level'] >= 10) { ?>
            <a href="<?php echo G5_URL; ?>/pg/admin.php">관리자</a>
            <a href="<?php echo G5_URL; ?>/pg/config.php">설정</a>
            <?php } ?>
        </nav>

    </aside>

    <main class="pg-main">
        <?php include_once(G5_PATH.'/pg/live_status.php'); ?>

        <div class="pg-container">
    <div class="page-title">포인트 선물</div>
    <div class="page-subtitle">다른 회원에게 포인트를 선물해보세요</div>

    <div class="my-point-info">
        <div class="my-point-label">내 보유 포인트</div>
        <div class="my-point-value"><?php echo number_format($my_point); ?>P</div>
    </div>

    <form name="fpoint" id="fpoint" method="post" action="<?php echo G5_URL; ?>/pg/point_gift_update.php" onsubmit="return validateForm()">
        <div class="form-group">
            <label class="form-label">받는 사람</label>
            <div class="autocomplete-wrapper">
                <input type="text" name="recv_mb_id" id="recv_mb_id" class="form-control" placeholder="닉네임 또는 아이디를 입력하세요" autocomplete="off" required>
                <div id="autocomplete-results" class="autocomplete-results"></div>
            </div>
            <div id="member-info" class="member-info">
                <div class="member-info-text"></div>
            </div>
            <div id="recv_error" class="error-message"></div>
        </div>

        <div class="form-group">
            <label class="form-label">선물 포인트</label>
            <input type="number" name="point" id="point" class="form-control" placeholder="100P 이상 입력" min="100" required>
            <div class="quick-point-btns">
                <button type="button" class="quick-point-btn" onclick="setPoint(1000)">1,000P</button>
                <button type="button" class="quick-point-btn" onclick="setPoint(5000)">5,000P</button>
                <button type="button" class="quick-point-btn" onclick="setPoint(10000)">10,000P</button>
                <button type="button" class="quick-point-btn" onclick="setPoint(<?php echo $my_point; ?>)">전체</button>
            </div>
            <div id="point_error" class="error-message"></div>
        </div>

        <div class="form-group">
            <label class="form-label">메시지 (선택)</label>
            <textarea name="message" id="message" class="form-control" rows="3" placeholder="함께 보낼 메시지를 입력하세요"></textarea>
        </div>

        <button type="submit" class="btn-submit" id="submitBtn" disabled>포인트 선물하기</button>
    </form>

    <div class="notice-box">
        <div class="notice-title">안내사항</div>
        <ul class="notice-list">
            <li>최소 100포인트부터 선물이 가능합니다</li>
            <?php if ($use_commission) { ?>
            <li><?php echo $commission_text; ?>됩니다</li>
            <?php } ?>
            <li>자기 자신에게는 선물할 수 없습니다</li>
            <li>선물한 포인트는 취소할 수 없습니다</li>
            <li>선물 내역은 '선물내역' 메뉴에서 확인하세요</li>
        </ul>
    </div>

<script>
let memberChecked = false;
let selectedMemberId = '';
let autocompleteTimeout = null;

// 자동완성
document.getElementById('recv_mb_id').addEventListener('input', function() {
    const keyword = this.value.trim();
    memberChecked = false;
    selectedMemberId = '';
    document.getElementById('member-info').classList.remove('active');
    document.getElementById('recv_error').style.display = 'none';
    checkFormValid();

    clearTimeout(autocompleteTimeout);

    if (keyword.length < 2) {
        document.getElementById('autocomplete-results').classList.remove('active');
        return;
    }

    autocompleteTimeout = setTimeout(() => {
        fetch('<?php echo G5_URL; ?>/pg/autocomplete.php?keyword=' + encodeURIComponent(keyword))
            .then(response => response.json())
            .then(data => {
                const resultsDiv = document.getElementById('autocomplete-results');
                if (data.success && data.members.length > 0) {
                    resultsDiv.innerHTML = data.members.map(m =>
                        `<div class="autocomplete-item" onclick="selectMember('${m.mb_id}', '${m.mb_nick}')">
                            <strong>${m.mb_nick}</strong><small>(${m.mb_id})</small>
                        </div>`
                    ).join('');
                    resultsDiv.classList.add('active');
                } else {
                    resultsDiv.classList.remove('active');
                }
            });
    }, 300);
});

// 자동완성 선택
function selectMember(mbId, mbNick) {
    document.getElementById('recv_mb_id').value = mbId;
    document.getElementById('autocomplete-results').classList.remove('active');
    checkMember(mbId);
}

// 클릭 외부 영역 클릭시 자동완성 닫기
document.addEventListener('click', function(e) {
    if (!e.target.closest('.autocomplete-wrapper')) {
        document.getElementById('autocomplete-results').classList.remove('active');
    }
});

// 회원 확인
function checkMember(mbId) {
    const recvMbId = mbId || document.getElementById('recv_mb_id').value.trim();
    const myId = '<?php echo $member['mb_id']; ?>';

    if (!recvMbId) {
        return;
    }

    if (recvMbId === myId) {
        document.getElementById('recv_error').textContent = '자기 자신에게는 선물할 수 없습니다.';
        document.getElementById('recv_error').style.display = 'block';
        document.getElementById('member-info').classList.remove('active');
        memberChecked = false;
        selectedMemberId = '';
        checkFormValid();
        return;
    }

    fetch('<?php echo G5_URL; ?>/pg/point_gift_check.php?mb_id=' + encodeURIComponent(recvMbId))
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('member-info').querySelector('.member-info-text').innerHTML =
                    '<strong>' + data.mb_nick + '</strong>님에게 선물합니다';
                document.getElementById('member-info').classList.add('active');
                document.getElementById('recv_error').style.display = 'none';
                memberChecked = true;
                selectedMemberId = data.mb_id;
            } else {
                document.getElementById('recv_error').textContent = data.message;
                document.getElementById('recv_error').style.display = 'block';
                document.getElementById('member-info').classList.remove('active');
                memberChecked = false;
                selectedMemberId = '';
            }
            checkFormValid();
        });
}

// 빠른 포인트 설정
function setPoint(amount) {
    document.getElementById('point').value = amount;
    document.getElementById('point').dispatchEvent(new Event('input'));
}

// 포인트 입력 체크
document.getElementById('point').addEventListener('input', function() {
    const point = parseInt(this.value);
    const myPoint = <?php echo $my_point; ?>;
    const errorDiv = document.getElementById('point_error');

    if (point < 100) {
        errorDiv.textContent = '최소 100포인트부터 선물이 가능합니다.';
        errorDiv.style.display = 'block';
    } else if (point > myPoint) {
        errorDiv.textContent = '보유 포인트가 부족합니다.';
        errorDiv.style.display = 'block';
    } else {
        errorDiv.style.display = 'none';
    }

    checkFormValid();
});

// 폼 유효성 체크
function checkFormValid() {
    const point = parseInt(document.getElementById('point').value) || 0;
    const myPoint = <?php echo $my_point; ?>;
    const submitBtn = document.getElementById('submitBtn');

    if (memberChecked && point >= 100 && point <= myPoint) {
        submitBtn.disabled = false;
    } else {
        submitBtn.disabled = true;
    }
}

// 폼 제출
function validateForm() {
    const point = parseInt(document.getElementById('point').value);
    const myPoint = <?php echo $my_point; ?>;

    if (!memberChecked) {
        alert('받는 회원을 확인해주세요.');
        return false;
    }

    if (point < 100) {
        alert('최소 100포인트부터 선물이 가능합니다.');
        return false;
    }

    if (point > myPoint) {
        alert('보유 포인트가 부족합니다.');
        return false;
    }

    const memberNick = document.getElementById('member-info').querySelector('.member-info-text strong').textContent;
    if (!confirm(memberNick + '님에게 ' + point.toLocaleString() + '포인트를 선물하시겠습니까?')) {
        return false;
    }

    return true;
}
</script>

        </div>
    </main>
</div>

<?php
include_once(G5_PATH.'/_tail.php');
?>
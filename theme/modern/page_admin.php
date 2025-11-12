<?php
/**
 * Phantom Design Modern Theme - Page Management System
 * 테마 페이지 관리 시스템
 */
include_once('../../common.php');

if (!$is_admin) {
    alert('관리자만 접근 가능합니다.', G5_URL);
    exit;
}

// 테이블 자동 생성
$table_check = sql_query("SHOW TABLES LIKE 'g5_theme_pages'");
$table_exists = $table_check && sql_num_rows($table_check) > 0;

if (!$table_exists) {
    // 테이블 생성
    $create_sql = "CREATE TABLE IF NOT EXISTS `g5_theme_pages` (
      `tp_id` varchar(50) NOT NULL COMMENT '페이지 ID',
      `tp_category` varchar(20) NOT NULL DEFAULT 'company' COMMENT '카테고리',
      `tp_title` varchar(255) NOT NULL COMMENT '페이지 제목',
      `tp_subtitle` varchar(255) DEFAULT NULL COMMENT '부제목',
      `tp_content` longtext DEFAULT NULL COMMENT '내용',
      `tp_image1` varchar(255) DEFAULT NULL COMMENT '이미지1',
      `tp_image2` varchar(255) DEFAULT NULL COMMENT '이미지2',
      `tp_image3` varchar(255) DEFAULT NULL COMMENT '이미지3',
      `tp_data` longtext DEFAULT NULL COMMENT '추가 데이터 (JSON)',
      `tp_use` tinyint(1) DEFAULT 1 COMMENT '사용여부',
      `tp_order` int(11) DEFAULT 0 COMMENT '정렬순서',
      `tp_created_at` datetime DEFAULT NULL COMMENT '생성일시',
      `tp_updated_at` datetime DEFAULT NULL COMMENT '수정일시',
      PRIMARY KEY (`tp_id`),
      KEY `tp_category` (`tp_category`),
      KEY `tp_use` (`tp_use`),
      KEY `tp_order` (`tp_order`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='테마 페이지 관리'";

    sql_query($create_sql);

    // 기본 데이터 삽입
    $pages = [
        ['company_ceo', 'CEO 인사말', '대표이사 인사말', '<h3>안녕하십니까, Phantom Design 대표이사 홍길동입니다.</h3>
<p>저희 Phantom Design을 찾아주신 고객 여러분께 진심으로 감사드립니다.</p>
<p>저희는 2010년 설립 이래 고객의 가치를 최우선으로 생각하며 끊임없이 혁신하고 발전해왔습니다.</p>
<p>앞으로도 최고의 서비스와 품질로 고객 여러분의 성공 파트너가 되겠습니다.</p>
<p class="signature">Phantom Design 대표이사 <strong>홍길동</strong></p>', 0],
        ['company_history', '연혁', '우리의 발자취', '', 1],
        ['company_organization', '조직도', '우리의 조직 구성', '', 2],
        ['company_vision', '비전 및 목표', 'Vision & Mission', '<h3>Vision</h3>
<p>고객과 함께 성장하는 최고의 디지털 파트너</p>
<h3>Mission</h3>
<ul>
<li>고객 중심의 혁신적인 솔루션 제공</li>
<li>최고의 품질과 서비스 추구</li>
<li>지속적인 성장과 발전</li>
</ul>', 3],
        ['company_map', '오시는길', '찾아오시는 길', '', 4]
    ];

    foreach ($pages as $page) {
        $sql = "INSERT INTO g5_theme_pages (tp_id, tp_category, tp_title, tp_subtitle, tp_content, tp_use, tp_order, tp_created_at)
                VALUES ('{$page[0]}', 'company', '{$page[1]}', '{$page[2]}', '" . sql_real_escape_string($page[3]) . "', 1, {$page[4]}, NOW())";
        sql_query($sql);
    }
}

// 페이지 목록 가져오기
$pages_sql = "SELECT * FROM g5_theme_pages ORDER BY tp_order ASC, tp_id ASC";
$pages_result = sql_query($pages_sql);
$pages = [];
if ($pages_result) {
    while ($row = sql_fetch_array($pages_result)) {
        $pages[] = $row;
    }
}

// 페이지 정보 (한글명 매칭)
$page_info = [
    'company_ceo' => ['title' => 'CEO 인사말', 'icon' => 'fa-user-tie', 'type' => 'editor'],
    'company_history' => ['title' => '연혁', 'icon' => 'fa-history', 'type' => 'timeline'],
    'company_organization' => ['title' => '조직도', 'icon' => 'fa-sitemap', 'type' => 'image'],
    'company_vision' => ['title' => '비전 및 목표', 'icon' => 'fa-bullseye', 'type' => 'editor'],
    'company_map' => ['title' => '오시는길', 'icon' => 'fa-map-marker', 'type' => 'map']
];
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>페이지 관리 - Phantom Design</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Apple SD Gothic Neo', sans-serif;
    background: #f5f7fa;
    color: #333;
    line-height: 1.6;
}

.page_admin_wrap {
    max-width: 1400px;
    margin: 0 auto;
    padding: 30px 20px;
}

.admin_header {
    background: #fff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    margin-bottom: 30px;
}

.admin_header h1 {
    font-size: 28px;
    color: #1a1a1a;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 12px;
}

.admin_header h1 i {
    color: #007bff;
}

.admin_header p {
    color: #666;
    font-size: 14px;
}

.pages_grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 24px;
    margin-bottom: 30px;
}

.page_card {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    transition: all 0.3s;
    overflow: hidden;
}

.page_card:hover {
    box-shadow: 0 8px 24px rgba(0,0,0,0.12);
    transform: translateY(-4px);
}

.page_card_header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: #fff;
    padding: 24px;
}

.page_card_header h3 {
    font-size: 20px;
    margin-bottom: 6px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.page_card_header h3 i {
    font-size: 24px;
    opacity: 0.9;
}

.page_card_header .page_id {
    font-size: 12px;
    opacity: 0.8;
    font-weight: normal;
}

.page_card_body {
    padding: 24px;
}

.page_info {
    margin-bottom: 16px;
}

.page_info_item {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 8px;
    font-size: 13px;
    color: #666;
}

.page_info_item i {
    width: 16px;
    color: #999;
}

.page_status {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}

.page_status.active {
    background: #d4edda;
    color: #155724;
}

.page_status.inactive {
    background: #f8d7da;
    color: #721c24;
}

.page_actions {
    display: flex;
    gap: 8px;
    margin-top: 16px;
}

.btn {
    flex: 1;
    padding: 10px 16px;
    border: none;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    text-decoration: none;
}

.btn_primary {
    background: #007bff;
    color: #fff;
}

.btn_primary:hover {
    background: #0056b3;
    transform: translateY(-1px);
}

.btn_secondary {
    background: #6c757d;
    color: #fff;
}

.btn_secondary:hover {
    background: #545b62;
}

.btn_success {
    background: #28a745;
    color: #fff;
}

.btn_success:hover {
    background: #218838;
}

.admin_footer {
    text-align: center;
    padding: 30px;
    color: #666;
    font-size: 13px;
}

.admin_footer a {
    color: #007bff;
    text-decoration: none;
}

.admin_footer a:hover {
    text-decoration: underline;
}

.modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.7);
    z-index: 10000;
    overflow: auto;
    padding: 20px;
}

.modal.active {
    display: flex;
    align-items: center;
    justify-content: center;
}

.modal_content {
    background: #fff;
    border-radius: 12px;
    max-width: 900px;
    width: 100%;
    max-height: 90vh;
    overflow: auto;
}

.modal_header {
    padding: 24px;
    border-bottom: 1px solid #eee;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.modal_header h2 {
    font-size: 22px;
    color: #1a1a1a;
}

.modal_close {
    background: none;
    border: none;
    font-size: 28px;
    color: #999;
    cursor: pointer;
    padding: 0;
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.modal_close:hover {
    color: #333;
}

.modal_body {
    padding: 24px;
}

.form_group {
    margin-bottom: 20px;
}

.form_group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #333;
    font-size: 14px;
}

.form_control {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 14px;
    font-family: inherit;
}

.form_control:focus {
    outline: none;
    border-color: #007bff;
    box-shadow: 0 0 0 3px rgba(0,123,255,0.1);
}

textarea.form_control {
    min-height: 200px;
    resize: vertical;
}

.form_help {
    font-size: 12px;
    color: #666;
    margin-top: 4px;
}

@media (max-width: 768px) {
    .pages_grid {
        grid-template-columns: 1fr;
    }

    .page_actions {
        flex-direction: column;
    }

    .btn {
        width: 100%;
    }
}
    </style>
</head>
<body>
    <div class="page_admin_wrap">
        <div class="admin_header">
            <h1>
                <i class="fa fa-file-text-o"></i>
                페이지 관리
            </h1>
            <p>회사소개 페이지를 관리할 수 있습니다. 각 페이지의 내용을 수정하고 저장하세요.</p>
        </div>

        <div class="pages_grid">
            <?php foreach ($pages as $page) {
                $info = isset($page_info[$page['tp_id']]) ? $page_info[$page['tp_id']] : ['title' => $page['tp_title'], 'icon' => 'fa-file', 'type' => 'editor'];
            ?>
            <div class="page_card">
                <div class="page_card_header">
                    <h3>
                        <i class="fa <?php echo $info['icon']; ?>"></i>
                        <?php echo htmlspecialchars($page['tp_title']); ?>
                    </h3>
                    <div class="page_id"><?php echo $page['tp_id']; ?></div>
                </div>
                <div class="page_card_body">
                    <div class="page_info">
                        <div class="page_info_item">
                            <i class="fa fa-tag"></i>
                            <span><?php echo htmlspecialchars($page['tp_subtitle']); ?></span>
                        </div>
                        <div class="page_info_item">
                            <i class="fa fa-circle"></i>
                            <span class="page_status <?php echo $page['tp_use'] ? 'active' : 'inactive'; ?>">
                                <?php echo $page['tp_use'] ? '사용중' : '미사용'; ?>
                            </span>
                        </div>
                        <?php if ($page['tp_updated_at']) { ?>
                        <div class="page_info_item">
                            <i class="fa fa-clock-o"></i>
                            <span><?php echo date('Y-m-d H:i', strtotime($page['tp_updated_at'])); ?></span>
                        </div>
                        <?php } ?>
                    </div>
                    <div class="page_actions">
                        <button class="btn btn_primary" onclick="editPage('<?php echo $page['tp_id']; ?>')">
                            <i class="fa fa-edit"></i> 수정
                        </button>
                        <a href="<?php echo G5_THEME_URL; ?>/page/<?php echo $page['tp_id']; ?>.php" class="btn btn_secondary" target="_blank">
                            <i class="fa fa-external-link"></i> 보기
                        </a>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>

        <div class="admin_footer">
            <p>&copy; 2025 Phantom Design. All rights reserved. | <a href="<?php echo G5_URL; ?>">메인으로</a> | <a href="<?php echo G5_ADMIN_URL; ?>">관리자</a></p>
        </div>
    </div>

    <!-- 편집 모달 -->
    <div id="editModal" class="modal">
        <div class="modal_content">
            <div class="modal_header">
                <h2 id="modalTitle">페이지 수정</h2>
                <button class="modal_close" onclick="closeModal()">&times;</button>
            </div>
            <div class="modal_body">
                <form id="pageForm" method="post" action="<?php echo G5_THEME_URL; ?>/page_process.php">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="tp_id" id="edit_tp_id">

                    <div class="form_group">
                        <label>페이지 제목</label>
                        <input type="text" name="tp_title" id="edit_tp_title" class="form_control" required>
                    </div>

                    <div class="form_group">
                        <label>부제목</label>
                        <input type="text" name="tp_subtitle" id="edit_tp_subtitle" class="form_control">
                        <div class="form_help">페이지 상단에 표시될 부제목입니다.</div>
                    </div>

                    <div class="form_group">
                        <label>내용</label>
                        <textarea name="tp_content" id="edit_tp_content" class="form_control"></textarea>
                        <div class="form_help">HTML 코드를 입력할 수 있습니다.</div>
                    </div>

                    <div class="form_group">
                        <label>추가 데이터 (JSON)</label>
                        <textarea name="tp_data" id="edit_tp_data" class="form_control" style="min-height: 150px;"></textarea>
                        <div class="form_help">연혁, 조직도 등의 구조화된 데이터를 JSON 형식으로 입력하세요.</div>
                    </div>

                    <div class="form_group">
                        <label>
                            <input type="checkbox" name="tp_use" id="edit_tp_use" value="1">
                            사용
                        </label>
                    </div>

                    <div class="page_actions">
                        <button type="submit" class="btn btn_success">
                            <i class="fa fa-save"></i> 저장
                        </button>
                        <button type="button" class="btn btn_secondary" onclick="closeModal()">
                            <i class="fa fa-times"></i> 취소
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    const pagesData = <?php echo json_encode($pages); ?>;

    function editPage(pageId) {
        const page = pagesData.find(p => p.tp_id === pageId);
        if (!page) return;

        $('#edit_tp_id').val(page.tp_id);
        $('#edit_tp_title').val(page.tp_title);
        $('#edit_tp_subtitle').val(page.tp_subtitle || '');
        $('#edit_tp_content').val(page.tp_content || '');
        $('#edit_tp_data').val(page.tp_data || '');
        $('#edit_tp_use').prop('checked', page.tp_use == 1);

        $('#modalTitle').text(page.tp_title + ' 수정');
        $('#editModal').addClass('active');
    }

    function closeModal() {
        $('#editModal').removeClass('active');
    }

    // 모달 외부 클릭시 닫기
    $('#editModal').on('click', function(e) {
        if (e.target === this) {
            closeModal();
        }
    });

    // ESC 키로 닫기
    $(document).on('keyup', function(e) {
        if (e.key === 'Escape') {
            closeModal();
        }
    });

    // 폼 제출
    $('#pageForm').on('submit', function(e) {
        e.preventDefault();

        $.ajax({
            url: $(this).attr('action'),
            method: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    alert('저장되었습니다.');
                    location.reload();
                } else {
                    alert('오류: ' + (response.message || '저장 실패'));
                }
            },
            error: function() {
                alert('서버 오류가 발생했습니다.');
            }
        });
    });
    </script>
</body>
</html>

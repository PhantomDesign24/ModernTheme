<?php
/**
 * FAQ 관리 페이지 (모달용) - Modern Design
 */
include_once('../../../common.php');

if (!$is_admin) {
    die(json_encode(['error' => '관리자만 접근 가능합니다.']));
}

// 테이블 자동 생성 체크
$table_check = sql_query("SHOW TABLES LIKE 'g5_theme_faq'");
$table_exists = $table_check && sql_num_rows($table_check) > 0;

if (!$table_exists) {
    // 테이블 생성
    $create_sql = "CREATE TABLE IF NOT EXISTS `g5_theme_faq` (
      `faq_id` int(11) NOT NULL AUTO_INCREMENT,
      `faq_category` varchar(50) NOT NULL DEFAULT '' COMMENT '카테고리',
      `faq_question` text NOT NULL COMMENT '질문',
      `faq_answer` text NOT NULL COMMENT '답변',
      `faq_order` int(11) NOT NULL DEFAULT 0 COMMENT '정렬 순서',
      `faq_use` tinyint(1) NOT NULL DEFAULT 1 COMMENT '사용 여부',
      `faq_datetime` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '등록일',
      PRIMARY KEY (`faq_id`),
      KEY `faq_order` (`faq_order`),
      KEY `faq_use` (`faq_use`),
      KEY `faq_category` (`faq_category`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";

    sql_query($create_sql);

    // 기본 샘플 데이터 입력
    $sample_sql = "INSERT INTO `g5_theme_faq` (`faq_category`, `faq_question`, `faq_answer`, `faq_order`, `faq_use`) VALUES
    ('일반', '서비스 이용 방법이 궁금합니다.', '회원가입 후 로그인하시면 모든 서비스를 이용하실 수 있습니다. 자세한 내용은 이용가이드를 참고해주세요.', 1, 1),
    ('일반', '회원가입은 어떻게 하나요?', '상단의 회원가입 버튼을 클릭하신 후 필요한 정보를 입력하시면 됩니다. 이메일 인증 후 서비스를 이용하실 수 있습니다.', 2, 1),
    ('결제', '결제 수단은 어떤 것이 있나요?', '신용카드, 체크카드, 계좌이체, 가상계좌 등 다양한 결제 수단을 지원합니다.', 3, 1),
    ('기술', '모바일에서도 이용 가능한가요?', '네, 반응형 웹으로 제작되어 PC, 태블릿, 모바일 모든 기기에서 이용 가능합니다.', 4, 1)";

    sql_query($sample_sql);
}

// FAQ 목록 가져오기
$faq_sql = "SELECT * FROM g5_theme_faq ORDER BY faq_category ASC, faq_order ASC, faq_id ASC";
$faq_result = sql_query($faq_sql);

// 카테고리 목록
$category_sql = "SELECT DISTINCT faq_category FROM g5_theme_faq WHERE faq_use = 1 ORDER BY faq_category";
$category_result = sql_query($category_sql);
$categories = array();
while ($row = sql_fetch_array($category_result)) {
    $categories[] = $row['faq_category'];
}
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ 관리</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        * { 
            margin: 0; 
            padding: 0; 
            box-sizing: border-box; 
        }
        
        body { 
            font-family: "Pretendard Variable", Pretendard, -apple-system, BlinkMacSystemFont, system-ui, sans-serif;
            background: #fafafa;
            color: #1a1a1a;
        }

        /* Header - Clean */
        .admin_header {
            background: #fff;
            padding: 28px 32px;
            border-bottom: 1px solid #e8e8e8;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .admin_header h1 {
            font-size: 18px;
            font-weight: 600;
            color: #1a1a1a;
            letter-spacing: -0.3px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .admin_header h1 i {
            font-size: 16px;
            color: #666;
        }

        .btn_add {
            background: #000;
            color: #fff;
            border: none;
            padding: 10px 18px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s;
        }

        .btn_add:hover {
            background: #333;
            transform: translateY(-1px);
        }

        .btn_add i {
            font-size: 12px;
        }

        /* Content */
        .admin_content {
            padding: 24px 32px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .faq_list {
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid #e8e8e8;
        }

        /* FAQ Item - Modern & Clean */
        .faq_item {
            display: flex;
            align-items: center;
            padding: 20px 24px;
            border-bottom: 1px solid #f5f5f5;
            transition: background 0.2s;
        }

        .faq_item:hover {
            background: #fafafa;
        }

        .faq_item:last-child {
            border-bottom: none;
        }

        .faq_drag_handle {
            color: #d0d0d0;
            margin-right: 16px;
            font-size: 16px;
            cursor: grab;
            transition: color 0.2s;
        }

        .faq_drag_handle:hover {
            color: #999;
        }

        .faq_drag_handle:active {
            cursor: grabbing;
        }

        .faq_info {
            flex: 1;
        }

        .faq_category {
            display: inline-block;
            padding: 4px 10px;
            background: #f5f5f5;
            color: #666;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 600;
            margin-bottom: 8px;
            letter-spacing: -0.2px;
        }

        .faq_question {
            font-size: 14px;
            font-weight: 500;
            color: #1a1a1a;
            margin-bottom: 6px;
            letter-spacing: -0.2px;
        }

        .faq_answer {
            font-size: 12px;
            color: #999;
            margin-bottom: 6px;
            max-width: 600px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            line-height: 1.5;
        }

        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: 600;
            background: #f5f5f5;
            color: #999;
        }

        .faq_actions {
            display: flex;
            gap: 6px;
            margin-left: 16px;
        }

        .btn_icon {
            width: 32px;
            height: 32px;
            border: 1px solid #e8e8e8;
            background: #fff;
            border-radius: 6px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
            color: #666;
            font-size: 13px;
        }

        .btn_icon:hover {
            border-color: #000;
            color: #000;
            background: #fafafa;
        }

        .btn_icon.delete:hover {
            border-color: #000;
            color: #000;
            background: #f5f5f5;
        }

        /* Empty State */
        .empty_state {
            text-align: center;
            padding: 80px 20px;
        }

        .empty_state i {
            font-size: 40px;
            margin-bottom: 16px;
            color: #ddd;
        }

        .empty_state p {
            font-size: 13px;
            color: #999;
            line-height: 1.6;
        }

        /* Modal - Modern */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.4);
            z-index: 10000;
            align-items: center;
            justify-content: center;
        }

        .modal.active {
            display: flex;
        }

        .modal_content {
            background: #fff;
            border-radius: 12px;
            width: 90%;
            max-width: 560px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        }

        .modal_header {
            padding: 24px 28px;
            border-bottom: 1px solid #e8e8e8;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal_header h2 {
            font-size: 17px;
            font-weight: 600;
            color: #1a1a1a;
            letter-spacing: -0.3px;
        }

        .modal_close {
            background: none;
            border: none;
            font-size: 24px;
            color: #999;
            cursor: pointer;
            line-height: 1;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }

        .modal_close:hover {
            background: #f5f5f5;
            color: #333;
        }

        .modal_body {
            padding: 28px;
        }

        .form_group {
            margin-bottom: 24px;
        }

        .form_group:last-child {
            margin-bottom: 0;
        }

        .form_group label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: 600;
            color: #333;
            letter-spacing: -0.2px;
        }

        .form_group input[type="text"],
        .form_group textarea,
        .form_group select {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            font-size: 13px;
            font-family: inherit;
            transition: all 0.2s;
            color: #333;
        }

        .form_group input[type="text"]:focus,
        .form_group textarea:focus {
            outline: none;
            border-color: #000;
            background: #fafafa;
        }

        .form_group textarea {
            min-height: 120px;
            resize: vertical;
            line-height: 1.6;
        }

        .form_group .help_text {
            font-size: 11px;
            color: #999;
            margin-top: 6px;
        }

        .modal_footer {
            padding: 20px 28px;
            border-top: 1px solid #e8e8e8;
            display: flex;
            justify-content: flex-end;
            gap: 8px;
        }

        .btn {
            padding: 10px 18px;
            border: none;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn_primary {
            background: #000;
            color: #fff;
        }

        .btn_primary:hover {
            background: #333;
            transform: translateY(-1px);
        }

        .btn_secondary {
            background: #f5f5f5;
            color: #666;
        }

        .btn_secondary:hover {
            background: #e8e8e8;
            color: #333;
        }

        /* Toggle Switch - Modern */
        .toggle_switch {
            position: relative;
            display: inline-block;
            width: 44px;
            height: 24px;
        }

        .toggle_switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .toggle_slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #e0e0e0;
            transition: .3s;
            border-radius: 24px;
        }

        .toggle_slider:before {
            position: absolute;
            content: "";
            height: 18px;
            width: 18px;
            left: 3px;
            bottom: 3px;
            background-color: white;
            transition: .3s;
            border-radius: 50%;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        input:checked + .toggle_slider {
            background-color: #000;
        }

        input:checked + .toggle_slider:before {
            transform: translateX(20px);
        }

        .dragging {
            opacity: 0.5;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .admin_header {
                padding: 20px 20px;
            }

            .admin_header h1 {
                font-size: 16px;
            }

            .btn_add {
                padding: 9px 14px;
                font-size: 12px;
            }

            .admin_content {
                padding: 20px 16px;
            }

            .faq_item {
                padding: 16px 18px;
            }

            .faq_drag_handle {
                margin-right: 12px;
                font-size: 14px;
            }

            .faq_question {
                font-size: 13px;
            }

            .faq_answer {
                font-size: 11px;
            }

            .btn_icon {
                width: 30px;
                height: 30px;
                font-size: 12px;
            }

            .modal_content {
                border-radius: 8px;
            }

            .modal_header,
            .modal_body,
            .modal_footer {
                padding: 20px;
            }

            .modal_header h2 {
                font-size: 16px;
            }
        }
    </style>
</head>
<body>
    <div class="admin_header">
        <h1><i class="fas fa-question-circle"></i> FAQ 관리</h1>
        <button type="button" class="btn_add" onclick="openModal()">
            <i class="fas fa-plus"></i> 추가
        </button>
    </div>

    <div class="admin_content">
        <div class="faq_list" id="faqList">
            <?php if (sql_num_rows($faq_result) > 0) { ?>
                <?php while ($row = sql_fetch_array($faq_result)) { ?>
                <div class="faq_item" data-id="<?php echo $row['faq_id']; ?>">
                    <i class="fas fa-grip-vertical faq_drag_handle"></i>

                    <div class="faq_info">
                        <span class="faq_category"><?php echo htmlspecialchars($row['faq_category']); ?></span>
                        <div class="faq_question"><?php echo htmlspecialchars($row['faq_question']); ?></div>
                        <div class="faq_answer"><?php echo htmlspecialchars(strip_tags($row['faq_answer'])); ?></div>
                        <?php if (!$row['faq_use']) { ?>
                        <span class="badge">비활성</span>
                        <?php } ?>
                    </div>

                    <div class="faq_actions">
                        <button type="button" class="btn_icon" onclick="editItem(<?php echo $row['faq_id']; ?>)" title="편집">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button type="button" class="btn_icon delete" onclick="deleteItem(<?php echo $row['faq_id']; ?>)" title="삭제">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
                <?php } ?>
            <?php } else { ?>
                <div class="empty_state">
                    <i class="fas fa-question-circle"></i>
                    <p>등록된 FAQ가 없습니다.<br>새로운 FAQ를 추가해주세요.</p>
                </div>
            <?php } ?>
        </div>
    </div>

    <!-- FAQ 편집 모달 -->
    <div class="modal" id="faqModal">
        <div class="modal_content">
            <div class="modal_header">
                <h2 id="modalTitle">FAQ 추가</h2>
                <button type="button" class="modal_close" onclick="closeModal()">&times;</button>
            </div>
            <form id="faqForm">
                <input type="hidden" name="faq_id" id="faq_id">
                <input type="hidden" name="action" id="formAction" value="add">

                <div class="modal_body">
                    <div class="form_group">
                        <label>카테고리</label>
                        <input type="text" name="faq_category" id="faq_category" required list="categoryList" placeholder="카테고리를 입력하세요">
                        <datalist id="categoryList">
                            <?php foreach ($categories as $cat) { ?>
                            <option value="<?php echo htmlspecialchars($cat); ?>">
                            <?php } ?>
                        </datalist>
                        <p class="help_text">기존 카테고리를 선택하거나 새로 입력하세요</p>
                    </div>

                    <div class="form_group">
                        <label>질문</label>
                        <input type="text" name="faq_question" id="faq_question" required placeholder="질문을 입력하세요">
                    </div>

                    <div class="form_group">
                        <label>답변</label>
                        <textarea name="faq_answer" id="faq_answer" required placeholder="답변을 입력하세요"></textarea>
                        <p class="help_text">HTML 태그 사용 가능</p>
                    </div>

                    <div class="form_group">
                        <label>사용 여부</label>
                        <label class="toggle_switch">
                            <input type="checkbox" name="faq_use" id="faq_use" value="1" checked>
                            <span class="toggle_slider"></span>
                        </label>
                    </div>
                </div>

                <div class="modal_footer">
                    <button type="button" class="btn btn_secondary" onclick="closeModal()">취소</button>
                    <button type="submit" class="btn btn_primary">저장</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <script>
        // Sortable 초기화
        var faqList = document.getElementById('faqList');
        if (faqList && faqList.children.length > 0 && !faqList.querySelector('.empty_state')) {
            new Sortable(faqList, {
                animation: 150,
                handle: '.faq_drag_handle',
                onEnd: function(evt) {
                    updateOrder();
                }
            });
        }

        // 모달 열기
        function openModal() {
            $('#modalTitle').text('FAQ 추가');
            $('#faqForm')[0].reset();
            $('#formAction').val('add');
            $('#faq_id').val('');
            $('#faqModal').addClass('active');
        }

        // 모달 닫기
        function closeModal() {
            $('#faqModal').removeClass('active');
        }

        // 편집
        function editItem(id) {
            $.get('faq_process.php?action=get&id=' + id, function(data) {
                if (data.success) {
                    var item = data.item;
                    $('#modalTitle').text('FAQ 편집');
                    $('#formAction').val('edit');
                    $('#faq_id').val(item.faq_id);
                    $('#faq_category').val(item.faq_category);
                    $('#faq_question').val(item.faq_question);
                    $('#faq_answer').val(item.faq_answer);
                    $('#faq_use').prop('checked', item.faq_use == 1);
                    $('#faqModal').addClass('active');
                }
            }, 'json');
        }

        // 삭제
        function deleteItem(id) {
            if (!confirm('이 FAQ를 삭제하시겠습니까?')) return;

            $.post('faq_process.php', {
                action: 'delete',
                faq_id: id
            }, function(data) {
                if (data.success) {
                    alert('삭제되었습니다.');
                    location.reload();
                } else {
                    alert('삭제 실패: ' + data.message);
                }
            }, 'json');
        }

        // 순서 업데이트
        function updateOrder() {
            var orders = [];
            $('.faq_item').each(function(index) {
                orders.push({
                    id: $(this).data('id'),
                    order: index + 1
                });
            });

            $.post('faq_process.php', {
                action: 'order',
                orders: JSON.stringify(orders)
            }, function(data) {
                if (!data.success) {
                    alert('순서 변경 실패: ' + data.message);
                }
            }, 'json');
        }

        // 폼 제출
        $('#faqForm').on('submit', function(e) {
            e.preventDefault();

            $.ajax({
                url: 'faq_process.php',
                type: 'POST',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(data) {
                    if (data.success) {
                        alert('저장되었습니다.');
                        location.reload();
                    } else {
                        alert('저장 실패: ' + data.message);
                    }
                },
                error: function() {
                    alert('오류가 발생했습니다.');
                }
            });
        });

        // 모달 외부 클릭시 닫기
        $('#faqModal').on('click', function(e) {
            if (e.target.id === 'faqModal') {
                closeModal();
            }
        });
    </script>
</body>
</html>
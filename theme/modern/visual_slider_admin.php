<?php
/**
 * Visual Slider 관리 페이지 (모달용)
 */
include_once('../../common.php');

if (!$is_admin) {
    die(json_encode(['error' => '관리자만 접근 가능합니다.']));
}

// 테이블 자동 생성 체크
$table_check = sql_query("SHOW TABLES LIKE 'g5_visual_slider'");
$table_exists = $table_check && sql_num_rows($table_check) > 0;

if (!$table_exists) {
    // 테이블 생성
    $create_sql = "CREATE TABLE IF NOT EXISTS `g5_visual_slider` (
      `vs_id` int(11) NOT NULL AUTO_INCREMENT,
      `vs_type` varchar(20) NOT NULL DEFAULT 'image' COMMENT '슬라이드 타입: image, youtube',
      `vs_title` varchar(255) NOT NULL DEFAULT '' COMMENT '슬라이드 제목',
      `vs_desc` text COMMENT '슬라이드 설명',
      `vs_image` varchar(255) DEFAULT NULL COMMENT '이미지 경로',
      `vs_youtube_id` varchar(50) DEFAULT NULL COMMENT '유튜브 비디오 ID',
      `vs_youtube_start` int(11) DEFAULT 0 COMMENT '유튜브 시작 시간(초)',
      `vs_link` varchar(255) DEFAULT NULL COMMENT '링크 URL',
      `vs_link_text` varchar(100) DEFAULT NULL COMMENT '링크 버튼 텍스트',
      `vs_order` int(11) NOT NULL DEFAULT 0 COMMENT '정렬 순서',
      `vs_use` tinyint(1) NOT NULL DEFAULT 1 COMMENT '사용 여부',
      `vs_datetime` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '등록일',
      PRIMARY KEY (`vs_id`),
      KEY `vs_order` (`vs_order`),
      KEY `vs_use` (`vs_use`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";

    sql_query($create_sql);

    // 기본 샘플 데이터 입력
    $sample_sql = "INSERT INTO `g5_visual_slider` (`vs_type`, `vs_title`, `vs_desc`, `vs_youtube_id`, `vs_youtube_start`, `vs_link`, `vs_link_text`, `vs_order`, `vs_use`) VALUES
    ('youtube', 'Phantom Design', '프로페셔널한 웹 솔루션으로<br>비즈니스의 가치를 높입니다', 'wjQq0nSGS28', 16523, '".G5_BBS_URL."/board.php?bo_table=qa', '프로젝트 문의', 1, 1)";

    sql_query($sample_sql);
}

// 슬라이더 전역 설정 테이블 생성
$config_check = sql_query("SHOW TABLES LIKE 'g5_visual_slider_config'");
$config_exists = $config_check && sql_num_rows($config_check) > 0;

if (!$config_exists) {
    $config_create_sql = "CREATE TABLE IF NOT EXISTS `g5_visual_slider_config` (
      `vsc_id` int(11) NOT NULL AUTO_INCREMENT,
      `vsc_effect` varchar(20) NOT NULL DEFAULT 'fade' COMMENT '슬라이드 효과: slide, fade, cube, coverflow, flip',
      `vsc_autoplay` tinyint(1) NOT NULL DEFAULT 1 COMMENT '자동재생 여부',
      `vsc_delay` int(11) NOT NULL DEFAULT 5000 COMMENT '자동재생 지연시간(ms)',
      `vsc_speed` int(11) NOT NULL DEFAULT 1000 COMMENT '전환 속도(ms)',
      `vsc_loop` tinyint(1) NOT NULL DEFAULT 1 COMMENT '무한 반복',
      PRIMARY KEY (`vsc_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";

    sql_query($config_create_sql);

    // 기본 설정 입력
    $config_insert_sql = "INSERT INTO `g5_visual_slider_config` (`vsc_effect`, `vsc_autoplay`, `vsc_delay`, `vsc_speed`, `vsc_loop`) VALUES
    ('fade', 1, 5000, 1000, 1)";

    sql_query($config_insert_sql);
}

// 슬라이더 설정 가져오기
$config_sql = "SELECT * FROM g5_visual_slider_config LIMIT 1";
$config_result = sql_query($config_sql);
$slider_config = sql_fetch_array($config_result);
if (!$slider_config) {
    $slider_config = [
        'vsc_effect' => 'fade',
        'vsc_autoplay' => 1,
        'vsc_delay' => 5000,
        'vsc_speed' => 1000,
        'vsc_loop' => 1
    ];
}

// 슬라이더 목록 가져오기
$slider_sql = "SELECT * FROM g5_visual_slider ORDER BY vs_order ASC, vs_id ASC";
$slider_result = sql_query($slider_sql);
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visual Slider 관리</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Noto Sans KR', -apple-system, sans-serif; background: #f5f5f5; }

        .admin_header {
            background: #fff;
            padding: 20px 30px;
            border-bottom: 1px solid #e0e0e0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .admin_header h1 {
            font-size: 20px;
            font-weight: 600;
            color: #333;
        }

        .btn_add_slide {
            background: #007bff;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: background 0.3s;
        }

        .btn_add_slide:hover {
            background: #0056b3;
        }

        .admin_content {
            padding: 30px;
        }

        .slider_list {
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .slider_item {
            display: flex;
            align-items: center;
            padding: 20px;
            border-bottom: 1px solid #e0e0e0;
            transition: background 0.2s;
            cursor: move;
        }

        .slider_item:hover {
            background: #f9f9f9;
        }

        .slider_item:last-child {
            border-bottom: none;
        }

        .slider_drag_handle {
            color: #999;
            margin-right: 15px;
            font-size: 18px;
            cursor: grab;
        }

        .slider_drag_handle:active {
            cursor: grabbing;
        }

        .slider_preview {
            width: 120px;
            height: 70px;
            background: #333;
            border-radius: 5px;
            overflow: hidden;
            margin-right: 20px;
            position: relative;
            flex-shrink: 0;
        }

        .slider_preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .slider_preview.youtube::after {
            content: '\f167';
            font-family: 'Font Awesome 5 Brands';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: #fff;
            font-size: 30px;
            opacity: 0.8;
        }

        .slider_info {
            flex: 1;
        }

        .slider_title {
            font-size: 16px;
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }

        .slider_desc {
            font-size: 13px;
            color: #666;
            margin-bottom: 8px;
        }

        .slider_meta {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 11px;
            font-weight: 600;
        }

        .badge.youtube {
            background: #ff0000;
            color: #fff;
        }

        .badge.image {
            background: #28a745;
            color: #fff;
        }

        .badge.inactive {
            background: #6c757d;
            color: #fff;
        }

        .slider_actions {
            display: flex;
            gap: 8px;
            margin-left: 20px;
        }

        .btn_icon {
            width: 36px;
            height: 36px;
            border: 1px solid #ddd;
            background: #fff;
            border-radius: 5px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }

        .btn_icon:hover {
            border-color: #007bff;
            color: #007bff;
        }

        .btn_icon.delete:hover {
            border-color: #dc3545;
            color: #dc3545;
        }

        .empty_state {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }

        .empty_state i {
            font-size: 48px;
            margin-bottom: 20px;
            opacity: 0.3;
        }

        /* 슬라이드 편집 모달 */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            z-index: 10000;
            align-items: center;
            justify-content: center;
        }

        .modal.active {
            display: flex;
        }

        .modal_content {
            background: #fff;
            border-radius: 8px;
            width: 90%;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal_header {
            padding: 20px 30px;
            border-bottom: 1px solid #e0e0e0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal_header h2 {
            font-size: 18px;
            font-weight: 600;
        }

        .modal_close {
            background: none;
            border: none;
            font-size: 24px;
            color: #999;
            cursor: pointer;
            line-height: 1;
        }

        .modal_body {
            padding: 30px;
        }

        .form_group {
            margin-bottom: 20px;
        }

        .form_group label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 600;
            color: #333;
        }

        .form_group input[type="text"],
        .form_group input[type="number"],
        .form_group textarea,
        .form_group select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            font-family: inherit;
        }

        .form_group textarea {
            min-height: 80px;
            resize: vertical;
        }

        .form_group .help_text {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
        }

        .type_selector {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .type_option {
            flex: 1;
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }

        .type_option.active {
            border-color: #007bff;
            background: #e7f3ff;
        }

        .type_option i {
            font-size: 32px;
            margin-bottom: 10px;
            display: block;
        }

        .type_option.youtube i {
            color: #ff0000;
        }

        .type_option.image i {
            color: #28a745;
        }

        .image_upload_area {
            border: 2px dashed #ddd;
            border-radius: 8px;
            padding: 30px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }

        .image_upload_area:hover {
            border-color: #007bff;
            background: #f8f9fa;
        }

        .image_preview {
            max-width: 100%;
            max-height: 200px;
            margin-top: 15px;
            border-radius: 5px;
        }

        .modal_footer {
            padding: 20px 30px;
            border-top: 1px solid #e0e0e0;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn_primary {
            background: #007bff;
            color: #fff;
        }

        .btn_primary:hover {
            background: #0056b3;
        }

        .btn_secondary {
            background: #6c757d;
            color: #fff;
        }

        .btn_secondary:hover {
            background: #545b62;
        }

        .toggle_switch {
            position: relative;
            display: inline-block;
            width: 50px;
            height: 26px;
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
            background-color: #ccc;
            transition: .4s;
            border-radius: 26px;
        }

        .toggle_slider:before {
            position: absolute;
            content: "";
            height: 20px;
            width: 20px;
            left: 3px;
            bottom: 3px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }

        input:checked + .toggle_slider {
            background-color: #007bff;
        }

        input:checked + .toggle_slider:before {
            transform: translateX(24px);
        }

        .dragging {
            opacity: 0.5;
        }
    </style>
</head>
<body>
    <div class="admin_header">
        <h1><i class="fas fa-images"></i> Visual Slider 관리</h1>
        <div style="display: flex; gap: 10px;">
            <button type="button" class="btn_add_slide" style="background: #6c757d;" onclick="openConfigModal()">
                <i class="fas fa-cog"></i> 슬라이더 설정
            </button>
            <button type="button" class="btn_add_slide" onclick="openSlideModal()">
                <i class="fas fa-plus"></i> 슬라이드 추가
            </button>
        </div>
    </div>

    <div class="admin_content">
        <div class="slider_list" id="sliderList">
            <?php if (sql_num_rows($slider_result) > 0) { ?>
                <?php while ($row = sql_fetch_array($slider_result)) { ?>
                <div class="slider_item" data-id="<?php echo $row['vs_id']; ?>" draggable="true">
                    <i class="fas fa-grip-vertical slider_drag_handle"></i>

                    <div class="slider_preview <?php echo $row['vs_type']; ?>">
                        <?php if ($row['vs_type'] == 'image' && $row['vs_image']) { ?>
                            <img src="<?php echo $row['vs_image']; ?>" alt="">
                        <?php } ?>
                    </div>

                    <div class="slider_info">
                        <div class="slider_title"><?php echo htmlspecialchars($row['vs_title']); ?></div>
                        <div class="slider_desc"><?php echo htmlspecialchars(strip_tags($row['vs_desc'])); ?></div>
                        <div class="slider_meta">
                            <span class="badge <?php echo $row['vs_type']; ?>">
                                <?php echo $row['vs_type'] == 'youtube' ? 'YouTube' : 'Image'; ?>
                            </span>
                            <?php if (!$row['vs_use']) { ?>
                            <span class="badge inactive">비활성</span>
                            <?php } ?>
                        </div>
                    </div>

                    <div class="slider_actions">
                        <button type="button" class="btn_icon" onclick="editSlide(<?php echo $row['vs_id']; ?>)" title="편집">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button type="button" class="btn_icon delete" onclick="deleteSlide(<?php echo $row['vs_id']; ?>)" title="삭제">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
                <?php } ?>
            <?php } else { ?>
                <div class="empty_state">
                    <i class="fas fa-images"></i>
                    <p>등록된 슬라이드가 없습니다.<br>새로운 슬라이드를 추가해주세요.</p>
                </div>
            <?php } ?>
        </div>
    </div>

    <!-- 슬라이드 편집 모달 -->
    <div class="modal" id="slideModal">
        <div class="modal_content">
            <div class="modal_header">
                <h2 id="modalTitle">슬라이드 추가</h2>
                <button type="button" class="modal_close" onclick="closeSlideModal()">&times;</button>
            </div>
            <form id="slideForm" enctype="multipart/form-data">
                <input type="hidden" name="vs_id" id="vs_id">
                <input type="hidden" name="action" id="formAction" value="add">

                <div class="modal_body">
                    <!-- 타입 선택 -->
                    <div class="type_selector">
                        <div class="type_option image active" onclick="selectType('image')">
                            <i class="fas fa-image"></i>
                            <div>이미지</div>
                        </div>
                        <div class="type_option youtube" onclick="selectType('youtube')">
                            <i class="fab fa-youtube"></i>
                            <div>유튜브</div>
                        </div>
                    </div>
                    <input type="hidden" name="vs_type" id="vs_type" value="image">

                    <!-- 이미지 업로드 영역 -->
                    <div id="imageFields">
                        <div class="form_group">
                            <label>이미지</label>
                            <div class="image_upload_area" onclick="document.getElementById('imageFile').click()">
                                <i class="fas fa-cloud-upload-alt" style="font-size: 32px; color: #999; margin-bottom: 10px;"></i>
                                <p>클릭하여 이미지 업로드</p>
                                <p class="help_text">권장 크기: 1920x1080px</p>
                            </div>
                            <input type="file" id="imageFile" name="image_file" accept="image/*" style="display: none;" onchange="previewImage(this)">
                            <img id="imagePreview" class="image_preview" style="display: none;">
                            <input type="hidden" name="existing_image" id="existing_image">
                        </div>
                    </div>

                    <!-- 유튜브 입력 영역 -->
                    <div id="youtubeFields" style="display: none;">
                        <div class="form_group">
                            <label>유튜브 비디오 ID</label>
                            <input type="text" name="vs_youtube_id" id="vs_youtube_id" placeholder="예: dQw4w9WgXcQ">
                            <p class="help_text">URL: https://www.youtube.com/watch?v=<strong>비디오ID</strong></p>
                        </div>
                        <div class="form_group">
                            <label>시작 시간 (초)</label>
                            <input type="number" name="vs_youtube_start" id="vs_youtube_start" value="0" min="0">
                            <p class="help_text">비디오 시작 지점 (기본값: 0)</p>
                        </div>
                    </div>

                    <!-- 공통 필드 -->
                    <div class="form_group">
                        <label>제목</label>
                        <input type="text" name="vs_title" id="vs_title" required>
                    </div>

                    <div class="form_group">
                        <label>설명</label>
                        <textarea name="vs_desc" id="vs_desc"></textarea>
                        <p class="help_text">HTML 태그 사용 가능 (예: &lt;br&gt;)</p>
                    </div>

                    <div class="form_group">
                        <label>링크 URL</label>
                        <input type="text" name="vs_link" id="vs_link" placeholder="예: /bbs/board.php?bo_table=qa">
                    </div>

                    <div class="form_group">
                        <label>링크 버튼 텍스트</label>
                        <input type="text" name="vs_link_text" id="vs_link_text" placeholder="예: 프로젝트 문의">
                    </div>

                    <div class="form_group">
                        <label>사용 여부</label>
                        <label class="toggle_switch">
                            <input type="checkbox" name="vs_use" id="vs_use" value="1" checked>
                            <span class="toggle_slider"></span>
                        </label>
                    </div>
                </div>

                <div class="modal_footer">
                    <button type="button" class="btn btn_secondary" onclick="closeSlideModal()">취소</button>
                    <button type="submit" class="btn btn_primary">저장</button>
                </div>
            </form>
        </div>
    </div>

    <!-- 슬라이더 설정 모달 -->
    <div class="modal" id="configModal">
        <div class="modal_content">
            <div class="modal_header">
                <h2>슬라이더 효과 설정</h2>
                <button type="button" class="modal_close" onclick="closeConfigModal()">&times;</button>
            </div>
            <form id="configForm">
                <input type="hidden" name="action" value="save_config">

                <div class="modal_body">
                    <div class="form_group">
                        <label>전환 효과</label>
                        <select name="vsc_effect" id="vsc_effect" style="padding: 12px;">
                            <option value="slide" <?php echo $slider_config['vsc_effect'] == 'slide' ? 'selected' : ''; ?>>슬라이드 (좌우 이동)</option>
                            <option value="fade" <?php echo $slider_config['vsc_effect'] == 'fade' ? 'selected' : ''; ?>>페이드 (서서히 전환)</option>
                            <option value="cube" <?php echo $slider_config['vsc_effect'] == 'cube' ? 'selected' : ''; ?>>큐브 (3D 회전)</option>
                            <option value="coverflow" <?php echo $slider_config['vsc_effect'] == 'coverflow' ? 'selected' : ''; ?>>커버플로우 (3D 슬라이드)</option>
                            <option value="flip" <?php echo $slider_config['vsc_effect'] == 'flip' ? 'selected' : ''; ?>>플립 (뒤집기)</option>
                        </select>
                        <p class="help_text">슬라이드 전환 시 적용될 효과를 선택하세요</p>
                    </div>

                    <div class="form_group">
                        <label style="display: flex; align-items: center; gap: 10px;">
                            <span>자동 재생</span>
                            <label class="toggle_switch" style="margin: 0;">
                                <input type="checkbox" name="vsc_autoplay" id="vsc_autoplay" value="1" <?php echo $slider_config['vsc_autoplay'] ? 'checked' : ''; ?>>
                                <span class="toggle_slider"></span>
                            </label>
                        </label>
                        <p class="help_text">슬라이드가 자동으로 전환됩니다</p>
                    </div>

                    <div class="form_group" id="delayGroup">
                        <label>재생 간격 (초)</label>
                        <input type="number" name="vsc_delay" id="vsc_delay" value="<?php echo $slider_config['vsc_delay'] / 1000; ?>" min="1" max="60" step="0.5">
                        <p class="help_text">각 슬라이드가 표시되는 시간 (1~60초)</p>
                    </div>

                    <div class="form_group">
                        <label>전환 속도 (초)</label>
                        <input type="number" name="vsc_speed" id="vsc_speed" value="<?php echo $slider_config['vsc_speed'] / 1000; ?>" min="0.1" max="5" step="0.1">
                        <p class="help_text">슬라이드 전환 애니메이션 속도 (0.1~5초)</p>
                    </div>

                    <div class="form_group">
                        <label style="display: flex; align-items: center; gap: 10px;">
                            <span>무한 반복</span>
                            <label class="toggle_switch" style="margin: 0;">
                                <input type="checkbox" name="vsc_loop" id="vsc_loop" value="1" <?php echo $slider_config['vsc_loop'] ? 'checked' : ''; ?>>
                                <span class="toggle_slider"></span>
                            </label>
                        </label>
                        <p class="help_text">마지막 슬라이드 후 첫 번째로 돌아갑니다</p>
                    </div>

                    <div style="padding: 15px; background: #f8f9fa; border-radius: 5px; margin-top: 20px;">
                        <strong style="display: block; margin-bottom: 8px;">💡 효과별 특징:</strong>
                        <ul style="font-size: 13px; color: #666; margin-left: 20px; line-height: 1.8;">
                            <li><strong>슬라이드:</strong> 기본적인 좌우 슬라이딩 효과</li>
                            <li><strong>페이드:</strong> 부드러운 페이드 인/아웃 (추천)</li>
                            <li><strong>큐브:</strong> 3D 큐브 회전 효과 (모던한 느낌)</li>
                            <li><strong>커버플로우:</strong> 애플 스타일 3D 슬라이드</li>
                            <li><strong>플립:</strong> 카드 뒤집기 효과</li>
                        </ul>
                    </div>
                </div>

                <div class="modal_footer">
                    <button type="button" class="btn btn_secondary" onclick="closeConfigModal()">취소</button>
                    <button type="submit" class="btn btn_primary">저장</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <script>
        // Sortable 초기화 (드래그 앤 드롭)
        var sliderList = document.getElementById('sliderList');
        if (sliderList && sliderList.children.length > 0 && !sliderList.querySelector('.empty_state')) {
            new Sortable(sliderList, {
                animation: 150,
                handle: '.slider_drag_handle',
                onEnd: function(evt) {
                    updateOrder();
                }
            });
        }

        // 타입 선택
        function selectType(type) {
            $('#vs_type').val(type);
            $('.type_option').removeClass('active');
            $('.type_option.' + type).addClass('active');

            if (type === 'image') {
                $('#imageFields').show();
                $('#youtubeFields').hide();
            } else {
                $('#imageFields').hide();
                $('#youtubeFields').show();
            }
        }

        // 이미지 미리보기
        function previewImage(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#imagePreview').attr('src', e.target.result).show();
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        // 모달 열기
        function openSlideModal() {
            $('#modalTitle').text('슬라이드 추가');
            $('#slideForm')[0].reset();
            $('#formAction').val('add');
            $('#vs_id').val('');
            $('#imagePreview').hide();
            selectType('image');
            $('#slideModal').addClass('active');
        }

        // 모달 닫기
        function closeSlideModal() {
            $('#slideModal').removeClass('active');
        }

        // 슬라이드 편집
        function editSlide(id) {
            $.get('visual_slider_process.php?action=get&id=' + id, function(data) {
                if (data.success) {
                    var slide = data.slide;
                    $('#modalTitle').text('슬라이드 편집');
                    $('#formAction').val('edit');
                    $('#vs_id').val(slide.vs_id);
                    $('#vs_title').val(slide.vs_title);
                    $('#vs_desc').val(slide.vs_desc);
                    $('#vs_link').val(slide.vs_link);
                    $('#vs_link_text').val(slide.vs_link_text);
                    $('#vs_use').prop('checked', slide.vs_use == 1);

                    selectType(slide.vs_type);

                    if (slide.vs_type === 'youtube') {
                        $('#vs_youtube_id').val(slide.vs_youtube_id);
                        $('#vs_youtube_start').val(slide.vs_youtube_start);
                    } else {
                        if (slide.vs_image) {
                            $('#imagePreview').attr('src', slide.vs_image).show();
                            $('#existing_image').val(slide.vs_image);
                        }
                    }

                    $('#slideModal').addClass('active');
                }
            }, 'json');
        }

        // 슬라이드 삭제
        function deleteSlide(id) {
            if (!confirm('이 슬라이드를 삭제하시겠습니까?')) return;

            $.post('visual_slider_process.php', {
                action: 'delete',
                vs_id: id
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
            $('.slider_item').each(function(index) {
                orders.push({
                    id: $(this).data('id'),
                    order: index + 1
                });
            });

            $.post('visual_slider_process.php', {
                action: 'order',
                orders: JSON.stringify(orders)
            }, function(data) {
                if (!data.success) {
                    alert('순서 변경 실패: ' + data.message);
                }
            }, 'json');
        }

        // 폼 제출
        $('#slideForm').on('submit', function(e) {
            e.preventDefault();

            var formData = new FormData(this);

            $.ajax({
                url: 'visual_slider_process.php',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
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
        $('#slideModal').on('click', function(e) {
            if (e.target.id === 'slideModal') {
                closeSlideModal();
            }
        });

        // 슬라이더 설정 모달 열기
        function openConfigModal() {
            $('#configModal').addClass('active');
        }

        // 슬라이더 설정 모달 닫기
        function closeConfigModal() {
            $('#configModal').removeClass('active');
        }

        // 슬라이더 설정 저장
        $('#configForm').on('submit', function(e) {
            e.preventDefault();

            $.ajax({
                url: 'visual_slider_process.php',
                type: 'POST',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(data) {
                    if (data.success) {
                        alert('설정이 저장되었습니다.\n메인 페이지를 새로고침하면 적용됩니다.');
                        closeConfigModal();
                    } else {
                        alert('저장 실패: ' + data.message);
                    }
                },
                error: function() {
                    alert('오류가 발생했습니다.');
                }
            });
        });

        // 설정 모달 외부 클릭시 닫기
        $('#configModal').on('click', function(e) {
            if (e.target.id === 'configModal') {
                closeConfigModal();
            }
        });
    </script>
</body>
</html>

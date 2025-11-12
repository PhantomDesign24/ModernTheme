<style>
/* 공통 스타일 */
body {
    background: #fafafa;
}

/* 레이아웃 */
.pg-layout {
    display: flex;
    max-width: 1200px;
    margin: 20px auto;
    gap: 20px;
    align-items: flex-start;
}

/* 사이드바 */
.pg-sidebar {
    width: 220px;
    flex-shrink: 0;
}
.pg-nav {
    background: #fff;
    border-radius: 8px;
    border: 1px solid #e5e5e5;
    padding: 12px 8px;
    position: sticky;
    top: 20px;
    margin-bottom: 20px;
}
.pg-nav-title {
    font-size: 13px;
    font-weight: 600;
    color: #111;
    padding: 8px 12px;
    margin-bottom: 4px;
}
.pg-nav a {
    display: block;
    padding: 8px 12px;
    color: #666;
    text-decoration: none;
    border-radius: 4px;
    font-size: 12px;
    transition: all 0.15s;
    margin-bottom: 2px;
}
.pg-nav a:hover {
    background: #fafafa;
    color: #111;
}
.pg-nav a.active {
    background: #111;
    color: #fff;
}

/* 메인 콘텐츠 */
.pg-main {
    flex: 1;
    min-width: 0;
}

/* 컨테이너 공통 */
.pg-container {
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    padding: 24px;
    border: 1px solid #e5e5e5;
}

/* 페이지 타이틀 */
.page-title {
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 20px;
    color: #111;
}

/* 폼 요소 공통 */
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
textarea.form-control {
    resize: vertical;
    font-family: inherit;
}

/* 버튼 공통 */
.btn {
    padding: 8px 16px;
    border: none;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
    text-decoration: none;
    display: inline-block;
    text-align: center;
}
.btn-primary {
    background: #000;
    color: #fff;
}
.btn-primary:hover:not(:disabled) {
    background: #333;
}
.btn-primary:disabled {
    background: #ccc;
    cursor: not-allowed;
}
.btn-success {
    background: #16a34a;
    color: #fff;
}
.btn-success:hover {
    background: #15803d;
}

/* 통계 카드 */
.stats-grid {
    display: grid;
    gap: 8px;
    margin-bottom: 20px;
}
.stats-grid.col-3 {
    grid-template-columns: repeat(3, 1fr);
}
.stats-grid.col-4 {
    grid-template-columns: repeat(4, 1fr);
}
.stat-card {
    background: #fafafa;
    padding: 12px;
    border-radius: 4px;
    text-align: center;
    border: 1px solid #e5e5e5;
}
.stat-label {
    font-size: 11px;
    color: #999;
    margin-bottom: 6px;
}
.stat-value {
    font-size: 18px;
    font-weight: 700;
    color: #111;
}
.stat-value.sent, .stat-value.minus {
    color: #dc2626;
}
.stat-value.received, .stat-value.plus {
    color: #16a34a;
}

/* 에러 메시지 */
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

/* 안내 박스 */
.notice-box {
    background: #fafafa;
    border: 1px solid #e5e5e5;
    border-radius: 4px;
    padding: 12px 14px;
    margin-top: 20px;
}
.notice-title {
    font-size: 11px;
    font-weight: 600;
    color: #666;
    margin-bottom: 8px;
}
.notice-list {
    font-size: 11px;
    color: #999;
    line-height: 1.6;
    padding-left: 16px;
    margin: 0;
}
.notice-list li {
    margin-bottom: 3px;
}

/* 페이징 */
.pagination {
    display: flex;
    justify-content: center;
    gap: 4px;
    margin-top: 20px;
}
.pagination a, .pagination span {
    padding: 6px 10px;
    border: 1px solid #e5e5e5;
    border-radius: 4px;
    text-decoration: none;
    color: #666;
    font-size: 12px;
    min-width: 32px;
    text-align: center;
    transition: all 0.2s;
}
.pagination a:hover {
    background: #fafafa;
    border-color: #000;
}
.pagination .current {
    background: #000;
    color: #fff;
    border-color: #000;
}

/* 빈 상태 */
.empty-state {
    text-align: center;
    padding: 40px 20px;
    color: #999;
    font-size: 13px;
}
.empty-state-icon {
    font-size: 36px;
    margin-bottom: 12px;
}

/* 테이블 */
.data-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 16px;
}
.data-table th {
    background: #fafafa;
    padding: 8px 10px;
    text-align: left;
    font-size: 11px;
    font-weight: 600;
    color: #666;
    border-bottom: 1px solid #e5e5e5;
    border-top: 1px solid #e5e5e5;
}
.data-table td {
    padding: 8px 10px;
    border-bottom: 1px solid #f5f5f5;
    font-size: 12px;
    color: #333;
}
.data-table tr:hover {
    background: #fafafa;
}

/* 도움말 텍스트 */
.help-text {
    font-size: 11px;
    color: #999;
    margin-top: 6px;
    line-height: 1.5;
}
</style>

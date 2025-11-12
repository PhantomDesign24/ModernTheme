<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>쿠팡 장바구니 관리 시스템</title>
    
    <!-- Bootstrap CSS 비동기 로드 -->
    <link rel="preload" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"></noscript>
    
    <!-- Bootstrap Icons 비동기 로드 -->
    <link rel="preload" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"></noscript>
    
    <!-- 중요 CSS 인라인 -->
    <style>
        /* ===================================
         * 전역 스타일
         * ===================================
         */
        /* 기본 설정 */
        body {
            background-color: #f8f9fa;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }
        
        /* ===================================
         * 헤더 스타일
         * ===================================
         */
        /* 헤더 컨테이너 */
        .site-header {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            color: white;
            padding: 2rem 0;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        /* 헤더 제목 */
        .site-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        /* ===================================
         * 카드 스타일
         * ===================================
         */
        /* 카드 컨테이너 */
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0,0,0,0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 25px rgba(0,0,0,0.15);
        }
        
        /* 카드 헤더 */
        .card-header {
            background-color: #f8f9fa;
            border-bottom: 2px solid #e9ecef;
            font-weight: 600;
            padding: 1.25rem;
        }
        
        /* ===================================
         * 입력 폼 스타일
         * ===================================
         */
        /* 입력 그룹 */
        .input-group {
            margin-bottom: 1rem;
        }
        
        .input-group-text {
            background-color: #fff;
            border-right: none;
        }
        
        .form-control {
            border-left: none;
            padding-left: 0;
        }
        
        .form-control:focus {
            box-shadow: none;
            border-color: #0066cc;
        }
        
        /* ===================================
         * 버튼 스타일
         * ===================================
         */
        /* 기본 버튼 */
        .btn {
            border-radius: 8px;
            padding: 0.75rem 1.5rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-primary {
            background-color: #0066cc;
            border-color: #0066cc;
        }
        
        .btn-primary:hover {
            background-color: #0052a3;
            border-color: #0052a3;
            transform: translateY(-2px);
        }
        
        /* ===================================
         * 결과 표시 영역
         * ===================================
         */
        /* 결과 컨테이너 */
        .result-container {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 1.5rem;
            margin-top: 1rem;
        }
        
        /* 알림 메시지 */
        .alert {
            border-radius: 10px;
            border: none;
        }
        
        /* ===================================
         * 로딩 애니메이션
         * ===================================
         */
        /* 로딩 스피너 */
        .loading-spinner {
            display: none;
            text-align: center;
            padding: 2rem;
        }
        
        .spinner-border {
            width: 3rem;
            height: 3rem;
        }
    </style>
</head>
<body>
    <!-- ===================================
     * 헤더 섹션
     * ===================================
     -->
    <header class="site-header">
        <div class="container">
            <h1 class="site-title">
                <i class="bi bi-cart-check-fill"></i> 쿠팡 장바구니 관리 시스템
            </h1>
            <p class="mb-0">관리자 계정으로 상품의 최대 구매 가능 수량을 확인합니다</p>
        </div>
    </header>

    <!-- ===================================
     * 메인 컨텐츠
     * ===================================
     -->
    <main class="container my-5">
        <div class="row">
            <!-- 로그인 카드 -->
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="bi bi-person-lock"></i> 관리자 로그인
                        </h5>
                    </div>
                    <div class="card-body">
                        <form id="loginForm">
                            <!-- 이메일 입력 -->
                            <div class="input-group mb-3">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="bi bi-envelope text-primary"></i>
                                </span>
                                <input type="email" class="form-control border-start-0" 
                                       id="email" name="email" 
                                       placeholder="이메일 주소를 입력하세요" required>
                            </div>
                            
                            <!-- 비밀번호 입력 -->
                            <div class="input-group mb-3">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="bi bi-key text-primary"></i>
                                </span>
                                <input type="password" class="form-control border-start-0" 
                                       id="password" name="password" 
                                       placeholder="비밀번호를 입력하세요" required>
                            </div>
                            
                            <!-- 로그인 버튼 -->
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-box-arrow-in-right"></i> 로그인
                            </button>
                        </form>
                        
                        <!-- 인증번호 입력 영역 -->
                        <div id="authCodeSection" style="display: none;" class="mt-3">
                            <div class="alert alert-warning">
                                <i class="bi bi-shield-lock"></i> 인증번호가 발송되었습니다
                                <br><small>휴대폰으로 받은 인증번호를 입력해주세요</small>
                            </div>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="bi bi-123 text-primary"></i>
                                </span>
                                <input type="text" class="form-control border-start-0" 
                                       id="authCode" placeholder="인증번호 6자리"
                                       maxlength="6" pattern="\d{4,6}">
                                <button class="btn btn-primary" onclick="submitAuthCode()">
                                    확인
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- 상품 확인 카드 -->
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="bi bi-search"></i> 상품 정보 확인
                        </h5>
                    </div>
                    <div class="card-body">
                        <form id="checkForm">
                            <!-- 상품 URL 입력 -->
                            <div class="input-group mb-3">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="bi bi-link-45deg text-primary"></i>
                                </span>
                                <input type="url" class="form-control border-start-0" 
                                       id="productUrl" name="productUrl" 
                                       placeholder="쿠팡 상품 URL을 입력하세요">
                            </div>
                            
                            <div class="text-center my-2">
                                <small class="text-muted">또는</small>
                            </div>
                            
                            <!-- 상품 ID 입력 -->
                            <div class="input-group mb-3">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="bi bi-hash text-primary"></i>
                                </span>
                                <input type="text" class="form-control border-start-0" 
                                       id="productId" name="productId" 
                                       placeholder="상품 ID를 입력하세요 (예: 1234567890)"
                                       pattern="\d+">
                            </div>
                            
                            <!-- 확인 버튼 -->
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-check-circle"></i> 수량 확인
                            </button>
                        </form>
                        
                        <!-- 결과 표시 영역 -->
                        <div id="productResult" class="result-container" style="display: none;">
                            <h6 class="fw-bold mb-3">상품 정보</h6>
                            <div id="productInfo"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- 세션 상태 표시 -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0">
                                    <i class="bi bi-info-circle"></i> 현재 세션 상태
                                </h6>
                                <small class="text-muted">마지막 확인: <span id="lastCheck">-</span></small>
                            </div>
                            <div id="sessionStatus" class="badge bg-secondary">
                                확인 중...
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- 로딩 표시 -->
        <div class="loading-spinner">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">처리 중...</span>
            </div>
            <p class="mt-3">처리 중입니다. 잠시만 기다려주세요...</p>
        </div>
    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- 메인 스크립트 -->
    <script>
    // ===================================
    // 전역 변수
    // ===================================
    let isProcessing = false;
    
    // ===================================
    // 초기화
    // ===================================
    document.addEventListener('DOMContentLoaded', function() {
        checkSessionStatus();
        setInterval(checkSessionStatus, 60000); // 1분마다 세션 체크
        
        // 폼 이벤트 바인딩
        document.getElementById('loginForm').addEventListener('submit', handleLogin);
        document.getElementById('checkForm').addEventListener('submit', handleCheck);
    });
    
    // ===================================
    // 로그인 처리
    // ===================================
    async function handleLogin(e) {
        e.preventDefault();
        if (isProcessing) return;
        
        isProcessing = true;
        showLoading(true);
        
        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;
        
        try {
            const response = await fetch('api/login.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({email, password})
            });
            
            const result = await response.json();
            
            if (result.needAuth) {
                document.getElementById('authCodeSection').style.display = 'block';
                if (result.authRequested) {
                    showAlert('인증번호가 발송되었습니다. 휴대폰을 확인해주세요', 'success');
                } else {
                    showAlert('인증이 필요합니다. 수동으로 인증번호를 요청해주세요', 'warning');
                }
            } else if (result.success) {
                showAlert('로그인 성공!', 'success');
                checkSessionStatus();
                document.getElementById('loginForm').reset();
            } else {
                showAlert(result.message || '로그인 실패', 'danger');
            }
        } catch (error) {
            showAlert('서버 오류가 발생했습니다', 'danger');
        } finally {
            isProcessing = false;
            showLoading(false);
        }
    }
    
    // ===================================
    // 인증번호 제출
    // ===================================
    async function submitAuthCode() {
        const authCode = document.getElementById('authCode').value;
        if (!authCode) {
            showAlert('인증번호를 입력해주세요', 'warning');
            return;
        }
        
        showLoading(true);
        
        try {
            const response = await fetch('api/auth.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({authCode})
            });
            
            const result = await response.json();
            
            if (result.success) {
                showAlert('인증 성공!', 'success');
                document.getElementById('authCodeSection').style.display = 'none';
                checkSessionStatus();
            } else {
                showAlert('인증 실패', 'danger');
            }
        } catch (error) {
            showAlert('서버 오류가 발생했습니다', 'danger');
        } finally {
            showLoading(false);
        }
    }
    
    // ===================================
    // 상품 확인
    // ===================================
    async function handleCheck(e) {
        e.preventDefault();
        if (isProcessing) return;
        
        isProcessing = true;
        showLoading(true);
        
        const productUrl = document.getElementById('productUrl').value;
        const productId = document.getElementById('productId').value;
        
        // URL과 ID 둘 다 없으면 에러
        if (!productUrl && !productId) {
            showAlert('상품 URL 또는 ID를 입력해주세요', 'warning');
            isProcessing = false;
            showLoading(false);
            return;
        }
        
        try {
            let response;
            
            // 상품 ID가 있으면 ID로 확인
            if (productId) {
                response = await fetch('api/check_by_id.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({productId: productId})
                });
            } else {
                // URL로 확인
                response = await fetch('api/check.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({url: productUrl})
                });
            }
            
            const result = await response.json();
            
            if (result.success) {
                displayProductInfo(result);
            } else {
                showAlert(result.message || '상품 정보를 가져올 수 없습니다', 'danger');
            }
        } catch (error) {
            showAlert('서버 오류가 발생했습니다', 'danger');
        } finally {
            isProcessing = false;
            showLoading(false);
        }
    }
    
    // ===================================
    // 상품 정보 표시
    // ===================================
    function displayProductInfo(data) {
        const infoHtml = `
            <div class="mb-2">
                <strong>상품명:</strong> ${data.product_name}
            </div>
            <div class="mb-2">
                <strong>가격:</strong> ${data.price}
            </div>
            <div class="alert alert-success mt-3">
                <h5 class="alert-heading mb-0">
                    <i class="bi bi-box-seam"></i> 최대 구매 가능 수량: ${data.max_quantity}개
                </h5>
            </div>
        `;
        
        document.getElementById('productInfo').innerHTML = infoHtml;
        document.getElementById('productResult').style.display = 'block';
    }
    
    // ===================================
    // 세션 상태 확인
    // ===================================
    async function checkSessionStatus() {
        try {
            const response = await fetch('api/session.php');
            const result = await response.json();
            
            const statusEl = document.getElementById('sessionStatus');
            const lastCheckEl = document.getElementById('lastCheck');
            
            if (result.valid) {
                statusEl.className = 'badge bg-success';
                statusEl.textContent = '활성';
            } else {
                statusEl.className = 'badge bg-danger';
                statusEl.textContent = '만료됨';
            }
            
            lastCheckEl.textContent = new Date().toLocaleString('ko-KR');
        } catch (error) {
            console.error('세션 체크 오류:', error);
        }
    }
    
    // ===================================
    // 유틸리티 함수
    // ===================================
    function showLoading(show) {
        document.querySelector('.loading-spinner').style.display = show ? 'block' : 'none';
    }
    
    function showAlert(message, type) {
        const alertHtml = `
            <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
        
        const container = document.querySelector('main');
        const tempDiv = document.createElement('div');
        tempDiv.innerHTML = alertHtml;
        container.insertBefore(tempDiv.firstChild, container.firstChild);
        
        setTimeout(() => {
            const alert = container.querySelector('.alert');
            if (alert) alert.remove();
        }, 5000);
    }
    </script>
</body>
</html>
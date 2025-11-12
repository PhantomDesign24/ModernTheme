#!/usr/bin/env python3
import undetected_chromedriver as uc
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC
import time
import json
import sys
import os
import random

def add_to_cart_vpn(product_id):
    """VPN 환경에서 최적화된 장바구니 담기"""
    
    options = uc.ChromeOptions()
    # 서버 환경을 위한 필수 옵션
    options.add_argument('--headless=new')  # 새로운 headless 모드
    options.add_argument('--no-sandbox')
    options.add_argument('--disable-dev-shm-usage')
    options.add_argument('--disable-gpu')
    options.add_argument('--disable-features=VizDisplayCompositor')
    options.add_argument('--window-size=1920,1080')
    
    # 메모리 관련 설정
    options.add_argument('--memory-pressure-off')
    options.add_argument('--disable-background-timer-throttling')
    options.add_argument('--disable-renderer-backgrounding')
    options.add_argument('--disable-features=TranslateUI')
    options.add_argument('--disable-ipc-flooding-protection')
    
    # 네트워크 관련 설정
    options.add_argument('--disable-background-networking')
    options.add_argument('--disable-default-apps')
    options.add_argument('--disable-sync')
    
    # 봇 감지 회피 설정
    options.add_argument('--disable-blink-features=AutomationControlled')
    
    # User-Agent 설정
    options.add_argument('user-agent=Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36')
    
    driver = None
    try:
        print("1. Chrome 시작...")
        # Chrome 바이너리 경로 명시
        options.binary_location = '/usr/bin/google-chrome-stable'
        
        # 드라이버 생성 - ChromeDriver 경로를 올바르게 지정
        driver = uc.Chrome(
            options=options,
            driver_executable_path='/usr/local/bin/chromedriver'  # 올바른 ChromeDriver 경로
        )
        driver.set_page_load_timeout(60)
        wait = WebDriverWait(driver, 30)
        
        # JavaScript 속성 수정 (봇 감지 회피)
        driver.execute_script("""
            Object.defineProperty(navigator, 'webdriver', {
                get: () => undefined
            });
        """)
        
        print("✅ Chrome 시작 성공!")
        
        # 1단계: 쿠팡 메인 페이지 접속
        print("\n2. 쿠팡 메인 페이지 접속...")
        driver.get('https://www.coupang.com')
        time.sleep(random.uniform(3, 5))
        
        # 쿠키 로드
        cookie_file = 'cookies.json'
        if os.path.exists(cookie_file):
            print("\n3. 쿠키 로드...")
            with open(cookie_file, 'r') as f:
                cookies = json.load(f)
            
            for cookie in cookies:
                try:
                    # 쿠키 도메인 확인 및 수정
                    if 'sameSite' in cookie:
                        del cookie['sameSite']
                    driver.add_cookie(cookie)
                except Exception as e:
                    print(f"   쿠키 추가 실패: {e}")
            
            # 페이지 새로고침
            driver.refresh()
            time.sleep(random.uniform(3, 5))
            print("✅ 쿠키 로드 완료")
        
        # 2단계: 검색으로 접근 (더 자연스러운 방법)
        print(f"\n4. 상품 페이지 접속 (ID: {product_id})...")
        
        # 방법 1: 직접 URL 접근 (driver.get 사용)
        product_url = f"https://www.coupang.com/vp/products/{product_id}"
        driver.get(product_url)
        
        # 페이지 로드 대기
        print("5. 페이지 로딩 대기...")
        max_wait = 30
        start_time = time.time()
        
        while time.time() - start_time < max_wait:
            try:
                # 현재 상태 확인
                current_url = driver.current_url
                page_title = driver.title
                
                print(f"   현재 URL: {current_url}")
                print(f"   페이지 제목: {page_title}")
                
                # 에러 페이지 체크
                if 'chrome-error' in current_url or 'ERR_' in driver.page_source:
                    print("   ❌ 에러 페이지 감지")
                    
                    # 방법 2: 검색을 통한 접근
                    print("\n   검색을 통한 접근 시도...")
                    driver.get('https://www.coupang.com')
                    time.sleep(random.uniform(2, 4))
                    
                    # 검색창 찾기
                    try:
                        search_input = wait.until(EC.presence_of_element_located(
                            (By.CSS_SELECTOR, 'input[type="search"], input[name="q"], #headerSearchKeyword')
                        ))
                        search_input.clear()
                        search_input.send_keys(product_id)
                        search_input.submit()
                        time.sleep(random.uniform(3, 5))
                    except:
                        print("   검색창을 찾을 수 없습니다")
                    
                    # 다시 상품 페이지로
                    driver.get(product_url)
                    time.sleep(random.uniform(3, 5))
                
                # 상품 정보 확인
                product_info = driver.execute_script("""
                    return {
                        hasProduct: !!document.querySelector('.prod-buy-header__title, h2.prod-buy-header__title'),
                        productName: document.querySelector('.prod-buy-header__title, h2.prod-buy-header__title')?.textContent?.trim(),
                        hasCartButton: !!document.querySelector('.prod-cart-btn, .prod-buy-btn__cart, button[class*="cart"]'),
                        hasPrice: !!document.querySelector('.total-price, .prod-price'),
                        pageLoaded: document.readyState === 'complete'
                    };
                """)
                
                if product_info['hasProduct'] and product_info['productName']:
                    print(f"\n   ✅ 상품 발견: {product_info['productName']}")
                    print(f"   장바구니 버튼: {'있음' if product_info['hasCartButton'] else '없음'}")
                    print(f"   가격 정보: {'있음' if product_info['hasPrice'] else '없음'}")
                    break
                
                time.sleep(2)
                
            except Exception as e:
                print(f"   대기 중... ({str(e)[:50]})")
                time.sleep(2)
        
        # 스크린샷 저장
        driver.save_screenshot(f"page_loaded_{product_id}.png")
        
        # 장바구니 담기
        print("\n6. 장바구니 담기 시도...")
        
        # 여러 셀렉터 시도
        cart_selectors = [
            '.prod-cart-btn',
            '.prod-buy-btn__cart',
            'button[class*="cart"]',
            'button[class*="Cart"]',
            '//button[contains(text(), "장바구니")]',
            '//button[contains(@class, "cart")]'
        ]
        
        cart_added = False
        for selector in cart_selectors:
            try:
                if selector.startswith('//'):
                    # XPath
                    cart_btn = driver.find_element(By.XPATH, selector)
                else:
                    # CSS Selector
                    cart_btn = driver.find_element(By.CSS_SELECTOR, selector)
                
                # 버튼이 보이는지 확인
                if cart_btn.is_displayed() and cart_btn.is_enabled():
                    # 스크롤하여 버튼이 보이도록
                    driver.execute_script("arguments[0].scrollIntoView({block: 'center'});", cart_btn)
                    time.sleep(1)
                    
                    # 클릭
                    cart_btn.click()
                    print("   ✅ 장바구니 버튼 클릭!")
                    cart_added = True
                    break
                    
            except Exception as e:
                continue
        
        if cart_added:
            time.sleep(3)
            
            # 결과 확인
            result = driver.execute_script("""
                return {
                    hasModal: !!document.querySelector('.modal, .popup, [class*="modal"], [class*="popup"]'),
                    hasToast: !!document.querySelector('.toast, [class*="toast"]'),
                    cartCount: document.querySelector('.cart-count, .mycart-count')?.textContent
                };
            """)
            
            print(f"\n7. 결과:")
            print(f"   모달/팝업: {'표시됨' if result['hasModal'] else '없음'}")
            print(f"   토스트 메시지: {'표시됨' if result['hasToast'] else '없음'}")
            print(f"   장바구니 수량: {result['cartCount'] if result['cartCount'] else '확인 불가'}")
            
            driver.save_screenshot(f"cart_result_{product_id}.png")
            return True
        else:
            print("   ❌ 장바구니 버튼을 찾을 수 없습니다")
            
            # 페이지 구조 디버깅
            debug_info = driver.execute_script("""
                const buttons = Array.from(document.querySelectorAll('button')).slice(0, 20);
                return {
                    buttonTexts: buttons.map(b => b.textContent.trim()).filter(t => t.length > 0),
                    hasProduct: !!document.querySelector('.prod-buy-header__title'),
                    currentUrl: window.location.href,
                    pageHTML: document.body.innerHTML.substring(0, 500)
                };
            """)
            
            print("\n   디버그 정보:")
            print(f"   현재 URL: {debug_info['currentUrl']}")
            print(f"   상품 페이지: {'예' if debug_info['hasProduct'] else '아니오'}")
            print(f"   발견된 버튼들: {debug_info['buttonTexts'][:5]}")
            
            return False
        
    except Exception as e:
        print(f"\n❌ 오류: {str(e)}")
        import traceback
        traceback.print_exc()
        return False
        
    finally:
        if driver:
            driver.quit()
            print("\n브라우저 종료")

if __name__ == "__main__":
    if len(sys.argv) < 2:
        print("사용법: python3 add_to_cart.py <상품ID>")
        sys.exit(1)
    
    product_id = sys.argv[1]
    success = add_to_cart_vpn(product_id)
    
    if success:
        print("\n✅ 장바구니 담기 성공!")
    else:
        print("\n❌ 장바구니 담기 실패!")
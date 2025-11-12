#!/usr/bin/env python3
import undetected_chromedriver as uc
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC
import time
import json
import sys
import os
import requests

class CoupangCartManager:
    def __init__(self, headless=True):
        options = uc.ChromeOptions()
        if headless:
            options.add_argument('--headless')
        options.add_argument('--no-sandbox')
        options.add_argument('--disable-dev-shm-usage')
        options.add_argument('--disable-gpu')
        options.add_argument('--window-size=1920,1080')
        options.add_argument('--lang=ko-KR')
        options.add_argument('--disable-http2')
        options.add_argument('--user-agent=Mozilla/5.0 (iPhone; CPU iPhone OS 14_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/14.0 Mobile/15E148 Safari/604.1')
        
        self.driver = uc.Chrome(options=options, version_main=138)
        self.wait = WebDriverWait(self.driver, 20)
        self.cookie_file = os.path.join(os.path.dirname(__file__), 'cookies.json')
    
    def load_cookies(self):
        """저장된 쿠키 로드"""
        if os.path.exists(self.cookie_file):
            self.driver.get('https://www.coupang.com')
            time.sleep(2)
            
            with open(self.cookie_file, 'r') as f:
                cookies = json.load(f)
            
            for cookie in cookies:
                try:
                    self.driver.add_cookie(cookie)
                except:
                    continue
            
            self.driver.refresh()
            time.sleep(2)
            return True
        return False
    
    def add_to_cart(self, product_id):
        """상품을 장바구니에 추가"""
        try:
            # 쿠키 로드
            if not self.load_cookies():
                return {"success": False, "message": "로그인이 필요합니다"}
            
            # 상품 페이지로 이동
            product_url = f"https://www.coupang.com/vp/products/{product_id}"
            print(f"상품 페이지 접속: {product_url}")
            self.driver.get(product_url)
            time.sleep(3)
            
            # 장바구니 버튼 찾기
            cart_button_selectors = [
                "button[class*='add-to-cart']",
                "button[class*='cart']",
                "button[data-react-unit-type='add-to-cart']",
                "//button[contains(text(), '장바구니')]",
                "//button[contains(text(), '카트')]"
            ]
            
            cart_button = None
            for selector in cart_button_selectors:
                try:
                    if selector.startswith("//"):
                        cart_button = self.driver.find_element(By.XPATH, selector)
                    else:
                        cart_button = self.driver.find_element(By.CSS_SELECTOR, selector)
                    if cart_button.is_displayed():
                        break
                except:
                    continue
            
            if cart_button:
                cart_button.click()
                print("✅ 장바구니에 추가됨")
                time.sleep(2)
                return {"success": True, "message": "장바구니에 추가되었습니다"}
            else:
                return {"success": False, "message": "장바구니 버튼을 찾을 수 없습니다"}
                
        except Exception as e:
            return {"success": False, "message": f"오류: {str(e)}"}
    
    def get_cart_data(self):
        """모바일 장바구니 API 호출"""
        try:
            # 모바일 장바구니 페이지로 이동
            print("모바일 장바구니 페이지 접속...")
            self.driver.get('https://m.coupang.com/nm/cart')
            time.sleep(3)
            
            # 쿠키 가져오기
            cookies = self.driver.get_cookies()
            cookie_dict = {c['name']: c['value'] for c in cookies}
            
            # 세션 생성
            session = requests.Session()
            for name, value in cookie_dict.items():
                session.cookies.set(name, value)
            
            # API 헤더 설정
            headers = {
                'User-Agent': 'Mozilla/5.0 (iPhone; CPU iPhone OS 14_0 like Mac OS X) AppleWebKit/605.1.15',
                'Accept': 'application/json',
                'Accept-Language': 'ko-KR,ko;q=0.9',
                'Referer': 'https://m.coupang.com/nm/cart',
                'X-Requested-With': 'XMLHttpRequest'
            }
            
            # 장바구니 API 엔드포인트 (예시)
            api_urls = [
                'https://m.coupang.com/nm/api/cart/items',
                'https://m.coupang.com/nm/cart/api/items',
                'https://api.coupang.com/cart/v2/items'
            ]
            
            for api_url in api_urls:
                try:
                    response = session.get(api_url, headers=headers)
                    if response.status_code == 200:
                        return response.json()
                except:
                    continue
            
            # API 호출 실패 시 페이지에서 데이터 추출
            return self.extract_cart_data_from_page()
            
        except Exception as e:
            print(f"장바구니 데이터 가져오기 실패: {e}")
            return None
    
    def extract_cart_data_from_page(self):
        """페이지에서 직접 장바구니 데이터 추출"""
        try:
            # JavaScript로 데이터 추출
            cart_data = self.driver.execute_script("""
                // React 컴포넌트에서 데이터 찾기
                var cartData = null;
                
                // 방법 1: window 객체에서 찾기
                if (window.__INITIAL_STATE__) {
                    cartData = window.__INITIAL_STATE__.cart;
                }
                
                // 방법 2: React Props에서 찾기
                if (!cartData) {
                    var reactRoot = document.querySelector('#root')._reactRootContainer;
                    if (reactRoot) {
                        // React 내부 데이터 접근 시도
                    }
                }
                
                // 방법 3: 로컬 스토리지
                if (!cartData) {
                    var stored = localStorage.getItem('cart-data');
                    if (stored) cartData = JSON.parse(stored);
                }
                
                return cartData;
            """)
            
            if cart_data:
                return cart_data
            
            # 페이지 소스에서 JSON 데이터 찾기
            page_source = self.driver.page_source
            import re
            
            # JSON 패턴 찾기
            json_pattern = r'window\.__INITIAL_STATE__\s*=\s*({.*?});'
            match = re.search(json_pattern, page_source, re.DOTALL)
            
            if match:
                json_str = match.group(1)
                return json.loads(json_str)
                
        except Exception as e:
            print(f"페이지 데이터 추출 실패: {e}")
            
        return None
    
    def check_product_quantity(self, product_id):
        """상품 ID로 최대 구매 가능 수량 확인"""
        try:
            # 1. 장바구니에 추가
            add_result = self.add_to_cart(product_id)
            if not add_result['success']:
                return add_result
            
            # 2. 장바구니 데이터 가져오기
            cart_data = self.get_cart_data()
            
            if cart_data:
                # 장바구니 데이터에서 해당 상품 찾기
                for item in cart_data.get('items', []):
                    if str(item.get('productId')) == str(product_id):
                        max_quantity = item.get('maxQuantity', 1)
                        product_name = item.get('productName', '상품명 없음')
                        price = item.get('price', 0)
                        
                        return {
                            "success": True,
                            "product_id": product_id,
                            "product_name": product_name,
                            "price": price,
                            "max_quantity": max_quantity
                        }
            
            # 장바구니 데이터를 못 가져온 경우 - 직접 확인
            return self.check_quantity_manually(product_id)
            
        except Exception as e:
            return {"success": False, "message": f"오류: {str(e)}"}
    
    def check_quantity_manually(self, product_id):
        """수동으로 수량 확인"""
        try:
            # 장바구니 페이지에서 수량 선택 요소 찾기
            quantity_selectors = [
                f"select[data-product-id='{product_id}']",
                f"input[data-product-id='{product_id}']",
                ".quantity-select",
                ".prod-quantity__input"
            ]
            
            for selector in quantity_selectors:
                try:
                    element = self.driver.find_element(By.CSS_SELECTOR, selector)
                    if element.tag_name == 'select':
                        options = element.find_elements(By.TAG_NAME, 'option')
                        max_qty = int(options[-1].get_attribute('value'))
                    else:
                        max_qty = int(element.get_attribute('max') or 1)
                    
                    return {
                        "success": True,
                        "product_id": product_id,
                        "max_quantity": max_qty
                    }
                except:
                    continue
                    
            return {"success": False, "message": "수량 정보를 찾을 수 없습니다"}
            
        except Exception as e:
            return {"success": False, "message": f"수동 확인 실패: {str(e)}"}
    
    def quit(self):
        """브라우저 종료"""
        try:
            self.driver.quit()
        except:
            pass

# CLI 인터페이스
if __name__ == "__main__":
    if len(sys.argv) < 2:
        print("사용법:")
        print("  python3 coupang_cart_manager.py check <상품ID>")
        print("예시:")
        print("  python3 coupang_cart_manager.py check 1234567890")
        sys.exit(1)
    
    manager = None
    try:
        manager = CoupangCartManager(headless=True)
        
        if sys.argv[1] == "check":
            if len(sys.argv) < 3:
                print("상품 ID를 입력하세요")
                sys.exit(1)
            
            product_id = sys.argv[2]
            result = manager.check_product_quantity(product_id)
            
            if result['success']:
                print(f"\n✅ 상품 ID: {result.get('product_id')}")
                print(f"📦 상품명: {result.get('product_name', '정보 없음')}")
                print(f"💰 가격: {result.get('price', '정보 없음')}")
                print(f"🔢 최대 구매 가능 수량: {result.get('max_quantity')}개")
            else:
                print(f"❌ 오류: {result['message']}")
    
    except Exception as e:
        print(f"시스템 오류: {str(e)}")
    
    finally:
        if manager:
            manager.quit()
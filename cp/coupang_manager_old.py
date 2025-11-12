import undetected_chromedriver as uc
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC
import time
import random
import sys
import json
import os

class CoupangManager:
    def __init__(self, headless=True):
        options = uc.ChromeOptions()
        if headless:
            options.add_argument('--headless')
        options.add_argument('--no-sandbox')
        options.add_argument('--disable-dev-shm-usage')
        options.add_argument('--window-size=1920,1080')
        options.add_argument('--lang=ko-KR')
        
        self.driver = uc.Chrome(options=options, version_main=138)
        self.wait = WebDriverWait(self.driver, 20)
        self.cookie_file = 'cookies.json'
    
    def login(self, email, password):
        try:
            print("쿠팡 메인 페이지 접속...")
            self.driver.get('https://www.coupang.com')
            time.sleep(random.uniform(2, 4))
            
            print("로그인 페이지 접속...")
            self.driver.get('https://login.coupang.com/login/login.pang')
            time.sleep(random.uniform(3, 5))
            
            print("이메일 입력...")
            email_input = self.wait.until(
                EC.presence_of_element_located((By.ID, "login-email-input"))
            )
            email_input.click()
            for char in email:
                email_input.send_keys(char)
                time.sleep(random.uniform(0.05, 0.15))
            
            print("비밀번호 입력...")
            password_input = self.driver.find_element(By.ID, "login-password-input")
            password_input.click()
            for char in password:
                password_input.send_keys(char)
                time.sleep(random.uniform(0.05, 0.15))
            
            print("로그인 버튼 클릭...")
            login_button = self.driver.find_element(By.CSS_SELECTOR, ".login__button")
            login_button.click()
            
            print("로그인 처리 대기...")
            time.sleep(5)
            
            # 인증번호 확인
            if self.check_auth_required():
                print("\n🔐 인증번호 입력이 필요합니다!")
                self.driver.save_screenshot("auth_required.png")
                auth_code = input("인증번호를 입력하세요: ")
                
                if self.input_auth_code(auth_code):
                    print("인증번호 입력 완료. 처리 대기 중...")
                    time.sleep(5)
            
            # 로그인 성공 확인
            if "login.coupang.com" not in self.driver.current_url:
                print("✅ 로그인 성공!")
                cookies = self.driver.get_cookies()
                with open(self.cookie_file, 'w') as f:
                    json.dump(cookies, f)
                return {"success": True, "message": "로그인 성공"}
            
            return {"success": False, "message": "로그인 실패"}
                
        except Exception as e:
            print(f"오류: {e}")
            return {"success": False, "message": str(e)}
    
    def check_auth_required(self):
        auth_selectors = [
            "input[name='authCode']",
            "input[id*='auth']",
            "input[placeholder*='인증']"
        ]
        
        for selector in auth_selectors:
            try:
                auth_input = self.driver.find_element(By.CSS_SELECTOR, selector)
                if auth_input.is_displayed():
                    return True
            except:
                continue
        return False
    
    def input_auth_code(self, code):
        auth_selectors = [
            "input[name='authCode']",
            "input[id*='auth']",
            "input[placeholder*='인증']"
        ]
        
        for selector in auth_selectors:
            try:
                auth_input = self.driver.find_element(By.CSS_SELECTOR, selector)
                if auth_input.is_displayed():
                    auth_input.clear()
                    auth_input.send_keys(code)
                    auth_input.send_keys('\n')
                    return True
            except:
                continue
        return False
    
    def check_product(self, url):
        try:
            # 쿠키 로드
            if os.path.exists(self.cookie_file):
                with open(self.cookie_file, 'r') as f:
                    cookies = json.load(f)
                
                self.driver.get('https://www.coupang.com')
                for cookie in cookies:
                    try:
                        self.driver.add_cookie(cookie)
                    except:
                        continue
            
            print(f"상품 페이지 접속: {url}")
            self.driver.get(url)
            time.sleep(5)
            
            # 상품명
            product_name = self.wait.until(
                EC.presence_of_element_located((By.CSS_SELECTOR, ".prod-buy-header__title"))
            ).text
            
            # 가격
            try:
                price = self.driver.find_element(By.CSS_SELECTOR, ".total-price strong").text
            except:
                price = "가격 정보 없음"
            
            # 최대 수량 확인
            max_qty = self.driver.execute_script("""
                var select = document.querySelector('.prod-quantity__input');
                if (select) {
                    return select.getAttribute('max') || 
                           (select.options ? select.options[select.options.length-1].value : 1);
                }
                return 1;
            """)
            
            return {
                "success": True,
                "product_name": product_name,
                "price": price,
                "max_quantity": int(max_qty)
            }
            
        except Exception as e:
            return {"success": False, "message": str(e)}
    
    def quit(self):
        self.driver.quit()

if __name__ == "__main__":
    if len(sys.argv) < 2:
        print("\n=== 쿠팡 장바구니 관리 시스템 ===")
        print("\n사용법:")
        print("  로그인: python3 coupang_manager.py login 이메일 비밀번호")
        print("  상품확인: python3 coupang_manager.py check 상품URL")
        print("\n예시:")
        print("  python3 coupang_manager.py login test@email.com password123")
        print("  python3 coupang_manager.py check https://www.coupang.com/vp/products/1234567")
        sys.exit(1)
    
    manager = CoupangManager()
    
    try:
        if sys.argv[1] == "login":
            if len(sys.argv) < 4:
                print("❌ 이메일과 비밀번호를 입력하세요")
                sys.exit(1)
            result = manager.login(sys.argv[2], sys.argv[3])
            print(json.dumps(result, ensure_ascii=False, indent=2))
        
        elif sys.argv[1] == "check":
            if len(sys.argv) < 3:
                print("❌ 상품 URL을 입력하세요")
                sys.exit(1)
            result = manager.check_product(sys.argv[2])
            if result["success"]:
                print(f"\n✅ 상품명: {result['product_name']}")
                print(f"💰 가격: {result['price']}")
                print(f"📦 최대 구매 가능 수량: {result['max_quantity']}개")
            else:
                print(f"❌ 오류: {result['message']}")
                
    finally:
        manager.quit()
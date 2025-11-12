#!/usr/bin/env python3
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
        options.add_argument('--disable-gpu')
        options.add_argument('--window-size=1920,1080')
        options.add_argument('--lang=ko-KR')
        options.add_argument('--user-agent=Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36')
        
        self.driver = uc.Chrome(options=options, version_main=138)
        self.wait = WebDriverWait(self.driver, 20)
        self.cookie_file = os.path.join(os.path.dirname(__file__), 'cookies.json')
        self.session_file = os.path.join(os.path.dirname(__file__), 'session.json')
    
    def save_session_state(self, state):
        """세션 상태 저장"""
        with open(self.session_file, 'w') as f:
            json.dump(state, f)
    
    def load_session_state(self):
        """세션 상태 로드"""
        if os.path.exists(self.session_file):
            with open(self.session_file, 'r') as f:
                return json.load(f)
        return None
    
    def login(self, email, password):
        try:
            # 쿠팡 메인 페이지 접속
            self.driver.get('https://www.coupang.com')
            time.sleep(random.uniform(2, 4))
            
            # 로그인 페이지 접속
            self.driver.get('https://login.coupang.com/login/login.pang')
            time.sleep(random.uniform(3, 5))
            
            # 이메일 입력
            email_input = self.wait.until(
                EC.presence_of_element_located((By.ID, "login-email-input"))
            )
            email_input.click()
            time.sleep(0.5)
            email_input.clear()
            for char in email:
                email_input.send_keys(char)
                time.sleep(random.uniform(0.05, 0.15))
            
            # 비밀번호 입력
            password_input = self.driver.find_element(By.ID, "login-password-input")
            password_input.click()
            time.sleep(0.5)
            password_input.clear()
            for char in password:
                password_input.send_keys(char)
                time.sleep(random.uniform(0.05, 0.15))
            
            # 로그인 버튼 클릭
            login_button = self.driver.find_element(By.CSS_SELECTOR, ".login__button")
            login_button.click()
            
            # 로그인 처리 대기
            time.sleep(5)
            
            # 인증 페이지 확인
            if self.check_auth_page():
                # 인증번호 발송 버튼 찾기 및 클릭
                auth_button_clicked = self.click_auth_request_button()
                
                if auth_button_clicked:
                    # 세션 상태 저장
                    self.save_session_state({
                        'email': email,
                        'password': password,
                        'auth_requested': True,
                        'timestamp': time.time()
                    })
                    
                    # 스크린샷 저장
                    self.driver.save_screenshot("auth_page.png")
                    
                    return {
                        "success": False,
                        "needAuth": True,
                        "message": "인증번호가 발송되었습니다. 인증번호를 입력해주세요.",
                        "authRequested": True
                    }
                else:
                    return {
                        "success": False,
                        "needAuth": True,
                        "message": "인증번호 발송 버튼을 찾을 수 없습니다. 수동으로 진행해주세요.",
                        "authRequested": False
                    }
            
            # 로그인 성공 확인
            current_url = self.driver.current_url
            if "login.coupang.com" not in current_url:
                # 쿠키 저장
                cookies = self.driver.get_cookies()
                with open(self.cookie_file, 'w') as f:
                    json.dump(cookies, f)
                    
                # 세션 파일 삭제
                if os.path.exists(self.session_file):
                    os.remove(self.session_file)
                    
                return {"success": True, "message": "로그인 성공"}
            else:
                return {"success": False, "message": "로그인 실패 - 아이디 또는 비밀번호를 확인하세요"}
                
        except Exception as e:
            return {"success": False, "message": f"오류 발생: {str(e)}"}
    
    def check_auth_page(self):
        """인증 페이지 여부 확인"""
        try:
            time.sleep(2)
            
            # URL로 확인
            if "validate" in self.driver.current_url or "auth" in self.driver.current_url:
                return True
            
            # 페이지 요소로 확인
            auth_indicators = [
                "본인 확인",
                "인증번호",
                "SMS 인증",
                "휴대폰 인증",
                "안전한 거래를 위해"
            ]
            
            page_text = self.driver.page_source
            for indicator in auth_indicators:
                if indicator in page_text:
                    return True
                    
            return False
        except:
            return False
    
    def click_auth_request_button(self):
        """인증번호 발송 버튼 클릭"""
        try:
            # 다양한 버튼 선택자 시도
            button_selectors = [
                "button:contains('인증번호 받기')",
                "button:contains('인증번호 발송')",
                "button:contains('SMS 받기')",
                "button:contains('인증 요청')",
                ".auth-request-button",
                "button[class*='auth']",
                "button[class*='send']",
                "button[class*='sms']"
            ]
            
            # CSS 선택자로 시도
            for selector in button_selectors:
                try:
                    if ":contains" in selector:
                        # JavaScript로 텍스트 포함 버튼 찾기
                        script = f"""
                        var buttons = document.querySelectorAll('button');
                        for (var btn of buttons) {{
                            if (btn.textContent.includes('{selector.split("'")[1]}')) {{
                                return btn;
                            }}
                        }}
                        return null;
                        """
                        button = self.driver.execute_script(script)
                        if button:
                            button.click()
                            return True
                    else:
                        buttons = self.driver.find_elements(By.CSS_SELECTOR, selector)
                        for button in buttons:
                            if button.is_displayed() and button.is_enabled():
                                button.click()
                                return True
                except:
                    continue
            
            # XPath로 텍스트 기반 검색
            xpath_patterns = [
                "//button[contains(text(), '인증번호')]",
                "//button[contains(text(), 'SMS')]",
                "//button[contains(text(), '받기')]",
                "//button[contains(text(), '발송')]",
                "//a[contains(text(), '인증번호')]",
                "//input[@type='button' and contains(@value, '인증')]"
            ]
            
            for xpath in xpath_patterns:
                try:
                    elements = self.driver.find_elements(By.XPATH, xpath)
                    for element in elements:
                        if element.is_displayed() and element.is_enabled():
                            element.click()
                            return True
                except:
                    continue
                    
            return False
            
        except Exception as e:
            print(f"인증번호 발송 버튼 클릭 오류: {str(e)}")
            return False
    
    def input_auth_code(self, auth_code):
        """인증번호 입력 및 확인"""
        try:
            # 세션 상태 확인
            session_state = self.load_session_state()
            if not session_state:
                return {"success": False, "message": "세션 정보를 찾을 수 없습니다. 다시 로그인해주세요."}
            
            # 이전 로그인 페이지로 복귀
            self.driver.get('https://login.coupang.com/login/login.pang')
            time.sleep(2)
            
            # 인증번호 입력 필드 찾기
            auth_input_selectors = [
                "input[name='authCode']",
                "input[id*='auth']",
                "input[placeholder*='인증']",
                "input[type='text'][maxlength='6']",
                "input[type='number'][maxlength='6']",
                ".auth-code-input",
                "#sms-code"
            ]
            
            auth_input = None
            for selector in auth_input_selectors:
                try:
                    inputs = self.driver.find_elements(By.CSS_SELECTOR, selector)
                    for inp in inputs:
                        if inp.is_displayed():
                            auth_input = inp
                            break
                    if auth_input:
                        break
                except:
                    continue
            
            if not auth_input:
                return {"success": False, "message": "인증번호 입력란을 찾을 수 없습니다."}
            
            # 인증번호 입력
            auth_input.clear()
            auth_input.send_keys(auth_code)
            time.sleep(1)
            
            # 확인 버튼 클릭
            confirm_clicked = self.click_auth_confirm_button()
            
            if not confirm_clicked:
                # 엔터키로 시도
                auth_input.send_keys('\n')
            
            # 결과 대기
            time.sleep(5)
            
            # 로그인 성공 확인
            if "login.coupang.com" not in self.driver.current_url:
                # 쿠키 저장
                cookies = self.driver.get_cookies()
                with open(self.cookie_file, 'w') as f:
                    json.dump(cookies, f)
                    
                # 세션 파일 삭제
                if os.path.exists(self.session_file):
                    os.remove(self.session_file)
                    
                return {"success": True, "message": "인증 및 로그인 성공"}
            else:
                return {"success": False, "message": "인증번호가 올바르지 않습니다."}
                
        except Exception as e:
            return {"success": False, "message": f"인증 처리 중 오류: {str(e)}"}
    
    def click_auth_confirm_button(self):
        """인증번호 확인 버튼 클릭"""
        try:
            # 확인 버튼 선택자
            button_texts = ['확인', '인증', '인증하기', '확인하기', '다음']
            
            # JavaScript로 버튼 찾기
            for text in button_texts:
                script = f"""
                var buttons = document.querySelectorAll('button, input[type="button"], input[type="submit"]');
                for (var btn of buttons) {{
                    if (btn.textContent.includes('{text}') || btn.value.includes('{text}')) {{
                        btn.click();
                        return true;
                    }}
                }}
                return false;
                """
                if self.driver.execute_script(script):
                    return True
                    
            return False
            
        except:
            return False
    
    def check_product(self, url):
        """상품 정보 확인"""
        try:
            # 쿠키 로드
            if os.path.exists(self.cookie_file):
                with open(self.cookie_file, 'r') as f:
                    cookies = json.load(f)
                
                self.driver.get('https://www.coupang.com')
                time.sleep(2)
                
                # 쿠키 추가
                for cookie in cookies:
                    try:
                        self.driver.add_cookie(cookie)
                    except:
                        continue
                        
                # 쿠키 적용을 위해 페이지 새로고침
                self.driver.refresh()
                time.sleep(2)
            
            # 상품 페이지 접속
            self.driver.get(url)
            time.sleep(5)
            
            # 로그인 페이지로 리다이렉트되었는지 확인
            if "login.coupang.com" in self.driver.current_url:
                return {
                    "success": False,
                    "message": "로그인이 필요합니다. 먼저 로그인해주세요."
                }
            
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
        """브라우저 종료"""
        try:
            self.driver.quit()
        except:
            pass

# 메인 실행 부분
if __name__ == "__main__":
    if len(sys.argv) < 2:
        print(json.dumps({
            "success": False,
            "message": "명령어를 지정해주세요"
        }, ensure_ascii=False))
        sys.exit(1)
    
    manager = None
    try:
        manager = CoupangManager(headless=True)
        
        if sys.argv[1] == "login":
            if len(sys.argv) < 4:
                print(json.dumps({
                    "success": False,
                    "message": "이메일과 비밀번호를 입력하세요"
                }, ensure_ascii=False))
                sys.exit(1)
                
            result = manager.login(sys.argv[2], sys.argv[3])
            print(json.dumps(result, ensure_ascii=False, indent=2))
        
        elif sys.argv[1] == "auth":
            if len(sys.argv) < 3:
                print(json.dumps({
                    "success": False,
                    "message": "인증번호를 입력하세요"
                }, ensure_ascii=False))
                sys.exit(1)
                
            result = manager.input_auth_code(sys.argv[2])
            print(json.dumps(result, ensure_ascii=False))
        
        elif sys.argv[1] == "check":
            if len(sys.argv) < 3:
                print(json.dumps({
                    "success": False,
                    "message": "상품 URL을 입력하세요"
                }, ensure_ascii=False))
                sys.exit(1)
                
            result = manager.check_product(sys.argv[2])
            if result["success"]:
                print(f"\n✅ 상품명: {result['product_name']}")
                print(f"💰 가격: {result['price']}")
                print(f"📦 최대 구매 가능 수량: {result['max_quantity']}개")
            else:
                print(json.dumps(result, ensure_ascii=False))
    
    except Exception as e:
        print(json.dumps({
            "success": False,
            "message": f"시스템 오류: {str(e)}"
        }, ensure_ascii=False))
    
    finally:
        if manager:
            manager.quit()
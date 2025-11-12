#!/usr/bin/env python3
import requests
from requests.adapters import HTTPAdapter
from urllib3.util.retry import Retry
import json
import sys
import os
import time
import random

class CoupangSession:
    def __init__(self):
        self.session = requests.Session()
        
        # Retry 전략 설정
        retry_strategy = Retry(
            total=3,
            status_forcelist=[429, 500, 502, 503, 504],
            method_whitelist=["HEAD", "GET", "POST"],
            backoff_factor=1
        )
        adapter = HTTPAdapter(max_retries=retry_strategy)
        self.session.mount("http://", adapter)
        self.session.mount("https://", adapter)
        
        # 기본 헤더 설정 (실제 브라우저와 동일하게)
        self.session.headers.update({
            'User-Agent': 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
            'Accept': 'text/html,application/xhtml+xml,application/xml;q=0.9,image/avif,image/webp,image/apng,*/*;q=0.8',
            'Accept-Language': 'ko-KR,ko;q=0.9,en-US;q=0.8,en;q=0.7',
            'Accept-Encoding': 'gzip, deflate, br',
            'Cache-Control': 'no-cache',
            'Pragma': 'no-cache',
            'Sec-Ch-Ua': '"Not_A Brand";v="8", "Chromium";v="120", "Google Chrome";v="120"',
            'Sec-Ch-Ua-Mobile': '?0',
            'Sec-Ch-Ua-Platform': '"Windows"',
            'Sec-Fetch-Dest': 'document',
            'Sec-Fetch-Mode': 'navigate',
            'Sec-Fetch-Site': 'none',
            'Sec-Fetch-User': '?1',
            'Upgrade-Insecure-Requests': '1',
            'Connection': 'keep-alive'
        })
    
    def load_cookies(self, cookie_file='cookies.json'):
        """쿠키 로드"""
        if os.path.exists(cookie_file):
            with open(cookie_file, 'r') as f:
                cookies = json.load(f)
            
            for cookie in cookies:
                self.session.cookies.set(
                    cookie['name'],
                    cookie['value'],
                    domain=cookie.get('domain', '.coupang.com'),
                    path=cookie.get('path', '/')
                )
            return True
        return False
    
    def get_main_page(self):
        """메인 페이지 접속하여 세션 초기화"""
        print("1. 쿠팡 메인 페이지 접속...")
        
        # 먼저 robots.txt 접근 (봇이 아님을 표시)
        self.session.get('https://www.coupang.com/robots.txt')
        time.sleep(random.uniform(0.5, 1.5))
        
        # 메인 페이지 접속
        response = self.session.get('https://www.coupang.com')
        
        if response.status_code == 200:
            print("   ✅ 메인 페이지 접속 성공")
            return True
        else:
            print(f"   ❌ 메인 페이지 접속 실패: {response.status_code}")
            return False
    
    def search_product(self, keyword):
        """검색을 통한 자연스러운 접근"""
        print(f"2. 상품 검색: {keyword}")
        
        search_url = 'https://www.coupang.com/np/search'
        params = {
            'q': keyword,
            'channel': 'user',
            'component': '',
            'eventCategory': 'SRP',
            'trcid': '',
            'traid': '',
            'sorter': 'scoreDesc',
            'minPrice': '',
            'maxPrice': '',
            'priceRange': '',
            'filterType': '',
            'listSize': '36',
            'filter': '',
            'isPriceRange': 'false',
            'brand': '',
            'offerCondition': '',
            'rating': '0',
            'page': '1'
        }
        
        response = self.session.get(search_url, params=params)
        
        if response.status_code == 200:
            print("   ✅ 검색 성공")
            return response
        else:
            print(f"   ❌ 검색 실패: {response.status_code}")
            return None
    
    def get_product_page(self, product_id):
        """상품 페이지 접속"""
        print(f"3. 상품 페이지 접속 (ID: {product_id})...")
        
        # Referer 헤더 추가 (검색 결과에서 온 것처럼)
        self.session.headers.update({
            'Referer': 'https://www.coupang.com/np/search?q=' + product_id,
            'Sec-Fetch-Site': 'same-origin'
        })
        
        product_url = f'https://www.coupang.com/vp/products/{product_id}'
        response = self.session.get(product_url)
        
        if response.status_code == 200:
            print("   ✅ 상품 페이지 접속 성공")
            
            # 상품 정보 확인
            if 'prod-buy-header__title' in response.text:
                print("   ✅ 상품 정보 확인됨")
            
            if '장바구니' in response.text:
                print("   ✅ 장바구니 버튼 확인됨")
            
            # HTML 저장
            with open(f'product_{product_id}_session.html', 'w', encoding='utf-8') as f:
                f.write(response.text)
            print(f"   → product_{product_id}_session.html 파일로 저장됨")
            
            return response
        else:
            print(f"   ❌ 상품 페이지 접속 실패: {response.status_code}")
            print(f"   응답 헤더: {dict(response.headers)}")
            return None

def test_with_selenium_wire():
    """Selenium Wire를 사용한 접근 (헤더 완전 제어)"""
    try:
        from seleniumwire import webdriver
        print("\n=== Selenium Wire 테스트 ===")
        
        options = webdriver.ChromeOptions()
        options.add_argument('--headless')
        options.add_argument('--no-sandbox')
        options.add_argument('--disable-dev-shm-usage')
        
        # 프록시 설정 (필요시)
        seleniumwire_options = {
            'verify_ssl': False,
        }
        
        driver = webdriver.Chrome(
            options=options,
            seleniumwire_options=seleniumwire_options
        )
        
        # 헤더 수정
        def interceptor(request):
            del request.headers['User-Agent']
            request.headers['User-Agent'] = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36'
        
        driver.request_interceptor = interceptor
        
        # 페이지 접속
        driver.get('https://www.coupang.com')
        time.sleep(3)
        
        print("✅ Selenium Wire로 접속 성공!")
        driver.quit()
        
    except ImportError:
        print("Selenium Wire가 설치되지 않았습니다.")
        print("설치: pip3 install selenium-wire")

def main(product_id):
    print("=== 쿠팡 403 우회 테스트 ===\n")
    
    # 1. Session 기반 접근
    coupang = CoupangSession()
    
    # 쿠키 로드
    if coupang.load_cookies():
        print("✅ 쿠키 로드 완료\n")
    else:
        print("⚠️  쿠키 파일이 없습니다\n")
    
    # 메인 페이지 접속
    if coupang.get_main_page():
        time.sleep(random.uniform(1, 2))
        
        # 검색 수행 (선택사항)
        # search_result = coupang.search_product(product_id)
        # time.sleep(random.uniform(1, 2))
        
        # 상품 페이지 접속
        product_result = coupang.get_product_page(product_id)
    
    # 2. Selenium Wire 테스트
    test_with_selenium_wire()
    
    # 3. 추가 제안사항
    print("\n=== 추가 제안사항 ===")
    print("1. VPN을 사용 중이라면 한국 서버로 변경")
    print("2. 프록시 서버 사용 고려")
    print("3. 실제 브라우저에서 쿠키 새로 저장")
    print("4. CloudFlare 우회 도구 사용 (cloudscraper)")

if __name__ == "__main__":
    if len(sys.argv) < 2:
        print("사용법: python3 bypass_403.py <상품ID>")
        sys.exit(1)
    
    product_id = sys.argv[1]
    main(product_id)
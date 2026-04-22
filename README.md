# 🐘 php-algorithm — PHP 와 알고리즘을 예제로 배우기

> **대상 독자**: PHP 를 한 번도 써 본 적이 없는 완전 초보자
> **목표**: 예제 코드를 한 파일씩 직접 실행하며 PHP 문법과 주요 알고리즘을 익히기

---

## 📖 이 프로젝트가 다루는 내용

이 저장소는 두 개의 학습 파트로 구성되어 있습니다.

- **Part 1. PHP 기초 문법** — 변수와 자료형부터 표준 입출력·내장 함수까지 10개 주제
- **Part 2. PHP 로 배우는 알고리즘** — 이분 탐색, BFS, DFS, 다익스트라, DP 등 10개 알고리즘과 예제 문제

각 파일은 **하나의 개념**만 담고 있고, 파일 상단에 학습 목표와 실행 방법이 적혀 있습니다. 모든 예제는 `php 파일경로` 로 독립 실행되며, 파일 끝에 있는 `assert` 자기 검증을 통과하면 "🎉" 메시지가 출력됩니다.

---

## 🧭 이렇게 학습하세요

이 저장소의 학습 방식은 세 단계로 이루어져 있습니다.

1. **파일 상단 주석을 먼저 읽고**, 지금 무엇을 배우는지 확인합니다.
2. 코드를 눈으로 훑으며 **`echo` / `var_dump` 결과를 머릿속으로 예측**합니다.
3. 터미널/IDE에서 파일을 실행하고, 예측과 실제 출력을 비교합니다.

예측 → 실행 → 비교의 반복이 가장 빠른 학습법입니다.

---

## 🚀 시작하기 (PHP 가 처음이라면 차근차근 따라하기)

### 1. PHP 설치 확인

터미널에서 아래 명령으로 PHP 가 설치되어 있는지 확인합니다.

```bash
php --version
```

`PHP 8.0` 이상이면 OK 입니다. `match`, `str_contains`, `str_starts_with` 등 최신 문법을 예제에서 사용합니다.

설치가 필요하면:
- **macOS**: `brew install php`
- **Windows**: [windows.php.net](https://windows.php.net/download/) 에서 ZIP 다운로드 후 PATH 등록
- **Linux (Ubuntu/Debian)**: `sudo apt install php-cli`

### 2. 의존성 설치

이 프로젝트는 **외부 패키지를 사용하지 않습니다.** `composer` 도 필요 없습니다.
모든 예제는 PHP 표준 기능(내장 함수 + SPL) 만으로 동작합니다.

### 3. 예제 실행하기

각 파일은 **파일 하나 = 독립 실행 단위** 입니다. 실행하면 터미널에 결과가 출력되고, 마지막에 `🎉 모든 예제와 검증을 통과했습니다!` 메시지가 보이면 성공입니다.

> 💡 공통 팁: 각 `echo` 옆에 "예상 출력" 주석이 달려 있습니다. **눈으로 결과를 예측한 다음 실행해서 맞춰보세요.** 이렇게 해야 코드가 머리에 남습니다.

---

#### 🖥️ 방법 A. 터미널(명령줄) 에서 실행 — 가장 기본

1. 터미널(맥: `Terminal.app`, 윈도우: `명령 프롬프트` 또는 `PowerShell`)을 엽니다.
2. **이 프로젝트 폴더로 이동합니다.** `cd` 는 "change directory(폴더 이동)" 의 약자입니다.

   ```bash
   cd /Users/gouske/Documents/00_project/00_my_proj/php-algorithm
   ```

3. 파일을 실행합니다. PHP 파일을 실행하는 기본 명령은 `php 파일경로` 입니다.

   ```bash
   php part1_basics/01_variables_and_types/01_variables.php
   ```

4. 결과가 주르륵 찍히고 마지막에 "🎉 모든 예제와 검증을 통과했습니다!" 가 보이면 성공입니다.

> ⚠️ `php: command not found` 에러가 나면 PHP 가 설치되지 않았거나 PATH 에 등록되지 않은 경우입니다. `php --version` 부터 먼저 확인하세요.

> ⚠️ 경로를 잘못 쓰면 `Could not open input file: ...` 에러가 납니다. 터미널의 현재 위치를 확인하려면 `pwd` (맥/리눅스) 또는 `cd` 엔터(윈도우) 를 쳐 보세요.

> 💡 **표준 입력 예제**: Part 2 의 기출 문제 파일은 각 파일 안에 샘플 입력이 이미 포함되어 있어 그대로 실행하면 검증이 돌아갑니다. 추가로 직접 입력을 넣어보고 싶다면 `php 파일경로 < input.txt` 처럼 리다이렉트 하세요 (`<` 기호로 파일 내용을 표준 입력으로 전달).

---

#### 🆚 방법 B. VS Code 에서 실행 — 가장 추천

[Visual Studio Code](https://code.visualstudio.com/) 는 무료이고 초보자가 가장 많이 쓰는 코드 에디터입니다.

1. VS Code 를 열고, 좌측 파란색 "확장(Extensions)" 아이콘을 눌러 **"PHP Intelephense"** 확장을 설치합니다(bmewburn 제공).
2. (선택) **"PHP Debug"** 확장도 함께 설치하면 중단점 디버깅이 가능합니다.
3. 메뉴 `파일 → 폴더 열기...` 로 이 프로젝트 폴더(`php-algorithm`) 를 엽니다.
4. 좌측 탐색기에서 `part1_basics/01_variables_and_types/01_variables.php` 를 클릭해 엽니다.
5. 다음 중 아무 방법이나 써서 실행하세요.
   - **(가장 쉬움)** 단축키 `` Ctrl + ` `` (백틱) 으로 **통합 터미널**을 열고, `php 파일경로` 명령을 직접 입력
   - 에디터에서 마우스 우클릭 → **"Run PHP File"** (Code Runner 확장 설치 시)
   - `Ctrl+Shift+P` → `Tasks: Run Task` → 태스크 등록 후 실행
6. 아래쪽 터미널 패널에 결과가 출력됩니다.

> 💡 VS Code 가 PHP 경로를 못 찾는다고 뜨면, `설정 (Ctrl+,)` 에서 `php.validate.executablePath` 를 `/opt/homebrew/bin/php` (맥 Homebrew) 또는 `C:\php\php.exe` (윈도우) 처럼 실제 경로로 지정해 주세요.

---

#### 🧠 방법 C. PhpStorm / 기타 IDE

- **PhpStorm** (유료이지만 학생·오픈소스는 무료):
  1. `Open` 으로 `php-algorithm` 폴더 열기 → 프로젝트로 인식됩니다.
  2. `Settings → PHP → CLI Interpreter` 에서 PHP 실행 파일 경로 지정.
  3. 실행할 `.php` 파일을 열고, 에디터 상단의 녹색 ▶️ 버튼 또는 `Ctrl+Shift+F10` 으로 실행.

- **Cursor / Claude Code / 기타 VS Code 파생 에디터**: VS Code 와 동일한 방식이 대부분 통합니다.

---

#### 📝 실행 결과 예시

`01_variables.php` 를 실행하면 아래와 비슷한 출력이 보여야 정상입니다.

```
--- 정수, 실수, 문자열, 불리언, null ---
int(42)
float(3.14)
string(5) "Hello"
bool(true)
NULL
...
🎉 모든 예제와 검증을 통과했습니다!
```

---

## 🗺️ 학습 순서 (권장)

1. **Part 1 을 01 ~ 10 순서대로** — 앞의 문법이 뒤에서 재사용됩니다.
2. **Part 2 는 알고리즘마다 `concept.php` 먼저** — 개념을 익히고 나서 예제 문제 풀이로 넘어가기.
3. 한 파일에 평균 **15 ~ 30분** 투자. 주석을 꼼꼼히 읽는 것을 추천합니다.

각 폴더의 `README.md` 에 해당 섹션의 상세한 학습 로드맵이 있습니다.

---

## 📁 폴더 구조

```
php-algorithm/
├── part1_basics/                   # PHP 기초 문법 10개 주제
│   ├── 01_variables_and_types/
│   ├── 02_operators/
│   └── ... (이하 생략)
├── part2_algorithms/               # 주요 알고리즘 10개 + 기출 문제
│   ├── 01_binary_search/
│   ├── 02_sorting/
│   └── ... (이하 생략)
└── README.md                       # 이 파일
```

---

## ❓ 실행하다 에러가 나면?

- **`Parse error: syntax error, unexpected ...`**: PHP 버전이 낮을 수 있습니다. `php --version` 으로 8.0 이상인지 확인하세요. `match`, `str_contains`, 타입 힌트 등은 최신 PHP 에서만 동작합니다.
- **`assert()` 가 실패해도 에러가 안 날 때**: PHP CLI 는 기본적으로 assertion 이 켜져 있지만, `php.ini` 에서 `zend.assertions = -1` 로 꺼져 있으면 검증이 스킵됩니다. 이 프로젝트의 모든 예제는 파일 상단에서 `ini_set('zend.assertions', '1')` 로 강제로 켜 둡니다.
- **`fgets(STDIN)` 이 멈춤**: 표준 입력 대기 중입니다. 입력 후 `Ctrl+D` (맥/리눅스) 또는 `Ctrl+Z` + 엔터 (윈도우) 로 입력 종료를 알려주세요. 또는 `php 파일 < input.txt` 로 파일 리다이렉트를 사용하세요.
- **한글이 깨져 보임**: 파일이 UTF-8 인코딩인지 확인하세요. 이 프로젝트의 모든 `.php` 파일은 UTF-8 로 저장되어 있습니다.

---

## 🙌 예제 출처

- 원본 정리 노트: Notion "🐘 알고리즘 정리 PHP"
- 일부 예제 문제: [백준 온라인 저지](https://www.acmicpc.net/), [프로그래머스](https://programmers.co.kr/) — 이 저장소는 **예제 풀이 코드**만 담고 있으며, 문제 본문은 원 사이트에서 확인하세요.

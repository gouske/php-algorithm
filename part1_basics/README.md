# 🐣 Part 1 · PHP 기초 문법

> PHP 를 한 번도 안 써 본 사람을 위한 "문법 워크북" 입니다.
> 파일을 하나씩 실행하며 결과를 예측 → 실행 → 비교하는 방식으로 학습하세요.

---

## 📚 학습 로드맵 (10개 섹션)

| 섹션 | 주제 | 배우는 내용 | 파일 수 |
|------|------|-------------|---------|
| 01 | 변수와 자료형 | int/float/string/bool/null, 형 변환, 타입 확인 | 3 |
| 02 | 연산자 | 산술·비교·논리·비트 | 3 |
| 03 | 조건문 | if/elseif, 삼항, null 합치기, match, in_array | 3 |
| 04 | 반복문 | for, foreach, while, break/continue | 4 |
| 05 | 배열 | 인덱스 배열, 추가/삭제, 정렬, 2D | 4 |
| 06 | 연관 배열 | 키-값 쌍, 순회, 빈도 카운트 | 4 |
| 07 | 문자열 처리 | 기본/PHP 8 함수, split/join, ord/chr, 포맷팅 | 5 |
| 08 | 함수 | 기본 정의, 기본값, 참조, 화살표 함수/클로저 | 4 |
| 09 | 표준 입출력 | fgets(STDIN), fscanf, 출력 최적화 | 3 + 샘플 |
| 10 | 내장 함수 | 수학, 배열, SplMinHeap/SplQueue | 3 |

---

## 🧭 추천 학습 순서

각 섹션은 **앞 섹션의 개념을 재사용**하므로 **순서대로** 학습하는 것이 좋습니다.

1. **PHP 가 처음이라면**: 01 ~ 10 을 순서대로 **한 파일씩 정독** 하면서 실행해 보세요.
2. **다른 언어 경험이 있다면**: 01 을 빠르게 훑고, 02~03 의 PHP 특징(`$` 접두사, `==` vs `===`, `??`, `match`) 을 확인한 뒤 05~10 을 선택적으로 학습하세요.
3. **한 파일당 15~30분** 투자를 추천합니다. 너무 빠르게 넘기지 마세요.

---

## 🚀 실행 방법

프로젝트 루트(`php-algorithm/`) 에서:

```bash
php part1_basics/01_variables_and_types/01_variables.php
```

자세한 실행 방법 (터미널 / VS Code / PhpStorm) 은 [최상위 README](../README.md#3-예제-실행하기) 의 "예제 실행하기" 섹션 참고.

---

## 📖 각 파일의 구조

모든 `.php` 파일은 동일한 구조를 따릅니다:

1. **파일 상단 주석** — 학습 목표 / 선수 지식 / 실행 방법
2. **예제 블록** (`// 🧩 예제 1: ...`) — 주제별로 작게 쪼갠 실습
3. **각 `echo` / `var_dump` 옆 "예상 출력"** — 실행 전 결과 예측용
4. **파일 끝 `✅ 자기 검증`** — `assert()` 로 자동 검증. AssertionError 없이 끝나면 `🎉 통과` 메시지

---

## 📁 파일 목록

### 01. 변수와 자료형
- [01_variables.php](01_variables_and_types/01_variables.php) — `$` 접두사, 동적 타입, int/float/string/bool/null
- [02_type_conversion.php](01_variables_and_types/02_type_conversion.php) — `(int)`, `intval`, `(string)`, 암묵적 변환
- [03_type_checking.php](01_variables_and_types/03_type_checking.php) — `var_dump`, `gettype`, `is_int` 등

### 02. 연산자
- [01_arithmetic.php](02_operators/01_arithmetic.php) — `+ - * / % ** intdiv`
- [02_comparison_logical.php](02_operators/02_comparison_logical.php) — `== vs ===`, `&&` / `||` / `!`
- [03_bitwise.php](02_operators/03_bitwise.php) — `& | ^ ~ << >>`

### 03. 조건문
- [01_if_elseif_else.php](03_conditionals/01_if_elseif_else.php) — 기본 분기
- [02_ternary_null_coalescing.php](03_conditionals/02_ternary_null_coalescing.php) — `?:`, `??`, `??=`
- [03_match_in_array.php](03_conditionals/03_match_in_array.php) — `match` (PHP 8+), `in_array`

### 04. 반복문
- [01_for.php](04_loops/01_for.php) — 기본 `for`, 역순 반복
- [02_foreach.php](04_loops/02_foreach.php) — `foreach` 값만 / 키+값
- [03_while.php](04_loops/03_while.php) — `while`, `do-while`
- [04_break_continue.php](04_loops/04_break_continue.php) — 탈출/건너뛰기, 다중 루프 탈출

### 05. 배열
- [01_indexed_array.php](05_arrays/01_indexed_array.php) — `[]` / `array()`, 인덱스 접근
- [02_add_remove.php](05_arrays/02_add_remove.php) — push/pop, shift/unshift, unset, 재인덱싱
- [03_search_sort.php](05_arrays/03_search_sort.php) — `in_array`, `array_search`, `sort`, `usort`
- [04_2d_array.php](05_arrays/04_2d_array.php) — 2D 격자, `array_fill`, `array_map`, `array_filter`

### 06. 연관 배열
- [01_access_modify.php](06_associative_arrays/01_access_modify.php) — 키-값 생성/수정/삭제
- [02_key_value_check.php](06_associative_arrays/02_key_value_check.php) — `isset`, `array_key_exists`, `in_array`
- [03_iteration.php](06_associative_arrays/03_iteration.php) — `foreach` 순회, `array_keys`, `array_values`
- [04_frequency_count.php](06_associative_arrays/04_frequency_count.php) — 빈도 카운트 2가지 방법

### 07. 문자열 처리
- [01_basic_functions.php](07_strings/01_basic_functions.php) — `strtoupper`, `strlen`, `trim`, `substr`
- [02_php8_functions.php](07_strings/02_php8_functions.php) — `str_contains`, `str_starts_with`, `str_ends_with`
- [03_split_join.php](07_strings/03_split_join.php) — `explode`, `implode`, `str_split`
- [04_char_code_ctype.php](07_strings/04_char_code_ctype.php) — `ord`, `chr`, `ctype_*`
- [05_formatting.php](07_strings/05_formatting.php) — 변수 보간, `sprintf`, `printf`

### 08. 함수
- [01_basic.php](08_functions/01_basic.php) — 정의, 타입 힌트, 반환 타입
- [02_default_variadic.php](08_functions/02_default_variadic.php) — 기본값, `...$args`, 여러 값 반환
- [03_reference.php](08_functions/03_reference.php) — 참조 전달 `&$var`
- [04_arrow_closure.php](08_functions/04_arrow_closure.php) — `fn()`, `function() use`

### 09. 표준 입출력
- [01_input_int.php](09_io/01_input_int.php) — 정수 1개, 공백 구분 여러 개
- [02_input_array.php](09_io/02_input_array.php) — 배열 한 줄, N 줄 입력
- [03_output_optimization.php](09_io/03_output_optimization.php) — `implode` 로 한 번에 출력
- [sample_input.txt](09_io/sample_input.txt) — 리다이렉트 실습용

### 10. 내장 함수
- [01_math.php](10_builtin_functions/01_math.php) — `abs`, `max`, `min`, `pow`, `intdiv`
- [02_array_functions.php](10_builtin_functions/02_array_functions.php) — `array_sum`, `array_map`, `array_filter`, `array_reduce`
- [03_spl_heap_queue.php](10_builtin_functions/03_spl_heap_queue.php) — `SplMinHeap`, `SplMaxHeap`, `SplQueue`

---

## 💡 공부 꿀팁

- **코드를 먼저 읽지 말고** `echo` / `var_dump` 결과를 **예측한 뒤** 실행해 보세요.
- 주석의 ⚠️ 표시는 "초보자가 자주 실수하는 포인트" 입니다. 꼭 눈여겨보세요.
- 이해가 안 되는 파일은 **두세 번 반복** 실행해 보세요.
- 파일을 직접 **수정해서 실행** 해 보는 것이 가장 많이 배웁니다. `assert` 를 일부러 틀려 보거나, 숫자를 바꿔 보세요.

Part 1 을 모두 마쳤다면 다음 단계인 **Part 2 · PHP 로 배우는 알고리즘** 으로 진행하세요.

<?php
/**
 * 🧩 07-02. PHP 8 에서 추가된 문자열 함수들
 *
 * 배우는 내용
 *   - str_contains($h, $n)      : 포함 여부 (true/false)
 *   - str_starts_with($h, $n)   : 해당 문자열로 시작하는가?
 *   - str_ends_with($h, $n)     : 해당 문자열로 끝나는가?
 *   - str_repeat($s, $n)        : 문자열 반복
 *
 *   PHP 7 시절에는 `strpos` 의 반환값을 === 로 체크해 흉내냈지만, PHP 8+ 에서는
 *   **훨씬 읽기 쉽고 안전한** 전용 함수가 생겼습니다.
 *
 * 실행 방법
 *   php part1_basics/07_strings/02_php8_functions.php
 */

ini_set('zend.assertions', '1');
ini_set('assert.exception', '1');

$s = "Hello, PHP World!";

// 🧩 예제 1: str_contains
// ─────────────────────────────────────────────────────────────
// "문자열 안에 특정 부분이 있니?" 라는 질문에 bool 로 답합니다. (PHP 8.0+)

var_dump(str_contains($s, "PHP"));       // 예상: bool(true)
var_dump(str_contains($s, "Python"));    // 예상: bool(false)

// PHP 7 시절의 옛 방법:
var_dump(strpos($s, "PHP") !== false);   // 예상: bool(true) (동일 결과지만 읽기 어려움)

// 🧩 예제 2: str_starts_with / str_ends_with
// ─────────────────────────────────────────────────────────────
// 접두사/접미사 검사. 파일 확장자 검사, URL 프로토콜 검사 등에 자주 씁니다. (PHP 8.0+)

var_dump(str_starts_with($s, "Hello"));   // 예상: bool(true)
var_dump(str_starts_with($s, "hello"));   // 예상: bool(false) (대소문자 구분!)
var_dump(str_ends_with($s, "!"));         // 예상: bool(true)
var_dump(str_ends_with($s, "?"));         // 예상: bool(false)

// 활용 예: 파일 확장자 검사
$filename = "report.pdf";
if (str_ends_with($filename, ".pdf")) {
    echo "PDF 파일입니다\n"; // 예상 출력
}

// 🧩 예제 3: str_repeat
// ─────────────────────────────────────────────────────────────
// 문자열을 N 번 반복해 이어 붙인 새 문자열을 돌려줍니다.

echo str_repeat("ab", 3), "\n";   // 예상: ababab
echo str_repeat("-", 20), "\n";   // 예상: -------------------- (구분선)

// 🧩 예제 4: str_pad — 지정 길이까지 채우기
// ─────────────────────────────────────────────────────────────
// 문법: str_pad($input, $length, $padStr = " ", $padType = STR_PAD_RIGHT)

echo str_pad("42", 5, "0", STR_PAD_LEFT), "\n"; // 예상: 00042 (왼쪽 0-pad)
echo str_pad("X", 7, "-", STR_PAD_BOTH), "\n";  // 예상: ---X--- (양쪽)

// 🧩 예제 5: 대소문자 무시 비교 — strcasecmp
// ─────────────────────────────────────────────────────────────
// PHP 의 `==` 는 문자열을 그대로 비교합니다. 대소문자를 무시하고 비교하려면
// strcasecmp 를 쓰세요. 반환값 0 = 같음, 음수 = a 가 앞, 양수 = b 가 앞.

echo strcasecmp("Hello", "hello"), "\n";   // 예상: 0 (대소문자 무시하면 같음)
echo strcasecmp("abc", "abd"), "\n";       // 예상: -1

// ─────────────────────────────────────────────────────────────
// ✅ 자기 검증
// ─────────────────────────────────────────────────────────────
assert(str_contains("abcdef", "cd"),        "contains 기본");
assert(!str_contains("abc", "z"),           "없으면 false");
assert(str_starts_with("Hello", "He"),      "starts_with");
assert(!str_starts_with("Hello", "he"),     "대소문자 구분");
assert(str_ends_with("report.pdf", ".pdf"), "ends_with");
assert(str_repeat("ab", 3) === "ababab",    "repeat");
assert(str_pad("5", 3, "0", STR_PAD_LEFT) === "005", "zero pad");

echo "\n🎉 모든 예제와 검증을 통과했습니다!\n";

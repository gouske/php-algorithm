<?php
/**
 * 🧩 07-04. 문자 코드 변환 / ctype 판별
 *
 * 배우는 내용
 *   - ord('A')  : 문자 → ASCII 코드 (65)
 *   - chr(65)   : ASCII 코드 → 문자 ('A')
 *   - ctype_*   : 알파벳 / 숫자 / 공백 등을 빠르게 판별
 *   - "문자 - 'a'" 같은 "인덱스 맵핑" 관용구
 *
 * 실행 방법
 *   php part1_basics/07_strings/04_char_code_ctype.php
 */

ini_set('zend.assertions', '1');
ini_set('assert.exception', '1');

// 🧩 예제 1: ord / chr — 아스키 변환
// ─────────────────────────────────────────────────────────────
// ASCII 는 영문 알파벳/숫자/기호를 정수로 매긴 표준입니다.
// 'A'=65, 'a'=97, '0'=48 — 이 세 개만 외워두면 실무에서 충분합니다.

echo "ord('A') = ", ord('A'), "\n"; // 예상: 65
echo "ord('a') = ", ord('a'), "\n"; // 예상: 97
echo "ord('0') = ", ord('0'), "\n"; // 예상: 48
echo "chr(65)  = ", chr(65), "\n";  // 예상: A
echo "chr(97)  = ", chr(97), "\n";  // 예상: a

// 🧩 예제 2: 알파벳 → 0..25 인덱스 변환 (유명한 관용구)
// ─────────────────────────────────────────────────────────────
// 'a' 부터의 차이를 구하면 0부터 시작하는 인덱스가 됩니다.
// 알파벳 빈도 카운트, 문자 매핑 등에서 자주 씁니다.

$ch = 'e';
$idx = ord($ch) - ord('a');
echo "$ch → $idx\n"; // 예상: e → 4

// 반대로 인덱스 → 문자
echo chr(ord('a') + 25), "\n"; // 예상: z

// 🧩 예제 3: ctype 계열 — 문자열 전체가 특정 종류인지 판별
// ─────────────────────────────────────────────────────────────
// ctype_* 함수는 **문자열의 모든 글자가** 조건을 만족할 때 true 를 돌려줍니다.
// 하나라도 다른 종류가 섞이면 false.

var_dump(ctype_alpha("abcXYZ"));   // 예상: bool(true)  (알파벳만)
var_dump(ctype_alpha("abc123"));   // 예상: bool(false) (숫자 섞임)

var_dump(ctype_digit("12345"));    // 예상: bool(true)  (숫자만)
var_dump(ctype_digit("123.45"));   // 예상: bool(false) (점 있음)

var_dump(ctype_alnum("abc123"));   // 예상: bool(true)  (영숫자)
var_dump(ctype_alnum("abc 123"));  // 예상: bool(false) (공백 있음)

var_dump(ctype_upper("ABC"));      // 예상: bool(true)
var_dump(ctype_lower("abc"));      // 예상: bool(true)
var_dump(ctype_space(" \t\n"));    // 예상: bool(true)  (공백·탭·개행)

// 🧩 예제 4: 한 글자씩 돌며 분류
// ─────────────────────────────────────────────────────────────

$s = "Hello, World 123!";
$letters = $digits = $others = 0;
foreach (str_split($s) as $c) {
    if (ctype_alpha($c))  $letters++;
    elseif (ctype_digit($c)) $digits++;
    else $others++;
}
echo "letters=$letters, digits=$digits, others=$others\n";
// 예상: letters=10, digits=3, others=4 (공백 2 + 쉼표 1 + 느낌표 1)

// ─────────────────────────────────────────────────────────────
// ✅ 자기 검증
// ─────────────────────────────────────────────────────────────
assert(ord('A') === 65,                          "A 는 65");
assert(chr(65) === 'A',                          "65 는 A");
assert(ord('z') - ord('a') === 25,               "z 인덱스 25");
assert(ctype_alpha("abc"),                       "전부 알파벳");
assert(!ctype_alpha("ab1"),                      "숫자 섞이면 false");
assert(ctype_digit("9876"),                      "전부 숫자");

echo "\n🎉 모든 예제와 검증을 통과했습니다!\n";

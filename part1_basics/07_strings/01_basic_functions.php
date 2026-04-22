<?php
/**
 * 🧩 07-01. 문자열 기본 함수
 *
 * 배우는 내용
 *   - strtoupper / strtolower : 대소문자 변환
 *   - strlen                  : 바이트 길이 (멀티바이트 주의)
 *   - trim / ltrim / rtrim    : 앞/뒤 공백 제거
 *   - substr                  : 부분 문자열 추출
 *   - str_replace             : 치환
 *   - strpos                  : 찾기 (첫 등장 인덱스)
 *   - strrev                  : 뒤집기
 *
 * 실행 방법
 *   php part1_basics/07_strings/01_basic_functions.php
 */

ini_set('zend.assertions', '1');
ini_set('assert.exception', '1');

$s = "Hello, World!";

// 🧩 예제 1: 대소문자 변환
// ─────────────────────────────────────────────────────────────
echo strtoupper($s), "\n"; // 예상: HELLO, WORLD!
echo strtolower($s), "\n"; // 예상: hello, world!

// 한글은 대소문자 개념이 없어 그대로 유지됩니다.
echo strtoupper("안녕"), "\n"; // 예상: 안녕

// 🧩 예제 2: 길이 — strlen 은 "바이트" 단위
// ─────────────────────────────────────────────────────────────
// 영어는 1글자=1바이트라 문제없지만, 한글은 UTF-8 에서 한 글자당 3바이트라
// strlen("안녕") 은 6 입니다. 글자 수를 원하면 **mb_strlen** 을 쓰세요.

echo strlen("Hello"), "\n";      // 예상: 5
echo strlen("안녕"), "\n";        // 예상: 6  (3+3바이트)
echo mb_strlen("안녕", "UTF-8"), "\n"; // 예상: 2  (멀티바이트 지원)

// 🧩 예제 3: 공백 제거
// ─────────────────────────────────────────────────────────────
// `fgets(STDIN)` 로 입력을 받으면 줄바꿈 문자 `\n` 이 끝에 붙어 있어 반드시 trim 해야 합니다.
// 코딩테스트에서 가장 많이 쓰는 함수 중 하나입니다.

echo "[", trim("   hello   "), "]\n";  // 예상: [hello]
echo "[", ltrim("   hello   "), "]\n"; // 예상: [hello   ] (왼쪽만)
echo "[", rtrim("   hello   "), "]\n"; // 예상: [   hello]  (오른쪽만)

// 🧩 예제 4: substr — 일부 잘라내기
// ─────────────────────────────────────────────────────────────
// 문법: substr($str, $start, $length)
// $length 를 생략하면 끝까지 가져옵니다. $start 에 음수를 넣으면 끝에서부터 셉니다.

echo substr($s, 7, 5), "\n";      // 예상: World  (인덱스 7 부터 5 글자)
echo substr($s, 7), "\n";         // 예상: World!
echo substr($s, -6, 5), "\n";     // 예상: World  (뒤에서 6번째 = "W" 부터 5글자)
echo substr($s, -1), "\n";        // 예상: !      (마지막 한 글자)

// 🧩 예제 5: str_replace — 치환
// ─────────────────────────────────────────────────────────────

echo str_replace("World", "PHP", $s), "\n";            // 예상: Hello, PHP!
// 여러 개를 한 번에 치환: [from1, from2] → [to1, to2]
echo str_replace(["Hello","World"], ["Hi","PHP"], $s), "\n"; // 예상: Hi, PHP!

// 🧩 예제 6: strpos — 문자/부분문자열 위치 찾기
// ─────────────────────────────────────────────────────────────
// 찾으면 인덱스를 반환, 못 찾으면 `false` 를 반환합니다.
// **반드시 `=== false` 로 비교** 하세요. (인덱스 0 과 false 가 헷갈리지 않도록)

$pos = strpos($s, "World");
echo "World 위치: $pos\n";      // 예상: World 위치: 7

$pos = strpos($s, "Python");
var_dump($pos);                 // 예상: bool(false)
var_dump($pos === false);       // 예상: bool(true)

// 🧩 예제 7: strrev — 뒤집기
// ─────────────────────────────────────────────────────────────
// 주의: strrev 는 "바이트 단위" 뒤집기라 한글은 깨집니다.
// 한글/이모지까지 안전하게 뒤집으려면 `mb_str_split` + 배열 뒤집기를 씁니다.

echo strrev("Hello"), "\n";                              // 예상: olleH
echo implode("", array_reverse(mb_str_split("안녕하세요"))), "\n"; // 예상: 요세하녕안

// ─────────────────────────────────────────────────────────────
// ✅ 자기 검증
// ─────────────────────────────────────────────────────────────
assert(strtoupper("abc") === "ABC",            "대문자");
assert(strlen("abc") === 3,                     "바이트 길이");
assert(trim("  a  ") === "a",                   "trim");
assert(substr("abcdef", 2, 3) === "cde",        "substr");
assert(str_replace("a", "X", "banana") === "bXnXnX", "replace 는 모두 바꿈");
assert(strpos("abcabc", "b") === 1,             "strpos 기본");
assert(strpos("abc", "z") === false,            "strpos 실패는 false");
assert(strrev("abc") === "cba",                 "strrev");

echo "\n🎉 모든 예제와 검증을 통과했습니다!\n";

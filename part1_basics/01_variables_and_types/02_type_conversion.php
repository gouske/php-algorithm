<?php
/**
 * 🧩 02. 형 변환 (Type Conversion / Casting)
 *
 * 배우는 내용
 *   - "45"(문자열) 을 45(정수) 로 바꾸는 방법
 *   - (int)$x 처럼 괄호 캐스팅 vs intval($x) 함수
 *   - PHP 가 저절로 타입을 바꾸는 "암묵적 변환" 이 뭔지
 *   - bool 로 바꿀 때 "가짜값(falsy)" 이 무엇인지
 *
 * 실행 방법 (프로젝트 루트에서)
 *   php part1_basics/01_variables_and_types/02_type_conversion.php
 *
 * 선수 지식: 01_variables.php
 */

ini_set('zend.assertions', '1');
ini_set('assert.exception', '1');

// 🧩 예제 1: 명시적 형 변환 — 괄호 캐스팅
// ─────────────────────────────────────────────────────────────
// `(타입)값` 형태로 쓰면 값을 해당 타입으로 강제 변환합니다.
// 가장 흔히 쓰는 문법이며, "캐스팅(casting)" 이라고 부릅니다.

$a = (int)"42";        // 문자열 "42" → 정수 42
$b = (float)"3.14";    // 문자열 "3.14" → 실수 3.14
$c = (string)100;      // 정수 100 → 문자열 "100"
$d = (bool)1;          // 정수 1 → true
$e = (bool)0;          // 정수 0 → false

echo "(int)\"42\"  = "; var_dump($a); // 예상: int(42)
echo "(float)\"3.14\" = "; var_dump($b); // 예상: float(3.14)
echo "(string)100 = "; var_dump($c); // 예상: string(3) "100"
echo "(bool)1    = "; var_dump($d); // 예상: bool(true)
echo "(bool)0    = "; var_dump($e); // 예상: bool(false)

// 🧩 예제 2: 변환 함수 — intval / floatval / strval / boolval
// ─────────────────────────────────────────────────────────────
// 캐스팅과 동일한 결과를 함수 형태로도 쓸 수 있습니다.
// 함수를 쓰면 `array_map('intval', $arr)` 처럼 고차 함수의 인자로
// "변환 동작" 자체를 넘기기가 편해집니다. 코딩테스트에서 자주 씁니다.

echo "intval(\"42\")     = ", intval("42"), "\n";     // 예상: 42
echo "intval(\"  42\")   = ", intval("  42"), "\n";   // 예상: 42 (앞 공백 무시)
echo "intval(\"42abc\")  = ", intval("42abc"), "\n";  // 예상: 42 (숫자까지만 읽음)
echo "intval(\"abc\")    = ", intval("abc"), "\n";    // 예상: 0  (실패 시 0)
echo "intval(\"0x1A\",16)= ", intval("0x1A", 16), "\n"; // 예상: 26 (16진수 변환)

// 🧩 예제 3: 암묵적 형 변환 — 연산 중에 저절로 바뀌는 경우
// ─────────────────────────────────────────────────────────────
// PHP 는 "대충 알아서 해 주는" 성격이 있어, 산술 연산에서는 문자열도
// 자동으로 숫자로 변환합니다. 편리하지만 실수의 원인이 되니 주의하세요.

echo "\"10\" + 5       = ", "10" + 5, "\n";       // 예상: 15  ("10" → 10 으로 변환)
echo "\"10\" + \"5\"   = ", "10" + "5", "\n";     // 예상: 15
echo "\"10abc\" + 5    = ", "10abc" + 5, "\n";    // 예상: 15 (숫자 부분만 사용, PHP 8+ 는 경고 표시)
// ⚠️ PHP 8.0 부터 "숫자가 아닌 문자열" 은 경고(Warning) 를 내도록 바뀌었습니다.
//    코딩테스트에서는 입력이 항상 깨끗하다고 가정하고 진행해도 무방합니다.

// 🧩 예제 4: bool 로의 변환 — "falsy" 값 목록
// ─────────────────────────────────────────────────────────────
// PHP 에서 아래 값들은 불리언으로 변환하면 false 가 됩니다.
//   false, 0, 0.0, "", "0", [], null
// 그 외에는 전부 true 로 간주됩니다.
// ⚠️ 특히 "0" (문자 0) 이 false 라는 점은 초보자가 자주 놓치는 포인트입니다!

var_dump((bool)false);  // 예상: bool(false)
var_dump((bool)0);      // 예상: bool(false)
var_dump((bool)0.0);    // 예상: bool(false)
var_dump((bool)"");     // 예상: bool(false)
var_dump((bool)"0");    // 예상: bool(false)  ← 주의!
var_dump((bool)[]);     // 예상: bool(false)
var_dump((bool)null);   // 예상: bool(false)

var_dump((bool)"0.0");  // 예상: bool(true)  ← "0.0" 은 true! (위 "0" 과 다름)
var_dump((bool)"false");// 예상: bool(true)  ← 문자열 "false" 도 true!
var_dump((bool)-1);     // 예상: bool(true)  ← 음수도 true

// 🧩 예제 5: 배열 ↔ 문자열
// ─────────────────────────────────────────────────────────────
// 배열을 문자열로 만들 때는 `implode()` 를, 반대는 `explode()` 를 씁니다.
// `(string)$arr` 은 권장하지 않습니다 (단순 "Array" 문자열이 되기 때문).

$parts = ["가", "나", "다"];
echo implode(",", $parts), "\n";    // 예상: 가,나,다
echo implode("", $parts), "\n";     // 예상: 가나다 (구분자 없이 붙이기)

$words = explode(" ", "PHP 는 재미있다");
print_r($words); // 예상: Array ( [0] => PHP [1] => 는 [2] => 재미있다 )

// ─────────────────────────────────────────────────────────────
// ✅ 자기 검증 (assert)
// ─────────────────────────────────────────────────────────────
assert((int)"42" === 42,            "(int)\"42\" = 42");
assert((float)"3.14" === 3.14,      "(float)\"3.14\" = 3.14");
assert((string)100 === "100",       "(string)100 = \"100\"");
assert(intval("42abc") === 42,      "intval 은 숫자까지만 읽음");
assert(intval("abc") === 0,         "변환 실패 시 0");
assert((bool)"0" === false,         "\"0\" 은 false");
assert((bool)"0.0" === true,        "\"0.0\" 은 true (주의!)");
assert(implode(",", [1,2,3]) === "1,2,3", "implode 로 연결");
assert(explode(",", "a,b,c") === ["a","b","c"], "explode 로 분리");

echo "\n🎉 모든 예제와 검증을 통과했습니다!\n";

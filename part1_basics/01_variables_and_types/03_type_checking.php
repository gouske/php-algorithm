<?php
/**
 * 🧩 03. 타입 확인 (Type Checking)
 *
 * 배우는 내용
 *   - 변수의 타입을 확인하는 여러 가지 방법
 *   - var_dump / gettype / is_int / is_string 등의 차이
 *   - 디버깅할 때 어떤 것을 언제 써야 하는지
 *
 * 실행 방법 (프로젝트 루트에서)
 *   php part1_basics/01_variables_and_types/03_type_checking.php
 *
 * 선수 지식: 01_variables.php, 02_type_conversion.php
 */

ini_set('zend.assertions', '1');
ini_set('assert.exception', '1');

// 🧩 예제 1: var_dump — 디버깅의 1순위 도구
// ─────────────────────────────────────────────────────────────
// var_dump() 는 "타입 + 값" 을 보여주므로 디버깅할 때 가장 자주 씁니다.
// 배열이나 객체처럼 구조가 복잡한 값도 계층적으로 펼쳐서 출력해 줍니다.

$val = 42;
var_dump($val);          // 예상: int(42)

$arr = [1, "two", 3.0];
var_dump($arr);
// 예상:
// array(3) {
//   [0]=> int(1)
//   [1]=> string(3) "two"
//   [2]=> float(3)
// }

// 🧩 예제 2: gettype — 타입 이름 문자열 반환
// ─────────────────────────────────────────────────────────────
// gettype() 은 타입을 **문자열로** 돌려줍니다. 로그나 에러 메시지에 쓰기 좋습니다.
// 다만 반환값이 "integer" / "double" 처럼 우리가 흔히 말하는 "int" / "float" 와
// 조금 다르므로, 비교에 쓸 때는 is_int / is_float 같은 전용 함수를 권장합니다.

echo gettype(42), "\n";        // 예상: integer  ← "int" 아님!
echo gettype(3.14), "\n";      // 예상: double   ← "float" 아님! (내부적으로 double)
echo gettype("Hi"), "\n";      // 예상: string
echo gettype(true), "\n";      // 예상: boolean
echo gettype(null), "\n";      // 예상: NULL
echo gettype([1,2,3]), "\n";   // 예상: array

// 🧩 예제 3: is_xxx 계열 — 타입 판별 함수
// ─────────────────────────────────────────────────────────────
// 비교해야 할 때는 `is_int($x)` 처럼 **전용 함수** 를 쓰는 게 가장 안전합니다.
// 결과가 bool 이라 if 문에 바로 넣기 좋습니다.

$x = 42;
echo "is_int(42)     : "; var_dump(is_int($x));        // 예상: bool(true)
echo "is_integer(42) : "; var_dump(is_integer($x));    // 예상: bool(true)  ← is_int 의 별칭
echo "is_float(42)   : "; var_dump(is_float($x));      // 예상: bool(false)
echo "is_string(42)  : "; var_dump(is_string($x));     // 예상: bool(false)

$z = null;
echo "is_null(null)  : "; var_dump(is_null($z));       // 예상: bool(true)
echo "is_null(0)     : "; var_dump(is_null(0));        // 예상: bool(false) ← 0 은 null 이 아님!

$arr = [1, 2];
echo "is_array(\$arr): "; var_dump(is_array($arr));    // 예상: bool(true)

// 🧩 예제 4: isset / empty — 변수 존재/비어있음 확인
// ─────────────────────────────────────────────────────────────
// PHP 에서 가장 자주 쓰는 두 함수입니다. 차이점을 꼭 구분해 두세요.
//   - isset($v)   : 변수가 **정의되어 있고 null 이 아닌가?**
//   - empty($v)   : 변수가 **없거나 falsy 한가?** (0, "", "0", [], null 등)

$defined = "hello";
$nullish = null;
// $undefined 는 선언조차 하지 않은 상태

var_dump(isset($defined));    // 예상: bool(true)
var_dump(isset($nullish));    // 예상: bool(false) ← null 은 "설정 안 된 것" 으로 취급
var_dump(isset($undefined));  // 예상: bool(false)

var_dump(empty($defined));    // 예상: bool(false) ("hello" 는 truthy)
var_dump(empty(""));          // 예상: bool(true)
var_dump(empty(0));           // 예상: bool(true)  ← 0 도 empty!
var_dump(empty("0"));         // 예상: bool(true)  ← "0" 도 empty! (주의)

// ─────────────────────────────────────────────────────────────
// ✅ 자기 검증 (assert)
// ─────────────────────────────────────────────────────────────
assert(is_int(42),              "정수 판별");
assert(is_float(3.14),          "실수 판별");
assert(is_string("hi"),         "문자열 판별");
assert(is_bool(true),           "불리언 판별");
assert(is_null(null),           "null 판별");
assert(is_array([1,2]),         "배열 판별");

assert(gettype(42) === "integer", "gettype 은 integer 문자열 반환");
assert(gettype(3.14) === "double", "gettype 은 double 문자열 반환");

assert(isset($defined),         "정의된 변수는 isset true");
assert(!isset($nullish),        "null 은 isset false");
assert(empty(""),               "빈 문자열은 empty true");
assert(empty("0"),              "\"0\" 도 empty true (주의!)");

echo "\n🎉 모든 예제와 검증을 통과했습니다!\n";

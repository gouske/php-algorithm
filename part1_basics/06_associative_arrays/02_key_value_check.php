<?php
/**
 * 🧩 06-02. 연관 배열에서 키/값 존재 확인
 *
 * 배우는 내용
 *   - isset($a[$k])            : 키가 있고 값이 null 이 아닌가? (가장 자주 씀)
 *   - array_key_exists($k, $a) : 키의 존재 여부만 확인 (값이 null 이어도 true)
 *   - in_array($v, $a, true)   : 값이 배열에 있는가?
 *   - 세 함수의 미세한 차이를 반드시 구분!
 *
 * 실행 방법
 *   php part1_basics/06_associative_arrays/02_key_value_check.php
 */

ini_set('zend.assertions', '1');
ini_set('assert.exception', '1');

$data = [
    "name"  => "Alice",
    "email" => null,      // 값이 null 인 키
];

// 🧩 예제 1: isset vs array_key_exists
// ─────────────────────────────────────────────────────────────
// 이 둘의 차이는 **값이 null 일 때** 드러납니다.
//   - isset($d["email"]) → false  (값이 null 이므로)
//   - array_key_exists("email", $d) → true (키 자체는 존재)

var_dump(isset($data["name"]));               // 예상: bool(true)
var_dump(isset($data["email"]));              // 예상: bool(false) ← null 이라서 false!
var_dump(isset($data["phone"]));              // 예상: bool(false)

var_dump(array_key_exists("name", $data));    // 예상: bool(true)
var_dump(array_key_exists("email", $data));   // 예상: bool(true)  ← null 이어도 키는 있음!
var_dump(array_key_exists("phone", $data));   // 예상: bool(false)

// 💡 언제 어느 것을 쓰나?
//   - 대부분의 경우 `isset` 이 편하고 빠름
//   - 값이 null 일 수 있고 **키의 존재 여부만** 엄밀히 구분해야 한다면 `array_key_exists`

// 🧩 예제 2: in_array — 값이 있나?
// ─────────────────────────────────────────────────────────────
// 키가 아닌 **값** 을 기준으로 찾을 때 씁니다. 항상 strict=true 를 주세요.

$fruits = ["apple", "banana", "cherry"];
var_dump(in_array("banana", $fruits, true));   // 예상: bool(true)
var_dump(in_array("grape",  $fruits, true));   // 예상: bool(false)

// 연관 배열에서도 값 기준 검색 가능
var_dump(in_array("Alice", $data, true));      // 예상: bool(true)

// 🧩 예제 3: 키 기반 "안전한 읽기" 관용구
// ─────────────────────────────────────────────────────────────
// 코딩테스트에서 가장 자주 쓰는 패턴. 셋 중 편한 것을 선택하면 됩니다.

// 방법 1: 삼항 + isset
$name1 = isset($data["name"]) ? $data["name"] : "unknown";

// 방법 2: null 합치기 연산자 ?? (추천, 가장 짧음)
$name2 = $data["name"] ?? "unknown";

// 방법 3: array_key_exists + 삼항 (null 값도 보존할 때)
$name3 = array_key_exists("name", $data) ? $data["name"] : "unknown";

echo "$name1 | $name2 | $name3\n"; // 예상: Alice | Alice | Alice

// 🧩 예제 4: 빈도 체크에 ?? 활용
// ─────────────────────────────────────────────────────────────
// 다음 장에서 자세히 다룰 빈도 카운트의 핵심 패턴입니다.
// "있으면 +1, 없으면 새로 1 만들기" 를 한 줄에 쓸 수 있습니다.

$count = [];
foreach (["a","b","a","c","b","a"] as $ch) {
    $count[$ch] = ($count[$ch] ?? 0) + 1;
}
print_r($count); // 예상: [a => 3, b => 2, c => 1]

// ─────────────────────────────────────────────────────────────
// ✅ 자기 검증
// ─────────────────────────────────────────────────────────────
$d = ["x" => 1, "y" => null];

assert(isset($d["x"]) === true,                       "값 있는 키는 isset true");
assert(isset($d["y"]) === false,                      "값이 null 이면 isset false");
assert(isset($d["z"]) === false,                      "없는 키도 false");

assert(array_key_exists("x", $d) === true,            "x 키 존재");
assert(array_key_exists("y", $d) === true,            "y 키 존재(값 null 이어도 true)");
assert(array_key_exists("z", $d) === false,           "없는 키는 false");

assert(in_array(1, $d, true),                         "값 기반 포함 여부");
assert(!in_array(2, $d, true),                        "없으면 false");

echo "\n🎉 모든 예제와 검증을 통과했습니다!\n";

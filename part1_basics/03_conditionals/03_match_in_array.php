<?php
/**
 * 🧩 03-03. match 표현식 / in_array
 *
 * 배우는 내용
 *   - match 는 PHP 8 에서 새로 들어온 "안전한 switch"
 *   - switch 와 match 의 핵심 차이 (엄격 비교 === vs 느슨 비교 ==)
 *   - `match(true)` 관용구로 "범위" 도 다룰 수 있다
 *   - in_array($needle, $haystack, strict=true) 로 포함 여부 확인
 *
 * 실행 방법
 *   php part1_basics/03_conditionals/03_match_in_array.php
 */

ini_set('zend.assertions', '1');
ini_set('assert.exception', '1');

// 🧩 예제 1: 기본 match — 값 하나에 여러 결과 매핑
// ─────────────────────────────────────────────────────────────
// 문법:
//   $결과 = match($value) {
//       패턴1, 패턴2 => 결과,
//       default     => 기본값,
//   };
//
// switch 와 다른 점:
//   1) **엄격 비교** (===) — 타입도 맞아야 함
//   2) 자동 break — 아래로 "떨어지지(fall-through)" 않음
//   3) **표현식** 이라서 변수에 대입 가능

$status = "OK";
$msg = match($status) {
    "OK"     => "정상",
    "ERROR"  => "오류",
    "WARN"   => "경고",
    default  => "알 수 없음",
};
echo $msg, "\n"; // 예상: 정상

// 🧩 예제 2: 여러 패턴을 한 줄에
// ─────────────────────────────────────────────────────────────
// 쉼표로 구분하면 여러 패턴을 한 결과로 묶을 수 있습니다.

$day = "SUN";
$type = match($day) {
    "MON", "TUE", "WED", "THU", "FRI" => "평일",
    "SAT", "SUN"                      => "주말",
};
echo $type, "\n"; // 예상: 주말

// 🧩 예제 3: match(true) — 범위 조건에 쓰는 관용구
// ─────────────────────────────────────────────────────────────
// match 는 "값이 같은가?" 를 보지만, **match(true)** 에 조건식을 나열하면
// "첫 번째 true 인 조건의 결과" 를 반환하므로 if-elseif 대신 쓸 수 있습니다.

$score = 85;
$grade = match(true) {
    $score >= 90 => "A",
    $score >= 80 => "B",
    $score >= 70 => "C",
    default      => "F",
};
echo $grade, "\n"; // 예상: B

// 🧩 예제 4: match 는 default 가 없고 일치가 안 되면 예외를 던진다!
// ─────────────────────────────────────────────────────────────
// switch 와 다르게, match 는 일치하는 패턴이 없는데 default 도 없으면
// \UnhandledMatchError 예외를 던집니다. "모든 경우를 다루었는가?" 를 강제해 주어
// 버그를 줄이는 안전장치 역할을 합니다.

try {
    $x = 99;
    $result = match($x) {
        1 => "one",
        2 => "two",
    };
    echo $result, "\n";
} catch (\UnhandledMatchError $e) {
    echo "match 가 일치 패턴을 못 찾아 예외 발생\n"; // 예상 출력
}

// 🧩 예제 5: in_array — 배열에 포함되어 있나?
// ─────────────────────────────────────────────────────────────
// `in_array($needle, $haystack, $strict=true)` 로 엄격 비교를 쓰세요.
// 기본값은 strict=false (느슨) 라 "0" == false 같은 함정에 걸릴 수 있습니다.

$fruits = ["apple", "banana", "cherry"];
var_dump(in_array("apple",  $fruits, true));  // 예상: bool(true)
var_dump(in_array("grape",  $fruits, true));  // 예상: bool(false)

// 🚫 느슨 비교의 함정 — 세 번째 인수를 생략하면 이런 일이 벌어집니다
$nums = [0, 1, 2];
var_dump(in_array("hello", $nums));           // 예상(PHP 7 전통): bool(true)!! ("hello" == 0 이 true 로 평가됨)
// PHP 8 부터는 이 이상한 동작이 개선되었지만, **항상 strict=true 를 쓰는 습관** 을 들이세요.

// ─────────────────────────────────────────────────────────────
// ✅ 자기 검증
// ─────────────────────────────────────────────────────────────
$s = "OK";
$m = match($s) { "OK" => 1, "ERR" => 2 };
assert($m === 1,  "match 기본 동작");

$d = "SAT";
$t = match($d) {
    "MON", "TUE", "WED", "THU", "FRI" => "평일",
    "SAT", "SUN" => "주말",
};
assert($t === "주말", "여러 패턴 묶기");

$n = 75;
$g = match(true) {
    $n >= 90 => "A",
    $n >= 80 => "B",
    $n >= 70 => "C",
    default  => "F",
};
assert($g === "C",    "match(true) 범위 매칭");

assert(in_array("b", ["a","b","c"], true),   "in_array strict true");
assert(!in_array("z", ["a","b","c"], true),  "없는 값은 false");

echo "\n🎉 모든 예제와 검증을 통과했습니다!\n";

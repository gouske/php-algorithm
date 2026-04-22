<?php
/**
 * 🧩 08-04. 화살표 함수 / 클로저
 *
 * 배우는 내용
 *   - 화살표 함수 `fn($x) => 식` (PHP 7.4+)  — 외부 변수 자동 캡처
 *   - 클로저 `function(){ ... } use ($x) { ... }` (PHP 5.3+) — 명시적 캡처
 *   - 정렬 콜백 / 고차 함수 (array_map, array_filter, usort) 에서 활용
 *   - 재귀 클로저 (use (&$self)) 패턴
 *
 * 실행 방법
 *   php part1_basics/08_functions/04_arrow_closure.php
 */

ini_set('zend.assertions', '1');
ini_set('assert.exception', '1');

// 🧩 예제 1: 화살표 함수 — 짧은 한 줄 함수
// ─────────────────────────────────────────────────────────────
// `fn($x) => 식`  은 무명 함수의 짧은 형태입니다.
// 본문은 딱 하나의 **식(expression)** 이어야 합니다 (여러 줄 불가).
// 외부 변수는 **자동으로 캡처** 됩니다 (use 불필요!).

$square = fn($x) => $x * $x;
echo $square(5), "\n"; // 예상: 25

$factor = 10;
$multiply = fn($x) => $x * $factor;  // $factor 가 자동 캡처됨
echo $multiply(7), "\n"; // 예상: 70

// 🧩 예제 2: 클로저 (옛 스타일) — use 로 명시적 캡처
// ─────────────────────────────────────────────────────────────
// PHP 5.3 ~ 7.3 시절 표준 문법. 본문이 여러 줄일 때는 여전히 이 문법을 써야 합니다.
// `use ($x, $y)` 로 캡처할 외부 변수를 명시합니다.

$factor = 10;
$multiplyOld = function($x) use ($factor) {
    return $x * $factor;
};
echo $multiplyOld(7), "\n"; // 예상: 70

// 🧩 예제 3: 고차 함수 (array_map) 에 활용
// ─────────────────────────────────────────────────────────────

$nums = [1, 2, 3, 4, 5];
$doubled = array_map(fn($x) => $x * 2, $nums);
print_r($doubled); // 예상: [2, 4, 6, 8, 10]

$threshold = 3;
$filtered = array_values(array_filter($nums, fn($x) => $x >= $threshold));
print_r($filtered); // 예상: [3, 4, 5]

// 🧩 예제 4: usort 콜백 — 정렬의 "순서 규칙" 을 함수로 표현
// ─────────────────────────────────────────────────────────────

$students = [
    ["name" => "Alice", "score" => 90],
    ["name" => "Bob",   "score" => 85],
    ["name" => "Carol", "score" => 92],
];

// 점수 내림차순 정렬
usort($students, fn($a, $b) => $b["score"] <=> $a["score"]);

foreach ($students as $s) echo "{$s['name']}:{$s['score']} ";
echo "\n"; // 예상: Carol:92 Alice:90 Bob:85

// 🧩 예제 5: 재귀 클로저 — use (&$self) 트릭
// ─────────────────────────────────────────────────────────────
// 함수 이름 없이 정의한 클로저는 자기 자신을 호출할 방법이 필요합니다.
// 변수에 담은 뒤 `use (&$self)` 로 **참조 캡처** 해서 자기 자신을 부릅니다.

$factorial = function(int $n) use (&$factorial): int {
    return $n <= 1 ? 1 : $n * $factorial($n - 1);
};

echo $factorial(5), "\n"; // 예상: 120

// 🧩 예제 6: 화살표 함수에서의 재귀
// ─────────────────────────────────────────────────────────────
// ⚠️ `fn()` 은 **본문에서 외부 변수를 읽을 수만 있고, 재귀 자기 호출은 불가** 합니다.
//    (변수에 "저장 완료된 이후" 에 본문이 실행되기 때문에 자기 자신을 못 봅니다)
// 재귀가 필요하면 위 클로저(function() use (&$self)) 방식을 쓰세요.

// ─────────────────────────────────────────────────────────────
// ✅ 자기 검증
// ─────────────────────────────────────────────────────────────
$sq = fn($x) => $x * $x;
assert($sq(7) === 49,                        "화살표 함수");

$k = 3;
$mul = fn($x) => $x * $k;
assert($mul(4) === 12,                        "외부 변수 자동 캡처");

$ds = array_map(fn($x) => $x * 2, [1,2,3]);
assert($ds === [2,4,6],                       "array_map + fn");

$fact = function(int $n) use (&$fact): int {
    return $n <= 1 ? 1 : $n * $fact($n - 1);
};
assert($fact(6) === 720,                      "재귀 클로저");

echo "\n🎉 모든 예제와 검증을 통과했습니다!\n";

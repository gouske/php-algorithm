<?php
/**
 * 🧩 08-02. 기본값 / 가변 인수 / 여러 값 반환
 *
 * 배우는 내용
 *   - 기본값 매개변수: function f($x = 10)
 *   - 가변 인수: function f(int ...$args) — 임의 개수 인자
 *   - 여러 값 반환: [val1, val2] 로 감싸 반환 후 구조분해
 *
 * 실행 방법
 *   php part1_basics/08_functions/02_default_variadic.php
 */

ini_set('zend.assertions', '1');
ini_set('assert.exception', '1');

// 🧩 예제 1: 기본값 인수
// ─────────────────────────────────────────────────────────────
// 선택적 인자에 기본값을 주면 호출 시 생략할 수 있습니다.
// 기본값은 **함수 시그니처의 뒤쪽** 에 놓는 것이 관례입니다.

function greet(string $name, string $msg = "안녕하세요"): string {
    return "{$msg}, {$name}!";
}

echo greet("Alice"), "\n";             // 예상: 안녕하세요, Alice!
echo greet("Bob", "반가워요"), "\n";    // 예상: 반가워요, Bob!

// 🧩 예제 2: 이름 있는 인수 (PHP 8.0+)
// ─────────────────────────────────────────────────────────────
// 인수가 많을 때 순서 대신 이름으로 전달하면 읽기 편합니다.
// 일부만 지정해도 되고, 순서를 뒤섞어도 됩니다.

echo greet(name: "Carol", msg: "Hi"), "\n"; // 예상: Hi, Carol!
echo greet(msg: "Hey", name: "Dave"), "\n"; // 예상: Hey, Dave!

// 🧩 예제 3: 가변 인수 ...
// ─────────────────────────────────────────────────────────────
// `int ...$args` 는 "임의 개수의 int 인자를 배열로 모아 받겠다" 는 뜻입니다.
// 내부에서 $args 는 일반 배열처럼 다룹니다.

function sumAll(int ...$args): int {
    return array_sum($args);
}

echo sumAll(1, 2, 3),      "\n"; // 예상: 6
echo sumAll(1, 2, 3, 4, 5),"\n"; // 예상: 15
echo sumAll(),             "\n"; // 예상: 0  (인자 0 개여도 OK)

// 이미 배열에 들어 있는 값들을 하나씩 풀어서 넘길 때는 `...` 스프레드 연산자를 씁니다.
$nums = [10, 20, 30];
echo sumAll(...$nums), "\n"; // 예상: 60

// 🧩 예제 4: 여러 값 반환 — 배열 + 구조분해
// ─────────────────────────────────────────────────────────────
// PHP 에는 "튜플" 타입은 없지만, 배열에 담아 반환하면 사실상 동일하게 쓸 수 있습니다.
// 호출자는 `[$a, $b] = f()` 같은 구조분해 문법으로 받아갈 수 있습니다 (PHP 7.1+).

function minMax(array $arr): array {
    return [min($arr), max($arr)];
}

[$lo, $hi] = minMax([3, 1, 4, 1, 5, 9, 2, 6]);
echo "min=$lo, max=$hi\n"; // 예상: min=1, max=9

// 연관 배열로 반환하면 "이름 있는 반환" 처럼 쓸 수 있어 가독성이 좋아집니다.
function stats(array $arr): array {
    return ["min" => min($arr), "max" => max($arr), "sum" => array_sum($arr)];
}

["min" => $mn, "max" => $mx, "sum" => $sm] = stats([1,2,3,4,5]);
echo "min=$mn, max=$mx, sum=$sm\n"; // 예상: min=1, max=5, sum=15

// ─────────────────────────────────────────────────────────────
// ✅ 자기 검증
// ─────────────────────────────────────────────────────────────
assert(greet("A") === "안녕하세요, A!",              "기본값 사용");
assert(greet("B", "Hi") === "Hi, B!",                 "기본값 덮어쓰기");

assert(sumAll(1,2,3,4) === 10,                         "가변 인수");
assert(sumAll(...[1,2,3]) === 6,                        "스프레드로 풀기");

[$lo, $hi] = minMax([4,2,8,1]);
assert($lo === 1 && $hi === 8,                          "여러 값 반환 + 구조분해");

echo "\n🎉 모든 예제와 검증을 통과했습니다!\n";

<?php
/**
 * 🧩 10-02. 배열 관련 핵심 내장 함수
 *
 * 배우는 내용
 *   - count, array_sum, array_product
 *   - array_unique (중복 제거), array_reverse (뒤집기)
 *   - array_map / array_filter / array_reduce (고차 함수)
 *   - array_slice / array_merge / array_combine
 *   - range
 *
 * 실행 방법
 *   php part1_basics/10_builtin_functions/02_array_functions.php
 */

ini_set('zend.assertions', '1');
ini_set('assert.exception', '1');

$arr = [3, 1, 4, 1, 5, 9, 2, 6];

// 🧩 예제 1: 집계 함수
// ─────────────────────────────────────────────────────────────

echo count($arr), "\n";          // 예상: 8   (길이)
echo array_sum($arr), "\n";      // 예상: 31  (합계)
echo array_product([1,2,3,4]), "\n"; // 예상: 24  (곱)

// 🧩 예제 2: 중복 제거 / 뒤집기 / 배열 채우기
// ─────────────────────────────────────────────────────────────

print_r(array_unique($arr));     // 예상: [3,1,4,5,9,2,6] (첫 등장만 유지, 키는 유지!)
print_r(array_values(array_unique($arr))); // 재인덱싱 관용구

print_r(array_reverse($arr));    // 예상: [6,2,9,5,1,4,1,3]

print_r(array_fill(0, 5, 0));    // 예상: [0,0,0,0,0]
print_r(range(1, 5));            // 예상: [1,2,3,4,5]
print_r(range(0, 10, 2));        // 예상: [0,2,4,6,8,10]

// 🧩 예제 3: 슬라이스 / 병합
// ─────────────────────────────────────────────────────────────

print_r(array_slice($arr, 2, 3)); // 예상: [4, 1, 5]  (인덱스 2 부터 3개)
print_r(array_slice($arr, -3));   // 예상: [9, 2, 6]  (끝에서 3개)

print_r(array_merge([1,2,3], [4,5,6])); // 예상: [1,2,3,4,5,6]

// 🧩 예제 4: 고차 함수 복습 — map / filter / reduce
// ─────────────────────────────────────────────────────────────

// 제곱 변환
print_r(array_map(fn($x) => $x * $x, $arr));
// 예상: [9,1,16,1,25,81,4,36]

// 짝수만 필터 + 재인덱싱
print_r(array_values(array_filter($arr, fn($x) => $x % 2 === 0)));
// 예상: [4, 2, 6]

// 누적 합
echo array_reduce($arr, fn($acc, $x) => $acc + $x, 0), "\n"; // 예상: 31

// 누적 최댓값 (초기값 PHP_INT_MIN 으로 시작)
echo array_reduce($arr, fn($acc, $x) => max($acc, $x), PHP_INT_MIN), "\n"; // 예상: 9

// 🧩 예제 5: array_combine — 두 배열을 짝지어 연관 배열로
// ─────────────────────────────────────────────────────────────

$keys   = ["name", "age", "city"];
$values = ["Alice", 30, "Seoul"];
print_r(array_combine($keys, $values));
// 예상:
// [
//   "name" => "Alice",
//   "age"  => 30,
//   "city" => "Seoul",
// ]

// ─────────────────────────────────────────────────────────────
// ✅ 자기 검증
// ─────────────────────────────────────────────────────────────
assert(count([1,2,3]) === 3,                          "count");
assert(array_sum([1,2,3,4]) === 10,                    "sum");
assert(array_product([2,3,4]) === 24,                  "product");

assert(array_values(array_unique([1,1,2,2,3])) === [1,2,3], "unique");
assert(array_reverse([1,2,3]) === [3,2,1],              "reverse");
assert(array_slice([1,2,3,4,5], 1, 2) === [2,3],        "slice");
assert(array_merge([1,2], [3,4]) === [1,2,3,4],         "merge");

$sq = array_map(fn($x)=>$x*$x, [1,2,3]);
assert($sq === [1,4,9],                                 "map 제곱");

$evens = array_values(array_filter([1,2,3,4,5], fn($x)=>$x%2===0));
assert($evens === [2,4],                                "filter 짝수");

assert(array_reduce([1,2,3,4], fn($a,$x)=>$a+$x, 0) === 10, "reduce 합");
assert(array_combine(["a","b"], [1,2]) === ["a"=>1, "b"=>2], "combine");

echo "\n🎉 모든 예제와 검증을 통과했습니다!\n";

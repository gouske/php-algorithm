<?php
/**
 * 🧩 06-03. 연관 배열 순회
 *
 * 배우는 내용
 *   - foreach 로 값만 / 키+값 순회
 *   - array_keys() / array_values() 로 키·값 분리해서 얻기
 *   - 정렬이 필요하면 ksort / asort / arsort / krsort
 *
 * 실행 방법
 *   php part1_basics/06_associative_arrays/03_iteration.php
 */

ini_set('zend.assertions', '1');
ini_set('assert.exception', '1');

$scores = ["Alice" => 90, "Bob" => 85, "Carol" => 77];

// 🧩 예제 1: 키 + 값 순회 (가장 자주 씀)
// ─────────────────────────────────────────────────────────────
foreach ($scores as $name => $score) {
    echo "$name: $score\n";
}
// 예상:
// Alice: 90
// Bob: 85
// Carol: 77

// 🧩 예제 2: 키만, 값만 따로 뽑기
// ─────────────────────────────────────────────────────────────

$names  = array_keys($scores);    // 키만 배열로
$points = array_values($scores);  // 값만 배열로

print_r($names);  // 예상: ["Alice","Bob","Carol"]
print_r($points); // 예상: [90, 85, 77]

// array_keys 는 필터도 지원: 두 번째 인수 값을 넘기면 그 값과 일치하는 키만 반환
$who90 = array_keys($scores, 90);
print_r($who90); // 예상: ["Alice"]  (점수 90 인 사람의 키 목록)

// 🧩 예제 3: 연관 배열 정렬 — 키 / 값 기준
// ─────────────────────────────────────────────────────────────
// 연관 배열에서 `sort()` 를 쓰면 키가 날아가므로 대신 ksort/asort 류를 씁니다.
//
//   ksort($a)  : **키** 오름차순, 값은 쌍으로 따라감
//   krsort($a) : 키 내림차순
//   asort($a)  : **값** 오름차순, 키 유지
//   arsort($a) : 값 내림차순

$s = ["Alice" => 90, "Bob" => 85, "Carol" => 77];

ksort($s);
print_r($s);
// 예상: Alice=>90, Bob=>85, Carol=>77  (키 알파벳 순)

asort($s);
print_r($s);
// 예상: Carol=>77, Bob=>85, Alice=>90  (값 오름차순, 키는 그대로)

arsort($s);
print_r($s);
// 예상: Alice=>90, Bob=>85, Carol=>77  (값 내림차순)

// 🧩 예제 4: 연관 배열의 원소 수
// ─────────────────────────────────────────────────────────────
echo "원소 수: ", count($scores), "\n"; // 예상: 3

// 🧩 예제 5: 연관 배열 ↔ 인덱스 배열 변환
// ─────────────────────────────────────────────────────────────
// array_combine([keys], [values]) : 두 배열을 "짝지어" 연관 배열로
// array_flip($a) : 키와 값을 뒤집음 (값이 유일해야 함)

$pairs = array_combine(["x","y","z"], [1,2,3]);
print_r($pairs); // 예상: [x=>1, y=>2, z=>3]

$flipped = array_flip($pairs);
print_r($flipped); // 예상: [1=>"x", 2=>"y", 3=>"z"]

// ─────────────────────────────────────────────────────────────
// ✅ 자기 검증
// ─────────────────────────────────────────────────────────────
$s = ["b" => 2, "a" => 1, "c" => 3];

assert(array_keys($s) === ["b", "a", "c"],       "키 목록");
assert(array_values($s) === [2, 1, 3],           "값 목록");

$c = $s;
ksort($c);
assert(array_keys($c) === ["a","b","c"],         "ksort 로 키 오름차순");

$c = $s;
asort($c);
assert(array_values($c) === [1, 2, 3],           "asort 는 값 오름차순");

assert(array_combine(["x","y"], [10,20]) === ["x"=>10,"y"=>20], "combine");
assert(array_flip(["x"=>1,"y"=>2]) === [1=>"x", 2=>"y"],        "flip");

echo "\n🎉 모든 예제와 검증을 통과했습니다!\n";

<?php
/**
 * 🧩 05-03. 배열 탐색 / 정렬
 *
 * 배우는 내용
 *   - in_array($needle, $haystack, strict=true) : 포함 여부
 *   - array_search($needle, $haystack, strict=true) : 첫 인덱스 (없으면 false)
 *   - sort / rsort : 오름차순 / 내림차순 (in-place, 인덱스 재설정)
 *   - usort($arr, 콜백) : 커스텀 정렬
 *   - PHP 7+ 의 `<=>` (우주선 연산자) 를 usort 콜백에서 활용
 *
 * 실행 방법
 *   php part1_basics/05_arrays/03_search_sort.php
 */

ini_set('zend.assertions', '1');
ini_set('assert.exception', '1');

// 🧩 예제 1: in_array — 포함 여부
// ─────────────────────────────────────────────────────────────
// `strict=true` 를 꼭 넣으세요. 안 넣으면 "3" == 3 같은 느슨 비교가 적용돼 버그가 납니다.

$arr = [3, 1, 4, 1, 5, 9, 2, 6];
var_dump(in_array(4, $arr, true));    // 예상: bool(true)
var_dump(in_array(7, $arr, true));    // 예상: bool(false)
var_dump(in_array("3", $arr, true));  // 예상: bool(false) ← "3" 은 문자열이라 엄격 비교 실패

// 🧩 예제 2: array_search — 값을 찾아 인덱스 반환
// ─────────────────────────────────────────────────────────────
// 찾지 못하면 `false` 를 돌려줍니다. `0` 과 `false` 를 구분해야 하므로
// **반드시 `===` 로 비교** 하세요 (0 == false 는 true 라 오동작 위험).

$idx = array_search(4, $arr, true);
echo "4 의 인덱스: $idx\n"; // 예상: 4 의 인덱스: 2

$idx = array_search(99, $arr, true);
var_dump($idx);              // 예상: bool(false)
var_dump($idx === false);    // 예상: bool(true)

// 🧩 예제 3: sort / rsort — 가장 기본적인 정렬
// ─────────────────────────────────────────────────────────────
// sort() 는 **in-place** (원본 배열을 직접 수정) 로 동작하고, 키를 0,1,2,... 로 재설정합니다.
// 반환값은 단순 bool (성공 여부) 이므로 대입받지 않습니다!

$arr = [3, 1, 4, 1, 5, 9, 2, 6];
sort($arr);
print_r($arr); // 예상: [1, 1, 2, 3, 4, 5, 6, 9]

rsort($arr);
print_r($arr); // 예상: [9, 6, 5, 4, 3, 2, 1, 1]

// 🧩 예제 4: usort — 콜백으로 커스텀 정렬
// ─────────────────────────────────────────────────────────────
// usort 콜백은 두 원소 $a, $b 를 받아서
//   - 음수(-1) : $a 가 **앞으로** 간다
//   - 0        : 순서 유지
//   - 양수(+1) : $a 가 **뒤로** 간다
// 를 돌려줘야 합니다.
// 가장 깔끔한 표현은 PHP 7+ 의 우주선 연산자 `<=>` 입니다.

$arr = [3, 1, 4, 1, 5, 9, 2, 6];

usort($arr, fn($a, $b) => $a <=> $b);   // 오름차순
print_r($arr); // 예상: [1, 1, 2, 3, 4, 5, 6, 9]

usort($arr, fn($a, $b) => $b <=> $a);   // 내림차순
print_r($arr); // 예상: [9, 6, 5, 4, 3, 2, 1, 1]

// 🧩 예제 5: 객체/연관배열 다중 기준 정렬
// ─────────────────────────────────────────────────────────────
// "점수 내림차순, 같으면 이름 오름차순" 같은 여러 기준은 `?:` 또는 `if` 로 단계별 비교.

$students = [
    ["name" => "Alice", "score" => 90],
    ["name" => "Bob",   "score" => 85],
    ["name" => "Eve",   "score" => 90],
    ["name" => "Dave",  "score" => 85],
];

usort($students, function($a, $b) {
    // 1순위: 점수 내림차순
    $cmp = $b["score"] <=> $a["score"];
    if ($cmp !== 0) return $cmp;
    // 2순위: 이름 오름차순 (문자열 비교는 strcmp)
    return strcmp($a["name"], $b["name"]);
});

foreach ($students as $s) echo "{$s['name']}: {$s['score']}\n";
// 예상:
// Alice: 90
// Eve: 90
// Bob: 85
// Dave: 85

// ─────────────────────────────────────────────────────────────
// ✅ 자기 검증
// ─────────────────────────────────────────────────────────────
assert(in_array(5, [1,2,3,4,5], true),                 "5 포함");
assert(array_search(5, [1,2,3,4,5], true) === 4,       "5 는 인덱스 4");
assert(array_search(9, [1,2,3,4,5], true) === false,   "없으면 false");

$a = [3,1,2];
sort($a);
assert($a === [1,2,3],  "sort 오름차순");
rsort($a);
assert($a === [3,2,1],  "rsort 내림차순");

$a = [5,3,1,4,2];
usort($a, fn($x,$y) => $x <=> $y);
assert($a === [1,2,3,4,5], "usort 오름차순");

echo "\n🎉 모든 예제와 검증을 통과했습니다!\n";

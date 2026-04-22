<?php
/**
 * 🧩 01. 이분 탐색 (Binary Search) — 개념 파일
 *
 * 배우는 내용
 *   1) "정렬된" 배열에서 값을 찾을 때 탐색 범위를 **절반씩** 줄여가는 방법 — O(log N)
 *   2) 직접 구현 (while 루프 버전)
 *   3) "파라메트릭 서치": 답의 범위 자체에 이분 탐색을 거는 패턴
 *
 * 왜 빠른가?
 *   - N 개 중 찾는 평균 비교 횟수가 log₂N
 *     (N=1,000,000 → 약 20회면 충분!)
 *
 * 실행 방법
 *   php part2_algorithms/01_binary_search/concept.php
 *
 * 선수 지식:
 *   - Part 1/04_loops (while)
 *   - Part 1/10_builtin_functions/01_math (intdiv)
 */

ini_set('zend.assertions', '1');
ini_set('assert.exception', '1');

// 🧩 개념 1: 기본 이분 탐색
// ─────────────────────────────────────────────────────────────
// 핵심 아이디어:
//   - 현재 탐색 구간의 중간값을 본다 (mid = (left+right) / 2)
//   - 중간값이 target 이면 찾음!
//   - 중간값 < target  → 왼쪽 절반은 볼 필요 없음 (정렬되어 있으니까)
//                        → left = mid + 1
//   - 중간값 > target  → 오른쪽 절반은 볼 필요 없음
//                        → right = mid - 1
//   - 구간이 뒤집어지면 (left > right) 탐색 실패

/**
 * 정렬된 배열에서 target 의 인덱스를 찾습니다. 없으면 -1.
 *
 * ⚠️ 정수 오버플로 방지 팁:
 *    `intdiv($left + $right, 2)` 는 $left+$right 가 PHP_INT_MAX 근처면 오버플로 가능.
 *    안전한 공식: `$left + intdiv($right - $left, 2)`  (여기서는 작은 수라 단순 형태 사용)
 */
function binarySearch(array $arr, int $target): int
{
    $left = 0;
    $right = count($arr) - 1;

    while ($left <= $right) {
        $mid = intdiv($left + $right, 2); // 정수 나눗셈 (02_operators/01 참조)

        if ($arr[$mid] === $target) {
            return $mid;                   // ✅ 찾음!
        } elseif ($arr[$mid] < $target) {
            $left = $mid + 1;              // target 이 더 크다 → 오른쪽 절반으로
        } else {
            $right = $mid - 1;             // target 이 더 작다 → 왼쪽 절반으로
        }
    }
    return -1;                             // 탐색 실패
}

$arr = [1, 3, 5, 7, 9, 11, 13, 15, 17, 19];
echo "5  의 위치: ", binarySearch($arr, 5), "\n";  // 예상: 2
echo "17 의 위치: ", binarySearch($arr, 17), "\n"; // 예상: 8
echo "4  의 위치: ", binarySearch($arr, 4), "\n";  // 예상: -1 (없음)

// 🧩 개념 2: "몇 번째로 작은가?" — lower_bound / upper_bound
// ─────────────────────────────────────────────────────────────
// PHP 표준에는 C++ 의 lower_bound 같은 함수가 없으므로 직접 구현합니다.
//
//   lower_bound(arr, x) = "arr 에서 x 이상이 **처음 나오는** 인덱스"
//   upper_bound(arr, x) = "arr 에서 x 초과가 **처음 나오는** 인덱스"
//
// x 가 등장하는 횟수 = upper_bound - lower_bound

function lowerBound(array $arr, int $x): int
{
    $lo = 0;
    $hi = count($arr);  // 주의: hi = count (N), -1 이 아님 (열린 구간)
    while ($lo < $hi) {
        $mid = intdiv($lo + $hi, 2);
        if ($arr[$mid] < $x)
            $lo = $mid + 1;  // x 이상을 아직 못 본 경우
        else
            $hi = $mid;       // x 이상이 있음 → 왼쪽도 확인
    }
    return $lo;
}

function upperBound(array $arr, int $x): int
{
    $lo = 0;
    $hi = count($arr);
    while ($lo < $hi) {
        $mid = intdiv($lo + $hi, 2);
        if ($arr[$mid] <= $x)
            $lo = $mid + 1; // x 와 같아도 오른쪽으로
        else
            $hi = $mid;
    }
    return $lo;
}

$dupes = [1, 2, 2, 2, 3, 4, 5];
echo "lower(2) = ", lowerBound($dupes, 2), "\n"; // 예상: 1
echo "upper(2) = ", upperBound($dupes, 2), "\n"; // 예상: 4
echo "2 개수  = ", upperBound($dupes, 2) - lowerBound($dupes, 2), "\n"; // 예상: 3

// 🧩 개념 3: 파라메트릭 서치 — "답 자체에 이분 탐색"
// ─────────────────────────────────────────────────────────────
// 문제: "조건을 만족하는 최댓값 / 최솟값" 을 찾으라.
// 조건이 "단조(monotonic)" 하면 (= 어느 값까지는 OK, 그 이후는 전부 NO) 이분 탐색 가능.
//
// 예: "길이 L 로 자르면 K 개 이상 얻을 수 있는가?" 는 L 이 작을수록 많이 얻는 단조 조건.
//     → 가장 큰 L 을 이분 탐색으로 찾기.
//
// 아래 예제: sorted 배열에서 "target 이하인 원소의 개수가 K 이상이 되는 최소 값" 찾기.

function maxLessOrEqualCount(array $sorted, int $k): int
{
    // "target 이하인 원소가 k 개 이상인 target 의 **최댓값**" 을 찾는다.
    // sorted 배열이니까, target 이 커질수록 "target 이하 개수" 도 증가 → 단조 증가.
    $lo = $sorted[0];
    $hi = $sorted[count($sorted) - 1];
    $answer = -1;

    while ($lo <= $hi) {
        $mid = intdiv($lo + $hi, 2);

        // mid 이하인 원소 수를 센다 (upperBound 로 O(log N))
        $count = upperBound($sorted, $mid);

        if ($count >= $k) {
            $answer = $mid;    // 조건 만족 → 더 크게도 가능한지 확인
            $lo = $mid + 1;
        } else {
            $hi = $mid - 1;    // 부족 → 더 작은 범위로 시도
        }
    }
    return $answer;
}
// 예: [1,2,3,4,5,6,7] 에서 "target 이하 원소가 3 개 이상" 인 target 최댓값? → 7
//     (target=3 → 3개, target=7 → 7개, 조건 만족하는 가장 큰 target 은 7)
$sorted = [1, 2, 3, 4, 5, 6, 7];
echo "최댓값: ", maxLessOrEqualCount($sorted, 3), "\n"; // 예상: 7

// ─────────────────────────────────────────────────────────────
// ✅ 자기 검증
// ─────────────────────────────────────────────────────────────
$arr = [1, 3, 5, 7, 9];
assert(binarySearch($arr, 7) === 3, "target 존재");
assert(binarySearch($arr, 4) === -1, "target 없음");

$dup = [1, 2, 2, 2, 3];
assert(lowerBound($dup, 2) === 1, "lower_bound");
assert(upperBound($dup, 2) === 4, "upper_bound");
assert(upperBound($dup, 2) - lowerBound($dup, 2) === 3, "2 의 개수");

// 빈 배열, 경계값
assert(binarySearch([], 5) === -1, "빈 배열");
assert(binarySearch([5], 5) === 0, "원소 1개");
assert(binarySearch([1, 2, 3], 1) === 0, "첫 원소");
assert(binarySearch([1, 2, 3], 3) === 2, "마지막 원소");

echo "\n🎉 모든 예제와 검증을 통과했습니다!\n";

<?php
/**
 * 🧩 백준 1517 — 버블 소트  ★★★
 *
 * 문제 링크: https://www.acmicpc.net/problem/1517
 *
 * 문제 요지
 *   - N (≤ 500,000) 개의 수를 버블 정렬로 오름차순 정렬할 때,
 *     수행되는 **swap 횟수** 를 구하라.
 *
 * 핵심 아이디어
 *   - 버블 정렬의 swap 횟수 = **역전쌍(inversion) 개수**.
 *   - N 이 커서 O(N²) 은 불가 → 병합 정렬 기반 O(N log N) 역전쌍 카운팅.
 *
 * 실행 방법
 *   php part2_algorithms/09_merge_sort/boj_1517_bubble_sort.php
 */

ini_set('zend.assertions', '1');
ini_set('assert.exception', '1');

// 🧩 공식 샘플
//   3
//   3 2 1    → 출력: 3
$SAMPLE = "3\n3 2 1\n";

function open_stdin(string $sample)
{
    $stat = @fstat(STDIN);
    $type = ($stat["mode"] ?? 0) & 0170000;
    if (($type === 0010000) || ($type === 0100000)) return STDIN;
    $mem = fopen("php://memory", "r+");
    fwrite($mem, $sample); rewind($mem);
    return $mem;
}

/**
 * 병합 정렬 기반 역전쌍 카운터. [정렬된 배열, 역전쌍 수] 를 반환.
 */
function mergeSortInversions(array $arr): array {
    $n = count($arr);
    if ($n <= 1) return [$arr, 0];

    $mid = intdiv($n, 2);
    [$L, $il] = mergeSortInversions(array_slice($arr, 0, $mid));
    [$R, $ir] = mergeSortInversions(array_slice($arr, $mid));

    $merged = [];
    $i = $j = 0;
    $im = 0;
    $nL = count($L); $nR = count($R);

    while ($i < $nL && $j < $nR) {
        if ($L[$i] <= $R[$j]) {
            $merged[] = $L[$i++];
        } else {
            // R[j] 가 L[i] 보다 작음 → L[i..] 원소 수만큼 역전쌍 증가
            $im += $nL - $i;
            $merged[] = $R[$j++];
        }
    }
    while ($i < $nL) $merged[] = $L[$i++];
    while ($j < $nR) $merged[] = $R[$j++];

    return [$merged, $il + $ir + $im];
}

function solve($in): int {
    $N = (int)trim(fgets($in));
    $A = array_map('intval', explode(" ", trim(fgets($in))));
    [$_sorted, $inv] = mergeSortInversions($A);
    return $inv;
}

$in = open_stdin($SAMPLE);
echo solve($in), "\n"; // 예상: 3

// ─────────────────────────────────────────────────────────────
// ✅ 자기 검증
// ─────────────────────────────────────────────────────────────
function runWithInput(string $input): int {
    $mem = fopen("php://memory", "r+");
    fwrite($mem, $input); rewind($mem);
    return solve($mem);
}

assert(runWithInput($SAMPLE) === 3,                  "3 2 1 → 3");
assert(runWithInput("5\n1 2 3 4 5\n") === 0,          "이미 정렬 0");
assert(runWithInput("5\n5 4 3 2 1\n") === 10,         "완전 역순 5개");
assert(runWithInput("1\n7\n") === 0,                  "단일 원소");

echo "\n🎉 모든 예제와 검증을 통과했습니다!\n";

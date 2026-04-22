<?php
/**
 * 🧩 백준 12015 — 가장 긴 증가하는 부분 수열 2  ★★☆
 *
 * 문제 링크: https://www.acmicpc.net/problem/12015
 *
 * 문제 요지
 *   - 길이 N (≤ 1,000,000) 의 수열 A 가 주어진다. LIS 의 **길이** 를 출력.
 *   - 11053 과 같지만 N 이 훨씬 크므로 O(N²) 은 TLE. O(N log N) 필수.
 *
 * 핵심 아이디어
 *   - tails[k] = "길이 k+1 인 LIS 의 마지막 값 최솟값" 을 유지하며,
 *     각 원소마다 tails 에서 이분 탐색(lower_bound)으로 위치를 찾아 덮어쓰기.
 *   - 최종 길이 = count(tails).
 *
 * 실행 방법
 *   php part2_algorithms/06_lis/boj_12015_lis_fast.php
 */

ini_set('zend.assertions', '1');
ini_set('assert.exception', '1');

$SAMPLE = "6\n10 20 10 30 20 50\n";

function open_stdin(string $sample)
{
    $stat = @fstat(STDIN);
    $type = ($stat["mode"] ?? 0) & 0170000;
    if (($type === 0010000) || ($type === 0100000)) return STDIN;
    $mem = fopen("php://memory", "r+");
    fwrite($mem, $sample); rewind($mem);
    return $mem;
}

function solve($in): int {
    $N = (int)trim(fgets($in));
    $A = array_map('intval', explode(" ", trim(fgets($in))));

    $tails = [];  // tails[k] 가 "길이 k+1 인 LIS 의 마지막 값의 최솟값"

    foreach ($A as $x) {
        // x 가 들어갈 위치를 이분 탐색 (lower_bound)
        $lo = 0; $hi = count($tails);
        while ($lo < $hi) {
            $mid = intdiv($lo + $hi, 2);
            if ($tails[$mid] < $x) $lo = $mid + 1;   // x 이상 아직 못 봄
            else                   $hi = $mid;        // x 이상 발견 → 왼쪽 쪽으로 좁힘
        }
        $tails[$lo] = $x;   // 자리 덮어쓰기 또는 끝에 추가
    }
    return count($tails);
}

$in = open_stdin($SAMPLE);
echo solve($in), "\n"; // 예상: 4

// ─────────────────────────────────────────────────────────────
// ✅ 자기 검증
// ─────────────────────────────────────────────────────────────
function runWithInput(string $input): int {
    $mem = fopen("php://memory", "r+");
    fwrite($mem, $input); rewind($mem);
    return solve($mem);
}

assert(runWithInput($SAMPLE) === 4,                      "공식 샘플");
assert(runWithInput("5\n1 2 3 4 5\n") === 5,              "오름차순");
assert(runWithInput("5\n5 4 3 2 1\n") === 1,              "역순");
assert(runWithInput("8\n10 9 2 5 3 7 101 18\n") === 4,    "복잡 샘플");

echo "\n🎉 모든 예제와 검증을 통과했습니다!\n";

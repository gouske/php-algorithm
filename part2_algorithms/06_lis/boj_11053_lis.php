<?php
/**
 * 🧩 백준 11053 — 가장 긴 증가하는 부분 수열  ★★☆
 *
 * 문제 링크: https://www.acmicpc.net/problem/11053
 *
 * 문제 요지
 *   - 길이 N (≤ 1000) 의 수열 A 가 주어진다. LIS 의 **길이** 를 출력하라.
 *
 * 핵심 아이디어
 *   - N ≤ 1000 이므로 O(N²) DP 로 충분.
 *   - dp[i] = "A[i] 로 끝나는 LIS 의 길이".
 *
 * 실행 방법
 *   php part2_algorithms/06_lis/boj_11053_lis.php
 */

ini_set('zend.assertions', '1');
ini_set('assert.exception', '1');

// 🧩 공식 샘플
//   6
//   10 20 10 30 20 50
//   → 출력: 4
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

    $dp = array_fill(0, $N, 1);  // 모든 dp[i] 의 최소값은 1 (자기 자신)

    for ($i = 0; $i < $N; $i++) {
        for ($j = 0; $j < $i; $j++) {
            // A[j] < A[i] 일 때만 A[j] 로 끝나는 LIS 뒤에 A[i] 를 붙일 수 있음
            if ($A[$j] < $A[$i]) {
                $dp[$i] = max($dp[$i], $dp[$j] + 1);
            }
        }
    }
    return max($dp);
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
assert(runWithInput("1\n7\n") === 1,                      "단일 원소");
assert(runWithInput("5\n1 2 3 4 5\n") === 5,              "오름차순");
assert(runWithInput("5\n5 4 3 2 1\n") === 1,              "역순");

echo "\n🎉 모든 예제와 검증을 통과했습니다!\n";

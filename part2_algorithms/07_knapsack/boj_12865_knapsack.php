<?php
/**
 * 🧩 백준 12865 — 평범한 배낭  ★★☆
 *
 * 문제 링크: https://www.acmicpc.net/problem/12865
 *
 * 문제 요지
 *   - 물건 N 개 (무게 W, 가치 V). 배낭 용량 K.
 *   - 총 무게 ≤ K 조건에서 **총 가치 최대** 를 구하라.
 *
 * 핵심 아이디어
 *   - 고전 0/1 배낭. 1D DP + 역순 반복.
 *   - dp[w] = "용량 w 에서 얻을 수 있는 최대 가치".
 *
 * 실행 방법
 *   php part2_algorithms/07_knapsack/boj_12865_knapsack.php
 */

ini_set('zend.assertions', '1');
ini_set('assert.exception', '1');

// 🧩 공식 샘플
//   4 7       ← N=4, K=7
//   6 13      ← (무게, 가치)
//   4 8
//   3 6
//   5 12
//   → 출력: 14
$SAMPLE = <<<IN
4 7
6 13
4 8
3 6
5 12

IN;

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
    [$N, $K] = array_map('intval', explode(" ", trim(fgets($in))));

    $dp = array_fill(0, $K + 1, 0);

    for ($i = 0; $i < $N; $i++) {
        [$w, $v] = array_map('intval', explode(" ", trim(fgets($in))));

        // 🔥 역순 반복: 같은 물건이 여러 번 담기지 않도록
        for ($cap = $K; $cap >= $w; $cap--) {
            $dp[$cap] = max($dp[$cap], $dp[$cap - $w] + $v);
        }
    }
    return $dp[$K];
}

$in = open_stdin($SAMPLE);
echo solve($in), "\n"; // 예상: 14

// ─────────────────────────────────────────────────────────────
// ✅ 자기 검증
// ─────────────────────────────────────────────────────────────
function runWithInput(string $input): int {
    $mem = fopen("php://memory", "r+");
    fwrite($mem, $input); rewind($mem);
    return solve($mem);
}

assert(runWithInput($SAMPLE) === 14,                           "공식 샘플");
// 용량이 어떤 물건도 담을 수 없이 작을 때 → 0
assert(runWithInput("1 1\n5 100\n") === 0,                     "담을 수 없음");
// 용량이 충분해 전부 담을 수 있을 때 → 모든 가치 합
assert(runWithInput("3 100\n1 10\n2 20\n3 30\n") === 60,       "전부 담기");

echo "\n🎉 모든 예제와 검증을 통과했습니다!\n";

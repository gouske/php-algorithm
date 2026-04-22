<?php
/**
 * 🧩 백준 7579 — 앱  ★★★
 *
 * 문제 링크: https://www.acmicpc.net/problem/7579
 *
 * 문제 요지
 *   - 앱 N 개. 각 앱의 메모리 사용량 m[i], 비활성화 비용 c[i].
 *   - 메모리 M 바이트 이상을 확보하기 위해, 최소 비용으로 앱들을 비활성화하라.
 *
 * 핵심 아이디어 — "파라미터 뒤집기"
 *   - 일반적인 배낭은 "용량 K 를 축으로 가치 최대화".
 *   - 여기서는 용량(메모리) 이 너무 커서(최대 10,000,000) 그대로 쓰면 TLE/메모리 초과.
 *   - 대신 **비용 총합 (각 c[i] ≤ 100 → 최대 10,000)** 을 축으로
 *     "비용 c 일 때 확보 가능한 **최대 메모리**" 를 DP 로 계산.
 *   - 그러고 나서 dp[c] ≥ M 을 만족하는 최소 c 를 선형 탐색.
 *
 * 실행 방법
 *   php part2_algorithms/07_knapsack/boj_7579_app.php
 */

ini_set('zend.assertions', '1');
ini_set('assert.exception', '1');

// 🧩 공식 샘플 1
//   5 60
//   30 10 20 35 40     ← 메모리
//   3 0 3 5 4          ← 비활성화 비용
//   → 출력: 6
$SAMPLE = <<<IN
5 60
30 10 20 35 40
3 0 3 5 4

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
    [$N, $M] = array_map('intval', explode(" ", trim(fgets($in))));
    $mems  = array_map('intval', explode(" ", trim(fgets($in)))); // 메모리
    $costs = array_map('intval', explode(" ", trim(fgets($in)))); // 비용

    // 비용 총합을 축으로 DP
    $C = array_sum($costs);
    $dp = array_fill(0, $C + 1, 0); // dp[c] = "비용 c 로 얻을 수 있는 최대 메모리"

    for ($i = 0; $i < $N; $i++) {
        // 역순: 0/1 배낭 규칙
        for ($c = $C; $c >= $costs[$i]; $c--) {
            $dp[$c] = max($dp[$c], $dp[$c - $costs[$i]] + $mems[$i]);
        }
    }

    // M 이상 확보 가능한 최소 비용 선형 탐색
    for ($c = 0; $c <= $C; $c++) {
        if ($dp[$c] >= $M) return $c;
    }
    return 0; // 이 문제에선 반드시 답이 존재하는 것으로 가정
}

$in = open_stdin($SAMPLE);
echo solve($in), "\n"; // 예상: 6

// ─────────────────────────────────────────────────────────────
// ✅ 자기 검증
// ─────────────────────────────────────────────────────────────
function runWithInput(string $input): int {
    $mem = fopen("php://memory", "r+");
    fwrite($mem, $input); rewind($mem);
    return solve($mem);
}

assert(runWithInput($SAMPLE) === 6, "공식 샘플 1");
// M=0 이면 아무것도 비활성화 안 해도 됨 → 비용 0
assert(runWithInput("3 0\n10 20 30\n1 2 3\n") === 0, "M=0");

echo "\n🎉 모든 예제와 검증을 통과했습니다!\n";

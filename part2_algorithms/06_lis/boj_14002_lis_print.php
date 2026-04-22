<?php
/**
 * 🧩 백준 14002 — 가장 긴 증가하는 부분 수열 4  ★★★
 *
 * 문제 링크: https://www.acmicpc.net/problem/14002
 *
 * 문제 요지
 *   - LIS 의 **길이** 와 **실제 수열** 을 모두 출력하라.
 *
 * 핵심 아이디어
 *   - O(N²) DP 로 dp[i] 를 채우면서, 갱신이 일어난 순간의 j 를 parent[i] 에 저장.
 *   - dp 최댓값 인덱스부터 parent 를 역추적해 수열 복원.
 *
 * 실행 방법
 *   php part2_algorithms/06_lis/boj_14002_lis_print.php
 */

ini_set('zend.assertions', '1');
ini_set('assert.exception', '1');

// 🧩 공식 샘플
//   6
//   10 20 10 30 20 50
//   → 출력:
//   4
//   10 20 30 50
$SAMPLE = "6\n10 20 10 30 20 50\n";
$EXPECTED = "4\n10 20 30 50";

function open_stdin(string $sample)
{
    $stat = @fstat(STDIN);
    $type = ($stat["mode"] ?? 0) & 0170000;
    if (($type === 0010000) || ($type === 0100000)) return STDIN;
    $mem = fopen("php://memory", "r+");
    fwrite($mem, $sample); rewind($mem);
    return $mem;
}

function solve($in): string {
    $N = (int)trim(fgets($in));
    $A = array_map('intval', explode(" ", trim(fgets($in))));

    $dp = array_fill(0, $N, 1);
    $parent = array_fill(0, $N, -1);

    for ($i = 0; $i < $N; $i++) {
        for ($j = 0; $j < $i; $j++) {
            // 엄격한 부등호(<) 만 OK (같은 값은 "증가" 가 아님)
            if ($A[$j] < $A[$i] && $dp[$j] + 1 > $dp[$i]) {
                $dp[$i] = $dp[$j] + 1;
                $parent[$i] = $j;  // 갱신의 근원이 된 이전 인덱스 기록
            }
        }
    }

    $maxLen = max($dp);
    // LIS 마지막 원소의 인덱스 (가장 앞에 있는 최댓값을 고름)
    $idx = array_search($maxLen, $dp, true);

    // parent 를 거슬러 올라가며 역순 수열 구성
    $seq = [];
    while ($idx !== -1) {
        $seq[] = $A[$idx];
        $idx = $parent[$idx];
    }
    $seq = array_reverse($seq);

    return $maxLen . "\n" . implode(" ", $seq);
}

$in = open_stdin($SAMPLE);
echo solve($in), "\n";

// ─────────────────────────────────────────────────────────────
// ✅ 자기 검증
// ─────────────────────────────────────────────────────────────
function runWithInput(string $input): string {
    $mem = fopen("php://memory", "r+");
    fwrite($mem, $input); rewind($mem);
    return solve($mem);
}

assert(runWithInput($SAMPLE) === $EXPECTED, "공식 샘플");
// 역순: 길이 1, 첫 원소만 LIS
assert(runWithInput("3\n3 2 1\n") === "1\n3", "역순 LIS");

echo "\n🎉 모든 예제와 검증을 통과했습니다!\n";

<?php
/**
 * 🧩 백준 9663 — N-Queen  ★★★
 *
 * 문제 링크: https://www.acmicpc.net/problem/9663
 *
 * 문제 요지
 *   - N (≤ 15) × N 체스판에 서로 공격하지 않게 퀸 N 개를 놓는 경우의 수.
 *
 * 핵심 아이디어
 *   - 백트래킹 + 해시셋 충돌 검사로 O(1) 가지치기.
 *   - PHP 에서 N=14,15 는 계산량이 수천만 이상이라 연관 배열 기반이 board 배열 선형 탐색보다 빠름.
 *
 * 실행 방법
 *   php part2_algorithms/10_backtracking_nqueens/boj_9663_nqueens.php
 */

ini_set('zend.assertions', '1');
ini_set('assert.exception', '1');

$SAMPLE = "8\n"; // N=8 → 92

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
    $count = 0;
    $col = $d1 = $d2 = [];

    $bt = function(int $row) use (&$bt, $N, &$count, &$col, &$d1, &$d2): void {
        if ($row === $N) { $count++; return; }
        for ($c = 0; $c < $N; $c++) {
            if (isset($col[$c]) || isset($d1[$row - $c]) || isset($d2[$row + $c])) continue;
            $col[$c] = $d1[$row - $c] = $d2[$row + $c] = true;
            $bt($row + 1);
            unset($col[$c], $d1[$row - $c], $d2[$row + $c]);
        }
    };
    $bt(0);
    return $count;
}

$in = open_stdin($SAMPLE);
echo solve($in), "\n"; // 예상: 92

// ─────────────────────────────────────────────────────────────
// ✅ 자기 검증
// ─────────────────────────────────────────────────────────────
function runWithInput(string $input): int {
    $mem = fopen("php://memory", "r+");
    fwrite($mem, $input); rewind($mem);
    return solve($mem);
}

assert(runWithInput("1\n") === 1,    "N=1");
assert(runWithInput("4\n") === 2,    "N=4");
assert(runWithInput("8\n") === 92,   "N=8");

echo "\n🎉 모든 예제와 검증을 통과했습니다!\n";

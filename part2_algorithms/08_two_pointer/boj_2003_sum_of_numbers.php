<?php
/**
 * 🧩 백준 2003 — 수들의 합 2  ★★☆
 *
 * 문제 링크: https://www.acmicpc.net/problem/2003
 *
 * 문제 요지
 *   - N (≤ 10,000) 개의 양수 배열 A. 연속된 부분합이 정확히 M 이 되는 경우의 수를 구하라.
 *
 * 핵심 아이디어
 *   - 양수 배열이므로 슬라이딩 윈도우(투 포인터) 로 O(N) 에 해결.
 *
 * 실행 방법
 *   php part2_algorithms/08_two_pointer/boj_2003_sum_of_numbers.php
 */

ini_set('zend.assertions', '1');
ini_set('assert.exception', '1');

// 🧩 공식 샘플 1
//   4 2
//   1 1 1 1    → 출력: 3  (구간 [0,0], [1,1], [2,2] 이 아니라 연속 합 2 인 구간:
//                          [1,1] 3개 (인덱스 0-1, 1-2, 2-3))
$SAMPLE = "4 2\n1 1 1 1\n";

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
    $A = array_map('intval', explode(" ", trim(fgets($in))));

    $count = 0;
    $sum   = 0;
    $left  = 0;

    for ($right = 0; $right < $N; $right++) {
        $sum += $A[$right];
        // 합이 M 을 넘어가면 왼쪽을 당겨 줄임
        while ($sum > $M && $left <= $right) {
            $sum -= $A[$left++];
        }
        if ($sum === $M) $count++;
    }
    return $count;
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

assert(runWithInput($SAMPLE) === 3,                            "공식 샘플");
assert(runWithInput("10 5\n1 2 3 4 2 5 3 1 1 2\n") === 3,       "공식 샘플 2");
assert(runWithInput("1 5\n5\n") === 1,                          "단일 원소 일치");
assert(runWithInput("3 100\n1 2 3\n") === 0,                    "없음");

echo "\n🎉 모든 예제와 검증을 통과했습니다!\n";

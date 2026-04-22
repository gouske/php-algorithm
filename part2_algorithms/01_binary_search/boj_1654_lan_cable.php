<?php
/**
 * 🧩 백준 1654 — 랜선 자르기  ★★☆
 *
 * 문제 링크: https://www.acmicpc.net/problem/1654
 *
 * 문제 요지
 *   - 길이가 다른 랜선 K 개가 있다. 이 랜선들로 길이가 같은 **N 개 이상** 의 랜선을 만들 때,
 *     만들 수 있는 **최대 길이** 를 구하라.
 *
 * 핵심 아이디어
 *   - 자를 길이 mid 가 작을수록 나오는 조각 수는 많아진다 → 단조 감소 (파라메트릭 서치)
 *   - mid 길이로 자르면 각 랜선 L 에서 intdiv(L, mid) 개 얻음
 *   - count >= N 이면 "더 길게도 되는지" 오른쪽 탐색
 *
 * 실행 방법
 *   php part2_algorithms/01_binary_search/boj_1654_lan_cable.php
 */

ini_set('zend.assertions', '1');
ini_set('assert.exception', '1');

// 🧩 샘플 입력 (공식 예제)
//   4 11        ← K=4, N=11
//   802         ← 첫 번째 랜선
//   743
//   457
//   539
//   기대 출력: 200
$SAMPLE = "4 11\n802\n743\n457\n539\n";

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
    // 첫 줄: K (랜선 수), N (필요 개수)
    [$K, $N] = array_map('intval', explode(" ", trim(fgets($in))));

    // 이어지는 K 줄: 각 랜선의 길이
    $lines = [];
    for ($i = 0; $i < $K; $i++) {
        $lines[] = (int)trim(fgets($in));
    }

    // 이분 탐색 범위
    $left  = 1;                   // 최소 1 (0 이면 무한개가 나와 의미 없음)
    $right = max($lines);         // 최댓값 = 가장 긴 랜선 길이
    $answer = 0;

    while ($left <= $right) {
        $mid = intdiv($left + $right, 2);

        // mid 길이로 잘랐을 때 얻는 조각 수
        // 예: 길이 802, mid=200 → intdiv(802, 200) = 4
        $count = 0;
        foreach ($lines as $l) {
            $count += intdiv($l, $mid);
        }

        if ($count >= $N) {
            // 💡 N 개 이상 만들 수 있음 → 더 길게도 가능한지 확인
            $answer = $mid;
            $left = $mid + 1;
        } else {
            // 부족함 → 더 짧게 잘라야 함
            $right = $mid - 1;
        }
    }
    return $answer;
}

$in = open_stdin($SAMPLE);
echo solve($in), "\n"; // 예상: 200

// ─────────────────────────────────────────────────────────────
// ✅ 자기 검증
// ─────────────────────────────────────────────────────────────
function runWithInput(string $input): int {
    $mem = fopen("php://memory", "r+");
    fwrite($mem, $input); rewind($mem);
    return solve($mem);
}

assert(runWithInput("4 11\n802\n743\n457\n539\n") === 200, "공식 샘플");
// 추가 케이스: 모든 랜선 길이가 같고 N = 랜선 수
assert(runWithInput("3 3\n10\n10\n10\n") === 10,           "모두 10, 3개 필요 → 10");

echo "\n🎉 모든 예제와 검증을 통과했습니다!\n";

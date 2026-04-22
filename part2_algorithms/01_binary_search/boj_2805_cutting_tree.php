<?php
/**
 * 🧩 백준 2805 — 나무 자르기  ★★☆
 *
 * 문제 링크: https://www.acmicpc.net/problem/2805
 *
 * 문제 요지
 *   - 길이가 다른 나무 N 그루가 있다. 절단기 높이 H 를 설정하면,
 *     높이가 H 를 초과하는 나무는 그 초과분만큼 잘린다.
 *   - 적어도 M 미터의 나무를 얻기 위해 설정할 수 있는 **H 의 최댓값** 은?
 *
 * 핵심 아이디어
 *   - H 가 작을수록 얻는 나무량은 많아진다 → 단조 감소 관계 (파라메트릭 서치!)
 *   - H 의 탐색 범위: [0, max(trees)]
 *   - "H=mid 로 잘랐을 때 얻는 양 >= M 이면 → 더 높게(=더 적게 자르게) 시도"
 *
 * 시간 복잡도: O(N · log(max)) — max 최대 10억 → log ≈ 30, N 최대 100만 → 3천만 연산
 *
 * 실행 방법
 *   php part2_algorithms/01_binary_search/boj_2805_cutting_tree.php
 *   (표준 입력으로 풀려면: php ... < input.txt)
 */

ini_set('zend.assertions', '1');
ini_set('assert.exception', '1');

// 🧩 가짜 입력: 문제 사이트 샘플 입력 1
//   4 7          ← N=4, M=7
//   20 15 10 17  ← 네 그루의 높이
//   기대 출력: 15
$SAMPLE = "4 7\n20 15 10 17\n";

/**
 * STDIN 또는 SAMPLE 을 자동으로 선택해서 입력 스트림을 돌려줍니다.
 * (Part 1/09_io/01_input_int.php 와 같은 패턴)
 */
function open_stdin(string $sample)
{
    $stat = @fstat(STDIN);
    $type = ($stat["mode"] ?? 0) & 0170000;
    $hasRealInput = ($type === 0010000) || ($type === 0100000);
    if ($hasRealInput) return STDIN;
    $mem = fopen("php://memory", "r+");
    fwrite($mem, $sample);
    rewind($mem);
    return $mem;
}

function solve($in): int {
    // 첫 줄: N (나무 수), M (필요 길이)
    [$N, $M] = array_map('intval', explode(" ", trim(fgets($in))));
    // 둘째 줄: 각 나무의 높이
    $trees = array_map('intval', explode(" ", trim(fgets($in))));

    // 이분 탐색 범위 설정
    $left  = 0;             // 절단기 높이 최소 0
    $right = max($trees);   // 최댓값은 가장 높은 나무 높이
    $answer = 0;            // 지금까지 찾은 유효 답

    while ($left <= $right) {
        $mid = intdiv($left + $right, 2);  // 현재 시도할 절단 높이 H = mid

        // H=mid 로 자를 때 얻는 총량 계산
        // (각 나무 t 에 대해, t > mid 면 t - mid 만큼 얻음; 아니면 0)
        $collected = 0;
        foreach ($trees as $t) {
            if ($t > $mid) $collected += $t - $mid;
        }

        if ($collected >= $M) {
            // 💡 충분히 얻었다 → 더 높게 잘라도 될지 (=답이 더 클 수 있을지) 확인
            $answer = $mid;    // 일단 저장
            $left = $mid + 1;  // 오른쪽 절반으로
        } else {
            // 부족하다 → H 를 낮춰서 더 많이 자르자
            $right = $mid - 1; // 왼쪽 절반으로
        }
    }
    return $answer;
}

// 실행
$in = open_stdin($SAMPLE);
$result = solve($in);
echo $result . "\n";  // 예상 출력: 15

// ─────────────────────────────────────────────────────────────
// ✅ 자기 검증
// ─────────────────────────────────────────────────────────────
// 여러 샘플을 함수 호출로 검증 (memory 스트림을 직접 만들어 주입)
function runWithInput(string $input): int {
    $mem = fopen("php://memory", "r+");
    fwrite($mem, $input);
    rewind($mem);
    return solve($mem);
}

assert(runWithInput("4 7\n20 15 10 17\n") === 15,   "샘플 1");
assert(runWithInput("5 20\n4 42 40 26 46\n") === 36, "샘플 2 (백준 공식)");

echo "\n🎉 모든 예제와 검증을 통과했습니다!\n";

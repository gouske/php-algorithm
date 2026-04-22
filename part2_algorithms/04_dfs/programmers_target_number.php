<?php
/**
 * 🧩 프로그래머스 — 타겟 넘버  (Lv.2)  ★★☆
 *
 * 문제 링크: https://school.programmers.co.kr/learn/courses/30/lessons/43165
 *
 * 문제 요지
 *   - 음이 아닌 정수 배열 numbers 와 target 이 주어진다.
 *   - 각 숫자 앞에 + 또는 - 를 붙여 합을 target 으로 만드는 방법의 수를 반환하라.
 *
 * 핵심 아이디어
 *   - 각 숫자마다 "+ 붙이기 / - 붙이기" 의 두 분기를 DFS 로 탐색 (백트래킹).
 *   - 모든 숫자를 결정(idx == n) 했을 때 현재 합이 target 이면 +1.
 *
 * 실행 방법
 *   php part2_algorithms/04_dfs/programmers_target_number.php
 */

ini_set('zend.assertions', '1');
ini_set('assert.exception', '1');

/**
 * @param int[] $numbers
 * @param int   $target
 * @return int  방법의 수
 */
function solution(array $numbers, int $target): int {
    $n = count($numbers);
    $count = 0;

    // 재귀 클로저: 자기 자신을 부르기 위해 use (&$dfs) 로 참조 캡처
    $dfs = function(int $idx, int $sum) use (&$dfs, $numbers, $target, &$count, $n): void {
        if ($idx === $n) {
            // 모든 숫자 결정 완료
            if ($sum === $target) $count++;
            return;
        }

        // 분기 1: 현재 숫자를 + 로 붙이기
        $dfs($idx + 1, $sum + $numbers[$idx]);
        // 분기 2: 현재 숫자를 - 로 붙이기
        $dfs($idx + 1, $sum - $numbers[$idx]);
    };

    $dfs(0, 0);
    return $count;
}

echo solution([1, 1, 1, 1, 1], 3), "\n";  // 예상: 5
echo solution([4, 1, 2, 1], 4), "\n";      // 예상: 2

// ─────────────────────────────────────────────────────────────
// ✅ 자기 검증
// ─────────────────────────────────────────────────────────────
assert(solution([1, 1, 1, 1, 1], 3) === 5,           "공식 샘플 1");
assert(solution([4, 1, 2, 1], 4) === 2,               "공식 샘플 2");
assert(solution([1], 1) === 1,                         "단일 숫자 +");
assert(solution([1], -1) === 1,                        "단일 숫자 -");
assert(solution([1], 2) === 0,                         "도달 불가");

echo "\n🎉 모든 예제와 검증을 통과했습니다!\n";

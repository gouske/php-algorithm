<?php
/**
 * 🧩 프로그래머스 — 입국심사  (Lv.3)  ★★★
 *
 * 문제 링크: https://school.programmers.co.kr/learn/courses/30/lessons/43238
 *
 * 문제 요지
 *   - 심사관 N 명, 각자 심사 시간 times[i] (분).
 *   - n 명이 모두 심사 받을 때 걸리는 **최소 시간** 을 구하라.
 *
 * 핵심 아이디어
 *   - 시간 mid (분) 동안 i 번 심사관은 intdiv(mid, times[i]) 명 처리 가능.
 *   - mid 가 클수록 처리 가능한 총 인원은 단조 증가 → 파라메트릭 서치.
 *   - "n 명 이상 처리 가능한 최소 mid" 를 찾는다.
 *
 * 탐색 범위
 *   - 하한: 1 (분)
 *   - 상한: min(times) * n  (가장 빠른 심사관 혼자 n 명 처리하는 시간)
 *
 * 실행 방법
 *   php part2_algorithms/01_binary_search/programmers_immigration.php
 */

ini_set('zend.assertions', '1');
ini_set('assert.exception', '1');

/**
 * 프로그래머스 공식 시그니처와 동일하게 작성.
 * @param int   $n      심사 받아야 할 사람 수
 * @param int[] $times  각 심사관의 심사 시간(분)
 * @return int          전체 심사의 최소 소요 시간
 */
function solution(int $n, array $times): int {
    $left  = 1;
    $right = min($times) * $n;   // 가장 빠른 심사관이 n명 전부 처리하는 데 걸리는 시간
    $answer = $right;            // 일단 최악을 기본값으로 잡아 둠

    while ($left <= $right) {
        $mid = intdiv($left + $right, 2); // 현재 시도할 총 소요 시간

        // mid 분 동안 모든 심사관이 함께 처리 가능한 인원 합산
        // (PHP_INT_MAX 근처에서 합산이 오버플로 가능하므로 조기 종료를 써도 좋음)
        $total = 0;
        foreach ($times as $t) {
            $total += intdiv($mid, $t);
            if ($total >= $n) break; // 조기 종료 (성능 최적화)
        }

        if ($total >= $n) {
            // 💡 n 명 이상 처리 가능 → 더 짧은 시간도 가능한지 확인 (최솟값 찾기)
            $answer = $mid;
            $right = $mid - 1;
        } else {
            // 시간 부족 → 늘려야 함
            $left = $mid + 1;
        }
    }
    return $answer;
}

// 실행 예시
echo solution(6, [7, 10]), "\n"; // 예상: 28 (프로그래머스 공식 샘플)

// ─────────────────────────────────────────────────────────────
// ✅ 자기 검증
// ─────────────────────────────────────────────────────────────
assert(solution(6, [7, 10]) === 28,         "공식 샘플 1");
assert(solution(1, [1]) === 1,              "최소 케이스");
assert(solution(10, [1]) === 10,            "단일 심사관");
// 100명, 5분/10분 심사관 → mid=335 에서 67+33=100명 첫 달성
assert(solution(100, [5, 10]) === 335,       "많은 인원");

echo "\n🎉 모든 예제와 검증을 통과했습니다!\n";

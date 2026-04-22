<?php
/**
 * 🧩 프로그래머스 — 가장 큰 수  (Lv.2)  ★★☆
 *
 * 문제 링크: https://school.programmers.co.kr/learn/courses/30/lessons/42746
 *
 * 문제 요지
 *   - 0 또는 양의 정수로 이루어진 배열 numbers 가 주어진다.
 *   - 이 수들을 이어 붙여 만들 수 있는 **가장 큰 수** 를 문자열로 반환하라.
 *
 * 핵심 아이디어
 *   - "a, b 를 어떤 순서로 이어붙여야 더 큰가?" 를 비교하는 커스텀 정렬.
 *   - 문자열로 변환한 뒤, `(b.a) vs (a.b)` 를 비교해 큰 쪽을 앞에 둔다.
 *     (예: "3" 과 "30" 중 → "330" > "303" 이므로 "3" 이 앞)
 *
 * 주의점
 *   - 모든 값이 0 인 경우 (예: [0,0,0]) 결과가 "000" 이 되지 않고 "0" 이어야 한다.
 *     → 정렬 후 첫 원소가 "0" 이면 곧바로 "0" 을 반환.
 *
 * 실행 방법
 *   php part2_algorithms/02_sorting/programmers_largest_number.php
 */

ini_set('zend.assertions', '1');
ini_set('assert.exception', '1');

/**
 * @param int[] $numbers
 * @return string
 */
function solution(array $numbers): string {
    // 1) 정수 → 문자열 (strcmp 로 "문자열 이어 붙이기" 비교를 쓰기 위함)
    $nums = array_map('strval', $numbers);

    // 2) 커스텀 정렬:
    //    "ba" 와 "ab" 를 문자열 비교했을 때 "ba" 가 크면 → b 를 앞으로.
    //    usort 콜백은 "양수 = a 가 뒤로 가야 함" 을 의미하므로,
    //    strcmp($b.$a, $a.$b) > 0 이면 b 가 앞. 이 결과를 그대로 돌려주면 됨.
    usort($nums, fn($a, $b) => strcmp($b . $a, $a . $b));

    // 3) 모두 0 이면 "000..." 대신 "0" 하나만 반환 (정렬 후 첫 원소 확인)
    if ($nums[0] === "0") return "0";

    // 4) 이어붙여 반환
    return implode("", $nums);
}

echo solution([6, 10, 2]), "\n";                 // 예상: 6210
echo solution([3, 30, 34, 5, 9]), "\n";           // 예상: 9534330
echo solution([0, 0, 0]), "\n";                   // 예상: 0

// ─────────────────────────────────────────────────────────────
// ✅ 자기 검증
// ─────────────────────────────────────────────────────────────
assert(solution([6, 10, 2]) === "6210",                   "샘플 1");
assert(solution([3, 30, 34, 5, 9]) === "9534330",          "샘플 2");
assert(solution([0, 0, 0]) === "0",                        "모두 0 케이스");
assert(solution([12, 121]) === "12121",                    "접두사 관계: 12 앞");
assert(solution([0]) === "0",                              "단일 0");

echo "\n🎉 모든 예제와 검증을 통과했습니다!\n";

<?php
/**
 * 🧩 백준 1644 — 소수의 연속합  ★★☆
 *
 * 문제 링크: https://www.acmicpc.net/problem/1644
 *
 * 문제 요지
 *   - 자연수 N 이 주어진다. 연속된 소수들의 합으로 N 을 표현하는 경우의 수를 구하라.
 *     예: 53 = 5+7+11+13+17 (한 가지) → 1
 *         41 = 2+3+5+7+11+13 = 11+13+17 = 41 → 3
 *
 * 핵심 아이디어
 *   1) 에라토스테네스의 체로 N 이하 소수를 모두 구한다.
 *   2) 소수 배열에 투 포인터를 적용해 연속 합이 N 인 경우의 수를 센다.
 *
 * 실행 방법
 *   php part2_algorithms/08_two_pointer/boj_1644_consecutive_primes.php
 */

ini_set('zend.assertions', '1');
ini_set('assert.exception', '1');

// 🧩 공식 샘플들
//   20 → 1  (3+5+7 혹은 2+3+5+7? → 답은 1: [3,5,7+5 확인])
//   41 → 3
//   53 → 2  (실제 53 = 53 한 개, 또는 5+7+11+13+17 → 2)
//   ※ 정확한 답은 문제 공식 확인 필요

/**
 * 에라토스테네스의 체: [2..n] 안의 모든 소수를 배열로 반환.
 *
 * 시간 복잡도: O(n log log n)
 */
function sieveOfEratosthenes(int $n): array {
    if ($n < 2) return [];
    $isPrime = array_fill(0, $n + 1, true);
    $isPrime[0] = $isPrime[1] = false;

    for ($i = 2; $i * $i <= $n; $i++) {     // √n 까지만 훑어도 충분
        if (!$isPrime[$i]) continue;
        // i 의 배수는 전부 소수가 아님. i² 부터 시작해도 됨 (i*2, i*3, ... 는 이미 걸러짐)
        for ($j = $i * $i; $j <= $n; $j += $i) {
            $isPrime[$j] = false;
        }
    }

    // 소수만 꺼내 새 배열로 구성
    $primes = [];
    for ($i = 2; $i <= $n; $i++) {
        if ($isPrime[$i]) $primes[] = $i;
    }
    return $primes;
}

function solve(int $N): int {
    if ($N < 2) return 0;

    $primes = sieveOfEratosthenes($N);
    $n = count($primes);
    $count = 0;
    $sum   = 0;
    $left  = 0;

    for ($right = 0; $right < $n; $right++) {
        $sum += $primes[$right];
        while ($sum > $N && $left <= $right) {
            $sum -= $primes[$left++];
        }
        if ($sum === $N) $count++;
    }
    return $count;
}

echo solve(20), "\n"; // 예상: 0  (20 은 연속 소수 합으로 표현 불가)
echo solve(41), "\n"; // 예상: 3  (2+3+5+7+11+13 = 11+13+17 = 41)
echo solve(53), "\n"; // 예상: 2  (5+7+11+13+17 = 53 자체)
echo solve(3),  "\n"; // 예상: 1  (3 자체가 소수)
echo solve(1),  "\n"; // 예상: 0

// ─────────────────────────────────────────────────────────────
// ✅ 자기 검증
// ─────────────────────────────────────────────────────────────
assert(solve(20) === 0,  "20 은 연속 소수 합 불가");
assert(solve(41) === 3,  "41 의 분해 3가지");
assert(solve(53) === 2,  "53 자체 + 5+7+11+13+17");
assert(solve(1) === 0,   "1 은 불가능");
assert(solve(2) === 1,   "2 자체가 소수");

echo "\n🎉 모든 예제와 검증을 통과했습니다!\n";

<?php
/**
 * 🧩 07. 0/1 배낭 문제 (Knapsack) — 개념 파일
 *
 * 배우는 내용
 *   - "각 물건을 넣거나 안 넣거나" 의 0/1 배낭 DP
 *   - 1D DP 테이블로 공간 절약 (O(W))
 *   - **"왜 용량을 역순으로" 훑어야 하는지** 이유
 *   - 무제한 배낭(Unbounded) 과의 차이
 *
 * 0/1 배낭 문제
 *   - 물건 N 개: (무게 w_i, 가치 v_i)
 *   - 배낭 용량 W. 총 무게 ≤ W 조건을 만족하면서 **총 가치를 최대화**.
 *   - 각 물건은 0개 또는 1개만 담을 수 있다.
 *
 * 실행 방법
 *   php part2_algorithms/07_knapsack/concept.php
 */

ini_set('zend.assertions', '1');
ini_set('assert.exception', '1');

// 🧩 개념 1: 1D DP + 역순 반복
// ─────────────────────────────────────────────────────────────
//
// 상태 정의: dp[w] = "용량 w 로 얻을 수 있는 최대 가치"
// 점화식  : 물건 i 를 새로 고려할 때
//            dp[w] = max(dp[w], dp[w - weights[i]] + values[i])
//          단, w >= weights[i] 일 때만.
//
// 🔥 왜 역순(W → weights[i]) 으로 내려가야 하나?
//   - 정방향(weights[i] → W) 으로 하면 dp[w - weights[i]] 가 이번 반복에서 이미 갱신되어
//     같은 물건을 여러 번 담은 결과가 될 수 있음. (= 무제한 배낭이 됨)
//   - 역순으로 하면 dp[w - weights[i]] 는 "이번 물건을 아직 반영하지 않은 값" 이 보장됨.
//   - 이 순서 규칙이 0/1 배낭의 핵심.

function knapsack01(array $weights, array $values, int $capacity): int {
    $n = count($weights);
    $dp = array_fill(0, $capacity + 1, 0);

    for ($i = 0; $i < $n; $i++) {
        // 💡 반드시 역순 반복
        for ($w = $capacity; $w >= $weights[$i]; $w--) {
            $dp[$w] = max(
                $dp[$w],                               // i 를 담지 않음
                $dp[$w - $weights[$i]] + $values[$i]   // i 를 담음
            );
        }
    }
    return $dp[$capacity];
}

$w = [2, 3, 4, 5];
$v = [3, 4, 5, 6];
$W = 5;
echo "용량 $W 최대 가치: ", knapsack01($w, $v, $W), "\n";
// 예상: 7  (2kg 3원 + 3kg 4원 = 5kg 7원 — 최적)

// 🧩 개념 2: 2D 버전 (이해하기 쉬운 표 형태)
// ─────────────────────────────────────────────────────────────
// dp[i][w] = "첫 i 개 물건만 고려했을 때, 용량 w 의 최대 가치"
// 점화식:
//   물건 i-1 (0-indexed) 을 넣을 수 있으면:
//     dp[i][w] = max(dp[i-1][w], dp[i-1][w - weights[i-1]] + values[i-1])
//   아니면:
//     dp[i][w] = dp[i-1][w]
//
// 장점: 추적(복원) 가능. 단점: 메모리 O(N × W).

function knapsack01_2D(array $weights, array $values, int $capacity): int {
    $n = count($weights);
    $dp = array_fill(0, $n + 1, array_fill(0, $capacity + 1, 0));

    for ($i = 1; $i <= $n; $i++) {
        for ($w = 0; $w <= $capacity; $w++) {
            $dp[$i][$w] = $dp[$i-1][$w];   // 기본: 이 물건을 안 담음
            if ($weights[$i-1] <= $w) {
                $dp[$i][$w] = max(
                    $dp[$i][$w],
                    $dp[$i-1][$w - $weights[$i-1]] + $values[$i-1]
                );
            }
        }
    }
    return $dp[$n][$capacity];
}

echo "2D 버전 결과: ", knapsack01_2D($w, $v, $W), "\n"; // 예상: 7 (동일)

// 🧩 개념 3: 무제한 배낭(Unbounded) — 정방향 반복
// ─────────────────────────────────────────────────────────────
// 각 물건을 "무제한" 담을 수 있을 때는 **정방향** 으로 훑으면 됩니다.
// 이유: dp[w - weights[i]] 가 이번 단계에서 이미 "물건 i 를 담은 후" 값으로 갱신됐을 수 있어
//       자연스럽게 여러 번 담은 효과가 남.

function knapsackUnbounded(array $weights, array $values, int $capacity): int {
    $dp = array_fill(0, $capacity + 1, 0);
    $n = count($weights);
    for ($i = 0; $i < $n; $i++) {
        for ($w = $weights[$i]; $w <= $capacity; $w++) { // 정방향!
            $dp[$w] = max($dp[$w], $dp[$w - $weights[$i]] + $values[$i]);
        }
    }
    return $dp[$capacity];
}

echo "무제한 배낭 결과: ", knapsackUnbounded([2, 3], [3, 4], 6), "\n";
// 예상: 9 (2kg 짜리 3개 = 6kg 9원)

// ─────────────────────────────────────────────────────────────
// ✅ 자기 검증
// ─────────────────────────────────────────────────────────────
assert(knapsack01([2,3,4,5], [3,4,5,6], 5) === 7,      "0/1 샘플");
assert(knapsack01_2D([2,3,4,5], [3,4,5,6], 5) === 7,    "0/1 2D");
assert(knapsackUnbounded([2,3], [3,4], 6) === 9,        "무제한 배낭");

// 용량 0 / 물건 없음 케이스
assert(knapsack01([2], [5], 0) === 0,                   "용량 0");
assert(knapsack01([], [], 10) === 0,                    "물건 없음");

echo "\n🎉 모든 예제와 검증을 통과했습니다!\n";

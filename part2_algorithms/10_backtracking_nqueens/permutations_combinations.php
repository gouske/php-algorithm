<?php
/**
 * 🧩 순열 / 조합 직접 생성  ★★☆
 *
 * 배우는 내용
 *   - 순열 nPr  : 서로 다른 N 개에서 R 개를 "순서 있게" 뽑기
 *   - 조합 nCr  : 서로 다른 N 개에서 R 개를 "순서 없이" 뽑기
 *   - 백트래킹 기본 뼈대: "선택 → 재귀 → 선택 취소"
 *
 * 왜 직접 구현?
 *   - PHP 표준에는 순열/조합 생성 함수가 없습니다.
 *   - 코딩테스트에서 매우 자주 등장하므로 손으로 쓸 수 있어야 합니다.
 *
 * 실행 방법
 *   php part2_algorithms/10_backtracking_nqueens/permutations_combinations.php
 */

ini_set('zend.assertions', '1');
ini_set('assert.exception', '1');

// 🧩 순열 nPr — "쓴 적 없는 숫자만" 선택
// ─────────────────────────────────────────────────────────────
// 뼈대:
//   - used[i] 로 "i 를 이미 썼는가?" 추적
//   - 깊이 R 에 도달하면 현재 배열을 결과에 복사

/**
 * 1..N 에서 R 개를 뽑는 순열 전체를 반환.
 * 결과 예 (N=3, R=2): [[1,2],[1,3],[2,1],[2,3],[3,1],[3,2]]
 */
function permutations(int $N, int $R): array {
    $result = [];
    $used = [];
    $arr = [];

    $bt = function() use (&$bt, $N, $R, &$result, &$used, &$arr): void {
        if (count($arr) === $R) {
            $result[] = $arr;
            return;
        }
        for ($i = 1; $i <= $N; $i++) {
            if (isset($used[$i])) continue;   // 이미 사용한 숫자는 스킵
            $used[$i] = true;
            $arr[] = $i;

            $bt();

            // 백트래킹: 이전 상태로 복구
            array_pop($arr);
            unset($used[$i]);
        }
    };

    $bt();
    return $result;
}

print_r(permutations(3, 2));
// 예상: [[1,2],[1,3],[2,1],[2,3],[3,1],[3,2]]

// 🧩 조합 nCr — "항상 더 큰 숫자만" 다음 선택
// ─────────────────────────────────────────────────────────────
// 순열과의 차이:
//   - 선택 시작값 `start` 를 함께 넘겨, **항상 start 이상** 만 고름.
//   - 결과적으로 "오름차순" 수열이 되고, 중복이 자연스럽게 제거됨.

/**
 * 1..N 에서 R 개를 뽑는 조합 전체를 반환 (오름차순 표현).
 * 결과 예 (N=4, R=2): [[1,2],[1,3],[1,4],[2,3],[2,4],[3,4]]
 */
function combinations(int $N, int $R): array {
    $result = [];
    $arr = [];

    $bt = function(int $start) use (&$bt, $N, $R, &$result, &$arr): void {
        if (count($arr) === $R) {
            $result[] = $arr;
            return;
        }
        // start 부터 시작 → 이미 고른 수보다 큰 수만 고르게 됨
        for ($i = $start; $i <= $N; $i++) {
            $arr[] = $i;
            $bt($i + 1);      // 다음은 i+1 부터
            array_pop($arr);
        }
    };

    $bt(1);
    return $result;
}

print_r(combinations(4, 2));
// 예상: [[1,2],[1,3],[1,4],[2,3],[2,4],[3,4]]

// 🧩 보너스: 중복 순열 (숫자 재사용 허용)
// ─────────────────────────────────────────────────────────────

function permutationsWithRepetition(int $N, int $R): array {
    $result = [];
    $arr = [];
    $bt = function() use (&$bt, $N, $R, &$result, &$arr): void {
        if (count($arr) === $R) { $result[] = $arr; return; }
        for ($i = 1; $i <= $N; $i++) {
            $arr[] = $i;
            $bt();
            array_pop($arr);
        }
    };
    $bt();
    return $result;
}
echo "N=2, R=2 중복 순열 수: ", count(permutationsWithRepetition(2, 2)), "\n";
// 예상: 4 (11, 12, 21, 22)

// ─────────────────────────────────────────────────────────────
// ✅ 자기 검증
// ─────────────────────────────────────────────────────────────
$p = permutations(3, 2);
assert(count($p) === 6,                  "P(3,2) = 6");
assert($p[0] === [1, 2],                 "첫 번째");
assert($p[5] === [3, 2],                 "마지막");

$c = combinations(4, 2);
assert(count($c) === 6,                  "C(4,2) = 6");
assert($c[0] === [1, 2],                 "첫 번째");
assert($c[5] === [3, 4],                 "마지막");

// 경계: R=0 이면 빈 배열 하나
assert(permutations(3, 0) === [[]],       "R=0 순열");
assert(combinations(3, 0) === [[]],       "R=0 조합");

echo "\n🎉 모든 예제와 검증을 통과했습니다!\n";

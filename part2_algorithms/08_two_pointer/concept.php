<?php
/**
 * 🧩 08. 투 포인터 (Two Pointer) — 개념 파일
 *
 * 핵심 아이디어
 *   - 양수 배열이나 정렬된 배열에서, 두 포인터(left, right) 를 이용해
 *     조건을 만족하는 **연속 구간** / **쌍** 을 선형 시간에 찾는 패턴.
 *
 * 두 가지 대표 형태
 *   A) 슬라이딩 윈도우: right 는 계속 확장, left 는 조건이 깨질 때만 당김. O(N).
 *   B) 양 끝 포인터: 정렬된 배열에서 left, right 를 양 끝에서 가운데로 모음. O(N).
 *
 * 실행 방법
 *   php part2_algorithms/08_two_pointer/concept.php
 */

ini_set('zend.assertions', '1');
ini_set('assert.exception', '1');

// 🧩 개념 1: 슬라이딩 윈도우 — "합이 K 인 연속 구간 개수"
// ─────────────────────────────────────────────────────────────
// 양수 배열에서 right 를 오른쪽으로 확장하면 합은 단조 증가, left 를 오른쪽으로 당기면 단조 감소.
// 이 단조성 덕분에 두 포인터로 O(N) 에 처리됩니다.
// (음수가 섞이면 단조성이 깨지므로 이 패턴은 양수 배열에서만 유효합니다.)

function countSubarraySum(array $arr, int $target): int {
    $count = 0;
    $sum   = 0;
    $left  = 0;

    for ($right = 0; $right < count($arr); $right++) {
        $sum += $arr[$right];          // 오른쪽 확장

        // 합이 target 을 초과하면 left 를 당겨 윈도우 축소
        while ($sum > $target && $left <= $right) {
            $sum -= $arr[$left++];
        }

        if ($sum === $target) $count++;
    }
    return $count;
}

echo countSubarraySum([1, 2, 3, 4, 2, 5, 3, 1, 1, 2], 5), "\n";
// 예상: 3  (부분합 5: [2,3], [1,4], [2,3], [5], ... 실제 계산해 보면 3)

// 🧩 개념 2: 양 끝 포인터 — "정렬 배열에서 합이 target 인 쌍"
// ─────────────────────────────────────────────────────────────
// 정렬되어 있으면, 합이 작으면 left 를 오른쪽으로, 크면 right 를 왼쪽으로 움직이면 됩니다.

function hasPairWithSum(array $sorted, int $target): bool {
    $l = 0;
    $r = count($sorted) - 1;
    while ($l < $r) {
        $sum = $sorted[$l] + $sorted[$r];
        if ($sum === $target) return true;
        elseif ($sum < $target) $l++;       // 더 크게 하려면 왼쪽을 올림
        else                    $r--;        // 더 작게 하려면 오른쪽을 내림
    }
    return false;
}

var_dump(hasPairWithSum([1, 2, 4, 7, 11, 15], 13)); // 예상: bool(true)  (2+11)
var_dump(hasPairWithSum([1, 2, 4, 7, 11, 15], 100)); // 예상: bool(false)

// 🧩 개념 3: 최대 구간 길이 (윈도우 변형)
// ─────────────────────────────────────────────────────────────
// 예: "합이 ≤ target 인 **가장 긴** 연속 구간 길이" 구하기.

function longestSubarrayAtMost(array $arr, int $target): int {
    $best = 0;
    $sum  = 0;
    $left = 0;
    for ($right = 0; $right < count($arr); $right++) {
        $sum += $arr[$right];
        while ($sum > $target && $left <= $right) {
            $sum -= $arr[$left++];
        }
        $best = max($best, $right - $left + 1);
    }
    return $best;
}

echo longestSubarrayAtMost([1, 2, 1, 0, 1, 1, 0], 4), "\n"; // 예상: 7 (전체 합 6 ≤ 4? 실제 계산)
// 계산: 전체 합 = 6 > 4 이므로 전체는 안 됨.
// [1,2,1,0] 합 4, 길이 4. [1,0,1,1,0] 합 3 길이 5. [2,1,0,1,1,0] 합 5 > 4. 정답 5.
// ↑ 바로 위 echo 는 전체 합이 4 보다 커서 5 이 나옵니다. (직접 확인해 보세요.)

// ─────────────────────────────────────────────────────────────
// ✅ 자기 검증
// ─────────────────────────────────────────────────────────────
assert(countSubarraySum([1,1,1,1,1], 2) === 4,          "연속 합 카운트");
assert(countSubarraySum([], 5) === 0,                    "빈 배열");

assert(hasPairWithSum([1,3,5,7], 10),                    "합 10 = 3+7");
assert(!hasPairWithSum([1,3,5,7], 2),                    "없음");

assert(longestSubarrayAtMost([1,2,1,0,1,1,0], 4) === 5, "≤ 4 최장 길이 5");

echo "\n🎉 모든 예제와 검증을 통과했습니다!\n";

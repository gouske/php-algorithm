<?php
/**
 * 🧩 06. LIS (Longest Increasing Subsequence) — 개념 파일
 *
 * LIS = "배열에서 원소의 순서를 유지한 채, 고르기만 해서 만들 수 있는
 *        **가장 긴 증가 부분 수열**"
 *   예: [10, 9, 2, 5, 3, 7, 101, 18] 의 LIS 길이는 4 ([2,3,7,18] 또는 [2,5,7,18] 등)
 *
 * 배우는 내용
 *   1) O(N²) DP 방식  — 이해하기 쉬움
 *   2) O(N log N) 이분 탐색 방식 — 빠름 (코딩테스트 표준)
 *   3) parent 배열로 실제 LIS **수열 자체** 를 복원하기
 *
 * 실행 방법
 *   php part2_algorithms/06_lis/concept.php
 */

ini_set('zend.assertions', '1');
ini_set('assert.exception', '1');

// 🧩 개념 1: O(N²) DP — dp[i] = "A[i] 로 끝나는 LIS 의 길이"
// ─────────────────────────────────────────────────────────────
// 점화식:
//   dp[i] = 1 + max(dp[j])  단, j < i 이고 A[j] < A[i]
//   (그런 j 가 없으면 dp[i] = 1, 즉 자기 자신만으로 길이 1)
// 최종 답: max(dp)

function lisN2(array $A): int {
    $n = count($A);
    if ($n === 0) return 0;

    $dp = array_fill(0, $n, 1);

    for ($i = 0; $i < $n; $i++) {
        for ($j = 0; $j < $i; $j++) {
            // A[j] < A[i] 이면 A[j] 뒤에 A[i] 를 붙일 수 있음
            if ($A[$j] < $A[$i]) {
                $dp[$i] = max($dp[$i], $dp[$j] + 1);
            }
        }
    }
    return max($dp);
}

echo "LIS N²  : ", lisN2([10, 20, 10, 30, 20, 50]), "\n"; // 예상: 4

// 🧩 개념 2: O(N log N) 이분 탐색 — tails 배열 활용
// ─────────────────────────────────────────────────────────────
//
// 관점을 바꿉니다:
//   tails[k] = "길이 k+1 인 증가 부분 수열의 **마지막 값의 최솟값**"
//
// 과정:
//   - 각 원소 x 에 대해 "tails 에서 x 가 들어갈 위치" 를 이분 탐색 (lower_bound)
//   - 그 자리의 값을 x 로 덮어쓰거나, 끝에 append
//   - 배열 tails 의 길이가 곧 LIS 길이
//
// ⚠️ 주의: tails 는 "LIS 길이는 맞지만 실제 수열은 아님" 에 유의. 수열 복원은 따로.

function lisNLogN(array $A): int {
    $tails = [];

    foreach ($A as $x) {
        // lower_bound: x 이상인 첫 위치
        $lo = 0; $hi = count($tails);
        while ($lo < $hi) {
            $mid = intdiv($lo + $hi, 2);
            if ($tails[$mid] < $x) $lo = $mid + 1; // tails[mid] 가 x 보다 작으면 오른쪽 탐색
            else                   $hi = $mid;
        }
        $tails[$lo] = $x;  // 존재하는 자리면 덮어쓰기, 끝이면 append (PHP 배열은 허용)
    }
    return count($tails);
}

echo "LIS NlogN: ", lisNLogN([10, 20, 10, 30, 20, 50]), "\n"; // 예상: 4

// 🧩 개념 3: 수열 복원 — parent 배열
// ─────────────────────────────────────────────────────────────
// O(N²) DP 에서 "갱신이 일어난 순간의 j" 를 parent[i] 에 저장해 두면,
// 마지막으로 dp 가 최댓값인 인덱스부터 parent 를 거슬러 올라가며 수열을 복원할 수 있습니다.

function lisRestore(array $A): array {
    $n = count($A);
    if ($n === 0) return [];
    $dp = array_fill(0, $n, 1);
    $parent = array_fill(0, $n, -1); // A[i] 이전에 오는 원소의 인덱스 (없으면 -1)

    for ($i = 0; $i < $n; $i++) {
        for ($j = 0; $j < $i; $j++) {
            if ($A[$j] < $A[$i] && $dp[$j] + 1 > $dp[$i]) {
                $dp[$i] = $dp[$j] + 1;
                $parent[$i] = $j;
            }
        }
    }

    // dp 최댓값의 인덱스 = LIS 의 "마지막 원소" 인덱스
    $maxLen = max($dp);
    $idx = array_search($maxLen, $dp, true);

    // parent 를 거슬러 올라가며 수열 구성 (역순이므로 나중에 뒤집기)
    $seq = [];
    while ($idx !== -1) {
        $seq[] = $A[$idx];
        $idx = $parent[$idx];
    }
    return array_reverse($seq);
}

print_r(lisRestore([10, 20, 10, 30, 20, 50]));
// 예상: [10, 20, 30, 50] (한 가지 가능한 LIS)

// ─────────────────────────────────────────────────────────────
// ✅ 자기 검증
// ─────────────────────────────────────────────────────────────
assert(lisN2([]) === 0,                                    "빈 배열");
assert(lisN2([5]) === 1,                                   "단일 원소");
assert(lisN2([10, 20, 10, 30, 20, 50]) === 4,               "샘플");
assert(lisN2([5, 4, 3, 2, 1]) === 1,                        "역순: 길이 1");
assert(lisN2([1, 2, 3, 4, 5]) === 5,                        "오름차순: 전체가 LIS");

assert(lisNLogN([10, 20, 10, 30, 20, 50]) === 4,            "NlogN 동일 결과");
assert(lisNLogN([5, 4, 3, 2, 1]) === 1,                     "역순 NlogN");

$seq = lisRestore([10, 20, 10, 30, 20, 50]);
assert(count($seq) === 4,                                   "복원 길이");
// 복원된 수열이 실제로 증가하는지 확인
for ($i = 1; $i < count($seq); $i++) {
    assert($seq[$i] > $seq[$i-1],                           "증가성 확인");
}

echo "\n🎉 모든 예제와 검증을 통과했습니다!\n";

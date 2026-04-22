<?php
/**
 * 🧩 09. 병합 정렬 (Merge Sort) — 개념 파일
 *
 * 배우는 내용
 *   - 분할 정복(divide & conquer) 의 대표 예
 *   - 재귀로 절반씩 나눈 뒤, 정렬된 두 배열을 "병합(merge)" 해서 전체를 정렬
 *   - 안정 정렬(stable sort): 같은 값의 상대 순서가 유지됨
 *   - "역전쌍(inversion) 세기" 응용: 병합 단계에서 자연스럽게 셀 수 있음
 *
 * 시간/공간 복잡도: O(N log N) / O(N)
 *
 * 실행 방법
 *   php part2_algorithms/09_merge_sort/concept.php
 */

ini_set('zend.assertions', '1');
ini_set('assert.exception', '1');

// 🧩 개념 1: 기본 병합 정렬
// ─────────────────────────────────────────────────────────────

function mergeSort(array $arr): array {
    $n = count($arr);
    if ($n <= 1) return $arr;        // 원소 1개 이하면 이미 정렬됨 (재귀 종료)

    $mid = intdiv($n, 2);
    $left  = mergeSort(array_slice($arr, 0, $mid));
    $right = mergeSort(array_slice($arr, $mid));
    return merge($left, $right);
}

/** 정렬된 두 배열을 합쳐 새 정렬 배열을 돌려준다. */
function merge(array $L, array $R): array {
    $result = [];
    $i = $j = 0;
    $nL = count($L); $nR = count($R);

    while ($i < $nL && $j < $nR) {
        if ($L[$i] <= $R[$j]) $result[] = $L[$i++];   // 안정성을 위해 "같으면 왼쪽 먼저"
        else                   $result[] = $R[$j++];
    }
    // 남은 원소 이어 붙이기
    while ($i < $nL) $result[] = $L[$i++];
    while ($j < $nR) $result[] = $R[$j++];
    return $result;
}

print_r(mergeSort([3, 1, 4, 1, 5, 9, 2, 6]));
// 예상: [1, 1, 2, 3, 4, 5, 6, 9]

// 🧩 개념 2: 역전쌍 세기 (inversion count)
// ─────────────────────────────────────────────────────────────
// "i < j 인데 A[i] > A[j] 인 쌍" 의 개수 = 버블 정렬이 수행할 swap 횟수.
// 병합 단계에서 "오른쪽 원소가 왼쪽 원소보다 먼저 나온다" 는 건,
// 그 오른쪽 원소가 **왼쪽 남은 모든 원소와 역전쌍** 을 이룬다는 뜻입니다.
// → 왼쪽 남은 원소 수를 한 번에 더해주면 됩니다.

function mergeSortCountInversions(array $arr): array {
    // 반환: [정렬된 배열, 역전쌍 수]
    $n = count($arr);
    if ($n <= 1) return [$arr, 0];

    $mid = intdiv($n, 2);
    [$L, $invL] = mergeSortCountInversions(array_slice($arr, 0, $mid));
    [$R, $invR] = mergeSortCountInversions(array_slice($arr, $mid));

    $result = [];
    $i = $j = 0; $invMerge = 0;
    while ($i < count($L) && $j < count($R)) {
        if ($L[$i] <= $R[$j]) {
            $result[] = $L[$i++];
        } else {
            // R[j] 가 먼저 나온다 → L[i..끝] 원소 모두와 역전쌍!
            $invMerge += count($L) - $i;
            $result[] = $R[$j++];
        }
    }
    while ($i < count($L)) $result[] = $L[$i++];
    while ($j < count($R)) $result[] = $R[$j++];

    return [$result, $invL + $invR + $invMerge];
}

[$sorted, $inv] = mergeSortCountInversions([3, 1, 2]);
echo "역전쌍 수: $inv\n"; // 예상: 2  ((3,1), (3,2))

// ─────────────────────────────────────────────────────────────
// ✅ 자기 검증
// ─────────────────────────────────────────────────────────────
assert(mergeSort([]) === [],                              "빈 배열");
assert(mergeSort([5]) === [5],                            "단일");
assert(mergeSort([3,1,2]) === [1,2,3],                    "일반");
assert(mergeSort([5,4,3,2,1]) === [1,2,3,4,5],            "역순");

[$s, $i1] = mergeSortCountInversions([1,2,3,4,5]);
assert($i1 === 0,                                          "이미 정렬 → 0");
[$s, $i2] = mergeSortCountInversions([5,4,3,2,1]);
assert($i2 === 10,                                         "완전 역순 5개 → C(5,2)=10");
[$s, $i3] = mergeSortCountInversions([3,1,2]);
assert($i3 === 2,                                          "(3,1),(3,2)");

echo "\n🎉 모든 예제와 검증을 통과했습니다!\n";

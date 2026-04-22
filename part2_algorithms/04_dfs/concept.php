<?php
/**
 * 🧩 04. DFS (깊이 우선 탐색) — 개념 파일
 *
 * 배우는 내용
 *   1) "막다른 길까지 갔다가 되돌아오는" 재귀 DFS 구조
 *   2) visited 배열로 사이클 방지
 *   3) 연결 요소(connected components) 개수 / 각 요소 크기 구하기
 *   4) DFS 의 재귀 깊이 한계 (PHP 의 스택 제한)
 *
 * BFS vs DFS
 *   - BFS: 가까운 곳부터 → **최단 거리 / 층별 탐색** 에 강함
 *   - DFS: 깊이 끝까지 → **경로 탐색 / 백트래킹 / 연결 요소 세기** 에 강함
 *
 * 실행 방법
 *   php part2_algorithms/04_dfs/concept.php
 */

ini_set('zend.assertions', '1');
ini_set('assert.exception', '1');

// 🧩 개념 1: 재귀 DFS (그래프)
// ─────────────────────────────────────────────────────────────
//
//   1 - 2 - 5
//   |   |
//   3 - 4
//
// 그래프를 인접 리스트로 표현.

$graph = [
    1 => [2, 3],
    2 => [1, 4, 5],
    3 => [1, 4],
    4 => [2, 3],
    5 => [2],
];

/**
 * 재귀 DFS.
 *
 * 💡 visited 를 참조(&)로 받는 이유:
 *    visited 를 함수 호출마다 복사하면 호출 스택이 깊어질수록 메모리가 터집니다.
 *    참조로 공유해 모든 재귀 단계에서 같은 배열을 수정하게 해야 효율적입니다.
 *
 * ⚠️ PHP 는 기본 재귀 깊이 제한이 있습니다. 수만 노드 이상이면 ini_set 으로 조정하거나
 *    스택(SplStack) 기반 반복 DFS 로 전환하세요.
 */
function dfs(array $graph, int $node, array &$visited, array &$order): void {
    $visited[$node] = true;
    $order[] = $node;

    foreach ($graph[$node] as $next) {
        if (!isset($visited[$next])) {
            dfs($graph, $next, $visited, $order);
        }
    }
}

$visited = [];
$order = [];
dfs($graph, 1, $visited, $order);
print_r($order);
// 예상: [1, 2, 4, 3, 5]  (이웃 순서가 작은 번호 부터이므로 결정적)

// 🧩 개념 2: 반복 DFS (SplStack)
// ─────────────────────────────────────────────────────────────
// 깊이가 매우 크면 재귀 DFS 는 스택 오버플로 위험. 명시적으로 SplStack 을 써서 반복으로 구현.

function dfsIter(array $graph, int $start): array {
    $visited = [];
    $order = [];
    $stack = new SplStack();
    $stack->push($start);

    while (!$stack->isEmpty()) {
        $node = $stack->pop();
        if (isset($visited[$node])) continue;  // 반복 방식에서는 pop 시점에 체크
        $visited[$node] = true;
        $order[] = $node;

        // 이웃을 push (BFS 와 달리 방문 순서가 재귀 DFS 와 약간 달라질 수 있음 —
        // 정확히 동일한 순서를 원하면 이웃을 역순으로 push)
        foreach ($graph[$node] as $next) {
            if (!isset($visited[$next])) $stack->push($next);
        }
    }
    return $order;
}

print_r(dfsIter($graph, 1));
// 예상: [1, 3, 4, 2, 5]  (LIFO 특성으로 재귀와 순서가 다를 수 있음)

// 🧩 개념 3: 연결 요소 세기 + 각 요소 크기
// ─────────────────────────────────────────────────────────────
// 여러 덩어리(component) 로 나뉜 그래프에서 덩어리 개수와 각 덩어리의 크기를 구한다.

$disconnected = [
    1 => [2],
    2 => [1],
    3 => [4, 5],
    4 => [3],
    5 => [3],
    6 => [],           // 외톨이
];

/** @return int[] 연결 요소들의 크기 배열 (오름차순) */
function connectedComponentSizes(array $graph): array {
    $visited = [];
    $sizes = [];

    foreach (array_keys($graph) as $node) {
        if (isset($visited[$node])) continue;

        // 여기서 새 덩어리 발견! DFS 로 크기 측정
        $order = [];
        dfs($graph, $node, $visited, $order);
        $sizes[] = count($order);
    }

    sort($sizes);
    return $sizes;
}

print_r(connectedComponentSizes($disconnected));
// 예상: [1, 2, 3]  (외톨이 1개, 쌍 1개, 삼각형 1개)

// ─────────────────────────────────────────────────────────────
// ✅ 자기 검증
// ─────────────────────────────────────────────────────────────
$g = [1=>[2], 2=>[1,3], 3=>[2]];
$v = []; $o = [];
dfs($g, 1, $v, $o);
assert($o === [1, 2, 3],  "재귀 DFS 순서");

$sizes = connectedComponentSizes($disconnected);
assert($sizes === [1, 2, 3], "연결 요소 크기");

echo "\n🎉 모든 예제와 검증을 통과했습니다!\n";

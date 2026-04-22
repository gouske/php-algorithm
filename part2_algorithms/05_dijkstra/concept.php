<?php
/**
 * 🧩 05. 다익스트라 (Dijkstra) — 개념 파일
 *
 * 배우는 내용
 *   - "음수 가중치가 없는" 가중 그래프에서의 단일 시작점 → 모든 노드 최단 거리
 *   - SplMinHeap 을 우선순위 큐로 사용 (시간 복잡도 O((V+E) log V))
 *   - 인접 리스트 표현: graph[u] = [[v, w], [v2, w2], ...]
 *   - 힙에 낡은 항목이 남아도 되는 이유 ("stale entry" 스킵 패턴)
 *
 * 실행 방법
 *   php part2_algorithms/05_dijkstra/concept.php
 */

ini_set('zend.assertions', '1');
ini_set('assert.exception', '1');

// 🧩 개념 1: 그래프 표현
// ─────────────────────────────────────────────────────────────
//
//       (1)
//     1 ---- 2
//     | 4   /|
//     |    / | 2
//     3 <-   3
//      \ 5  /
//       \  / 1
//        4
//
// 아래 예시는 **단방향** 간선을 가정합니다. 양방향이면 반대쪽도 추가하세요.

$graph = [
    1 => [[2, 1], [3, 4]],           // 1 → 2 (비용 1),  1 → 3 (비용 4)
    2 => [[3, 2], [4, 5]],
    3 => [[4, 1]],
    4 => [],
];

// 🧩 개념 2: 알고리즘 — SplMinHeap 이용
// ─────────────────────────────────────────────────────────────
// 아이디어:
//   1) dist[start] = 0, 나머지는 ∞
//   2) 힙에 [0, start] 를 넣고 시작
//   3) 힙에서 가장 비용 적은 (cost, u) 를 꺼냄
//      - 이미 dist[u] < cost 이면 → 낡은 정보 스킵 (여러 번 들어갈 수 있기 때문)
//      - 그렇지 않으면 u 의 이웃 v 에 대해 "완화(relax)" 시도: dist[v] = min(dist[v], dist[u]+w)
//        값이 줄어들면 힙에 다시 push
//   4) 힙이 빌 때까지 반복
//
// "stale entry" 란?
//   - 힙은 우선순위 변경(decrease-key) 을 바로 지원하지 않아, 대신 "새 값을 또 push" 합니다.
//   - 따라서 같은 노드가 여러 번 꺼내질 수 있는데, 첫 번째(가장 작은) 값이 확정된 최단 거리.
//   - 이후의 더 큰 값은 `if ($dist[$u] < $cost) continue;` 로 무시합니다.

/**
 * 시작점 $start 에서 모든 노드까지의 최단 거리 배열을 반환합니다.
 * 도달 불가 노드는 PHP_INT_MAX.
 */
function dijkstra(array $graph, int $start): array {
    // dist 초기화 (모든 노드 ∞)
    $dist = [];
    foreach (array_keys($graph) as $v) $dist[$v] = PHP_INT_MAX;
    $dist[$start] = 0;

    $heap = new SplMinHeap();
    $heap->insert([0, $start]);            // [비용, 노드] 형식으로 삽입

    while (!$heap->isEmpty()) {
        [$cost, $u] = $heap->extract();

        // 💡 stale entry 스킵: 이미 더 짧게 방문했으면 무시
        if ($dist[$u] < $cost) continue;

        foreach ($graph[$u] as [$v, $w]) {
            $alt = $dist[$u] + $w;          // u 를 거쳐 v 로 가는 거리
            if ($alt < $dist[$v]) {
                $dist[$v] = $alt;            // 완화(relax) 성공
                $heap->insert([$alt, $v]);   // 힙에 새 경로 추가 (낡은 건 남아도 OK)
            }
        }
    }
    return $dist;
}

$dist = dijkstra($graph, 1);
print_r($dist);
// 예상:
//  1 => 0
//  2 => 1  (1→2)
//  3 => 3  (1→2→3)
//  4 => 4  (1→2→3→4)

// 🧩 개념 3: 경로 복원 (prev 배열)
// ─────────────────────────────────────────────────────────────
// dist 만으로는 "어떤 경로" 였는지는 모릅니다. 각 노드를 "갱신한 직전 노드" 를 기록하면
// 도착점에서 역추적할 수 있습니다.

function dijkstraWithPath(array $graph, int $start): array {
    $dist = [];
    $prev = [];
    foreach (array_keys($graph) as $v) {
        $dist[$v] = PHP_INT_MAX;
        $prev[$v] = null;
    }
    $dist[$start] = 0;

    $heap = new SplMinHeap();
    $heap->insert([0, $start]);

    while (!$heap->isEmpty()) {
        [$cost, $u] = $heap->extract();
        if ($dist[$u] < $cost) continue;
        foreach ($graph[$u] as [$v, $w]) {
            $alt = $dist[$u] + $w;
            if ($alt < $dist[$v]) {
                $dist[$v] = $alt;
                $prev[$v] = $u;              // v 로 오는 최적 경로의 직전 노드 기록
                $heap->insert([$alt, $v]);
            }
        }
    }
    return [$dist, $prev];
}

function reconstructPath(array $prev, int $end): array {
    $path = [];
    $cur = $end;
    while ($cur !== null) {
        $path[] = $cur;
        $cur = $prev[$cur];
    }
    return array_reverse($path);
}

[$dist2, $prev] = dijkstraWithPath($graph, 1);
print_r(reconstructPath($prev, 4));
// 예상: [1, 2, 3, 4]

// ─────────────────────────────────────────────────────────────
// ✅ 자기 검증
// ─────────────────────────────────────────────────────────────
assert($dist[4] === 4,                           "1 → 4 최단 거리 4");
$path = reconstructPath($prev, 4);
assert($path === [1, 2, 3, 4],                    "경로 복원");

// 자기 자신
assert($dist[1] === 0,                            "자기 자신 거리 0");

// 도달 불가
$isolated = [1 => [[2, 1]], 2 => [], 3 => []];
$d = dijkstra($isolated, 1);
assert($d[3] === PHP_INT_MAX,                     "도달 불가는 INF");

echo "\n🎉 모든 예제와 검증을 통과했습니다!\n";

<?php
/**
 * 🧩 백준 1753 — 최단경로  ★★★
 *
 * 문제 링크: https://www.acmicpc.net/problem/1753
 *
 * 문제 요지
 *   - 정점 V 개, 간선 E 개의 단방향 가중 그래프. (가중치는 양수)
 *   - 시작 정점 K 에서 모든 정점까지의 **최단 거리** 를 한 줄씩 출력.
 *   - 도달 불가능 정점은 "INF".
 *
 * 핵심 아이디어
 *   - 다익스트라 + SplMinHeap.
 *   - 1-indexed 그래프: 노드 번호가 1..V 로 주어지므로 배열 크기를 V+1 로.
 *
 * 실행 방법
 *   php part2_algorithms/05_dijkstra/boj_1753_shortest_path.php
 */

ini_set('zend.assertions', '1');
ini_set('assert.exception', '1');

// 🧩 공식 샘플 입력
//   5 6        ← V=5, E=6
//   1          ← 시작 정점 K
//   5 1 1
//   1 2 2
//   1 3 3
//   2 3 4
//   2 4 5
//   3 4 6
//   기대 출력:
//   0
//   2
//   3
//   7
//   INF
$SAMPLE = <<<IN
5 6
1
5 1 1
1 2 2
1 3 3
2 3 4
2 4 5
3 4 6

IN;

$EXPECTED = "0\n2\n3\n7\nINF";

function open_stdin(string $sample)
{
    $stat = @fstat(STDIN);
    $type = ($stat["mode"] ?? 0) & 0170000;
    if (($type === 0010000) || ($type === 0100000)) return STDIN;
    $mem = fopen("php://memory", "r+");
    fwrite($mem, $sample); rewind($mem);
    return $mem;
}

function solve($in): string {
    [$V, $E] = array_map('intval', explode(" ", trim(fgets($in))));
    $K = (int)trim(fgets($in));

    // 1-indexed 인접 리스트 (0번은 안 씀)
    $graph = array_fill(0, $V + 1, []);
    for ($i = 0; $i < $E; $i++) {
        [$u, $v, $w] = array_map('intval', explode(" ", trim(fgets($in))));
        $graph[$u][] = [$v, $w];
    }

    // 다익스트라
    $dist = array_fill(0, $V + 1, PHP_INT_MAX);
    $dist[$K] = 0;

    $heap = new SplMinHeap();
    $heap->insert([0, $K]);

    while (!$heap->isEmpty()) {
        [$cost, $u] = $heap->extract();
        if ($dist[$u] < $cost) continue;       // stale entry 스킵
        foreach ($graph[$u] as [$v, $w]) {
            $alt = $dist[$u] + $w;
            if ($alt < $dist[$v]) {
                $dist[$v] = $alt;
                $heap->insert([$alt, $v]);
            }
        }
    }

    // 출력 포맷: 1..V 의 거리를 줄마다, 도달 불가는 INF
    $output = [];
    for ($i = 1; $i <= $V; $i++) {
        $output[] = ($dist[$i] === PHP_INT_MAX) ? "INF" : $dist[$i];
    }
    return implode("\n", $output);
}

$in = open_stdin($SAMPLE);
echo solve($in), "\n";

// ─────────────────────────────────────────────────────────────
// ✅ 자기 검증
// ─────────────────────────────────────────────────────────────
function runWithInput(string $input): string {
    $mem = fopen("php://memory", "r+");
    fwrite($mem, $input); rewind($mem);
    return solve($mem);
}

assert(runWithInput($SAMPLE) === $EXPECTED,                              "공식 샘플");
// 단일 노드 (간선 없음)
assert(runWithInput("1 0\n1\n") === "0",                                 "노드 1개");
// 자기로 가는 간선이 섞여도 최단 거리엔 영향 없음
assert(runWithInput("2 2\n1\n1 2 5\n1 1 10\n") === "0\n5",                "자기 루프");

echo "\n🎉 모든 예제와 검증을 통과했습니다!\n";

<?php
/**
 * 🧩 백준 2178 — 미로 탐색  ★★☆
 *
 * 문제 링크: https://www.acmicpc.net/problem/2178
 *
 * 문제 요지
 *   - N×M 크기의 미로 (1=길, 0=벽). (1,1) → (N,M) 까지
 *     지나야 하는 **최소 칸 수** (시작/도착 포함)를 구하라.
 *
 * 핵심 아이디어
 *   - 간선 비용이 모두 1 → BFS 로 최단 거리.
 *   - dist[r][c] = (0,0) 부터의 거리. 시작 거리 = 1 (문제 조건).
 *
 * 실행 방법
 *   php part2_algorithms/03_bfs/boj_2178_maze.php
 */

ini_set('zend.assertions', '1');
ini_set('assert.exception', '1');

// 🧩 샘플 입력 (공식 예제)
//   4 6          ← N=4, M=6
//   101111       ← 1행 (공백 없이 붙어 나옴)
//   101010
//   101011
//   111011
//   기대 출력: 15
$SAMPLE = <<<IN
4 6
101111
101010
101011
111011

IN;

function open_stdin(string $sample)
{
    $stat = @fstat(STDIN);
    $type = ($stat["mode"] ?? 0) & 0170000;
    if (($type === 0010000) || ($type === 0100000)) return STDIN;
    $mem = fopen("php://memory", "r+");
    fwrite($mem, $sample); rewind($mem);
    return $mem;
}

function solve($in): int {
    [$N, $M] = array_map('intval', explode(" ", trim(fgets($in))));

    // 한 줄에 숫자들이 공백 없이 붙어 있으므로 str_split 으로 한 글자씩
    $maze = [];
    for ($r = 0; $r < $N; $r++) {
        $line = trim(fgets($in));
        $maze[$r] = array_map('intval', str_split($line));
    }

    // BFS 준비
    $dist = array_fill(0, $N, array_fill(0, $M, -1));
    $dist[0][0] = 1;                             // 시작 칸 거리 = 1 (문제 조건)

    $q = new SplQueue();
    $q->enqueue([0, 0]);

    // 상하좌우 방향
    $dr = [0, 0, 1, -1];
    $dc = [1, -1, 0, 0];

    while (!$q->isEmpty()) {
        [$r, $c] = $q->dequeue();

        // 도착 칸에 방문한 순간 즉시 종료 (성능 최적화; 생략해도 정답엔 영향 없음)
        if ($r === $N - 1 && $c === $M - 1) break;

        for ($d = 0; $d < 4; $d++) {
            $nr = $r + $dr[$d]; $nc = $c + $dc[$d];
            if ($nr < 0 || $nr >= $N || $nc < 0 || $nc >= $M) continue; // 범위 체크
            if ($maze[$nr][$nc] !== 1 || $dist[$nr][$nc] !== -1) continue; // 벽/방문
            $dist[$nr][$nc] = $dist[$r][$c] + 1;
            $q->enqueue([$nr, $nc]);
        }
    }
    return $dist[$N - 1][$M - 1];
}

$in = open_stdin($SAMPLE);
echo solve($in), "\n";  // 예상: 15

// ─────────────────────────────────────────────────────────────
// ✅ 자기 검증
// ─────────────────────────────────────────────────────────────
function runWithInput(string $input): int {
    $mem = fopen("php://memory", "r+");
    fwrite($mem, $input); rewind($mem);
    return solve($mem);
}

assert(runWithInput($SAMPLE) === 15,                          "공식 샘플");
assert(runWithInput("2 2\n11\n11\n") === 3,                   "2x2 직진");
assert(runWithInput("1 1\n1\n") === 1,                        "1x1");

echo "\n🎉 모든 예제와 검증을 통과했습니다!\n";

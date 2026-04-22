<?php
/**
 * 🧩 백준 7576 — 토마토  ★★☆
 *
 * 문제 링크: https://www.acmicpc.net/problem/7576
 *
 * 문제 요지
 *   - M×N 상자에 토마토 (1=익음, 0=안 익음, -1=빈칸) 가 놓여 있다.
 *   - 익은 토마토의 인접(상하좌우) 토마토는 하루 뒤 익는다.
 *   - 모든 토마토가 익기까지 **최소 며칠**? 모두 익히지 못하면 -1.
 *     (처음부터 모두 익어 있으면 0)
 *
 * 핵심 아이디어
 *   - "여러 출발점 BFS": 처음부터 모든 익은 토마토를 큐에 함께 넣고 거리 0 부터 시작.
 *   - 최종적으로 모든 칸의 거리 중 **최댓값** 이 답.
 *   - 안 익은 칸(0) 이 남아 있으면 도달 불가 → -1.
 *
 * 실행 방법
 *   php part2_algorithms/03_bfs/boj_7576_tomato.php
 */

ini_set('zend.assertions', '1');
ini_set('assert.exception', '1');

// 🧩 공식 샘플 입력 1
//   6 4            ← M=6(열), N=4(행)
//   0 0 0 0 0 0    ← 각 줄은 공백 구분 정수
//   0 0 0 0 0 0
//   0 0 0 0 0 0
//   0 0 0 0 0 1
//   기대 출력: 8
$SAMPLE = <<<IN
6 4
0 0 0 0 0 0
0 0 0 0 0 0
0 0 0 0 0 0
0 0 0 0 0 1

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
    // 입력 형식 주의: "M N" (열, 행) 순서!
    [$M, $N] = array_map('intval', explode(" ", trim(fgets($in))));

    $box = [];
    $q = new SplQueue();

    for ($r = 0; $r < $N; $r++) {
        $box[$r] = array_map('intval', explode(" ", trim(fgets($in))));
        for ($c = 0; $c < $M; $c++) {
            if ($box[$r][$c] === 1) {
                // 모든 익은 토마토를 출발점으로 큐에 투입 (거리 0 암묵적)
                $q->enqueue([$r, $c, 0]);
            }
        }
    }

    $dr = [0, 0, 1, -1];
    $dc = [1, -1, 0, 0];
    $maxDay = 0;

    while (!$q->isEmpty()) {
        [$r, $c, $d] = $q->dequeue();

        for ($k = 0; $k < 4; $k++) {
            $nr = $r + $dr[$k]; $nc = $c + $dc[$k];
            if ($nr < 0 || $nr >= $N || $nc < 0 || $nc >= $M) continue;
            // 안 익은 토마토(0) 만 전파 가능
            if ($box[$nr][$nc] !== 0) continue;

            $box[$nr][$nc] = 1;           // 익혔다고 표시 (=방문 표시)
            $maxDay = max($maxDay, $d + 1);
            $q->enqueue([$nr, $nc, $d + 1]);
        }
    }

    // 안 익은 토마토(0) 가 남아 있으면 모두 익히지 못함 → -1
    foreach ($box as $row) {
        if (in_array(0, $row, true)) return -1;
    }
    return $maxDay;
}

$in = open_stdin($SAMPLE);
echo solve($in), "\n"; // 예상: 8

// ─────────────────────────────────────────────────────────────
// ✅ 자기 검증
// ─────────────────────────────────────────────────────────────
function runWithInput(string $input): int {
    $mem = fopen("php://memory", "r+");
    fwrite($mem, $input); rewind($mem);
    return solve($mem);
}

assert(runWithInput($SAMPLE) === 8,                           "공식 샘플 1");
// 샘플 2: 익지 않는 토마토가 있어 -1
assert(runWithInput("6 4\n0 -1 0 0 0 0\n-1 0 0 0 0 0\n0 0 0 0 0 0\n0 0 0 0 0 1\n") === -1, "도달 불가 -1");
// 샘플 3: 이미 모두 익어 있어 0
assert(runWithInput("6 4\n1 -1 -1 -1 -1 -1\n-1 -1 -1 -1 -1 -1\n-1 -1 -1 -1 -1 -1\n-1 -1 -1 -1 -1 1\n") === 0, "처음부터 다 익음");

echo "\n🎉 모든 예제와 검증을 통과했습니다!\n";

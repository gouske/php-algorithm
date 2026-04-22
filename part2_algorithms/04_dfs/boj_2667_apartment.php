<?php
/**
 * 🧩 백준 2667 — 단지번호붙이기  ★★☆
 *
 * 문제 링크: https://www.acmicpc.net/problem/2667
 *
 * 문제 요지
 *   - N×N 지도에서 1=집, 0=빈땅. 상하좌우 로 붙은 집들을 "단지" 로 묶는다.
 *   - 총 단지 수와 각 단지에 속한 집의 수(오름차순) 를 출력하라.
 *
 * 핵심 아이디어
 *   - 2D 격자에서 DFS 로 연결 요소를 찾는 전형.
 *   - 각 (r,c) 가 집(1) 이고 아직 방문 전이면 DFS 시작 → 방문한 집 수를 "단지 크기" 로 저장.
 *
 * 실행 방법
 *   php part2_algorithms/04_dfs/boj_2667_apartment.php
 */

ini_set('zend.assertions', '1');
ini_set('assert.exception', '1');

// 🧩 공식 샘플 입력
//   7
//   0110100
//   0110101
//   1110101
//   0000111
//   0100000
//   0111110
//   0111000
//   기대 출력:
//   3
//   7
//   8
//   9
$SAMPLE = <<<IN
7
0110100
0110101
1110101
0000111
0100000
0111110
0111000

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

function solve($in): string {
    $N = (int)trim(fgets($in));

    // 격자 파싱 (공백 없이 붙어 나옴 → str_split 한 글자씩)
    $grid = [];
    for ($r = 0; $r < $N; $r++) {
        $grid[$r] = array_map('intval', str_split(trim(fgets($in))));
    }

    // visited 를 별도로 두지 않고, 방문한 집을 0 으로 바꿔 "방문 표시" 겸 집 소거를 같이 합니다.
    // (원본 보존이 필요없을 때 자주 쓰는 트릭. 공간 절약)
    $sizes = [];

    /**
     * (r, c) 에서 시작하는 단지의 집 개수를 재귀 DFS 로 센다.
     * use (&...) 로 외부 변수를 참조로 캡처.
     */
    $dfs = function(int $r, int $c) use (&$dfs, &$grid, $N): int {
        if ($r < 0 || $r >= $N || $c < 0 || $c >= $N) return 0;   // 범위 밖
        if ($grid[$r][$c] === 0) return 0;                         // 빈 땅/방문 완료

        $grid[$r][$c] = 0;  // 방문 표시 (다음에 또 세지 않도록)
        return 1
            + $dfs($r + 1, $c)
            + $dfs($r - 1, $c)
            + $dfs($r, $c + 1)
            + $dfs($r, $c - 1);
    };

    for ($r = 0; $r < $N; $r++) {
        for ($c = 0; $c < $N; $c++) {
            if ($grid[$r][$c] === 1) {
                $sizes[] = $dfs($r, $c);
            }
        }
    }

    sort($sizes);

    // 출력: 첫 줄 단지 수, 이후 각 단지 크기
    $output = [count($sizes)];
    foreach ($sizes as $sz) $output[] = $sz;
    return implode("\n", $output);
}

$in = open_stdin($SAMPLE);
echo solve($in), "\n";
// 예상:
// 3
// 7
// 8
// 9

// ─────────────────────────────────────────────────────────────
// ✅ 자기 검증
// ─────────────────────────────────────────────────────────────
function runWithInput(string $input): string {
    $mem = fopen("php://memory", "r+");
    fwrite($mem, $input); rewind($mem);
    return solve($mem);
}

assert(runWithInput($SAMPLE) === "3\n7\n8\n9",   "공식 샘플");
assert(runWithInput("1\n1\n") === "1\n1",        "1x1 집 하나");
assert(runWithInput("2\n00\n00\n") === "0",      "집 없음");

echo "\n🎉 모든 예제와 검증을 통과했습니다!\n";

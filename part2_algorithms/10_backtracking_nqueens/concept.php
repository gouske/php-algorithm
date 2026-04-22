<?php
/**
 * 🧩 10. 백트래킹 / N-Queens — 개념 파일
 *
 * 백트래킹이란?
 *   - "일단 한 가지 선택을 해 보고, 막히면 되돌아가서(back) 다른 선택을 다시 시도(track)."
 *   - DFS 트리 위에서 "불가능한 가지" 를 조기에 쳐 내는 것이 핵심 (= 가지치기, pruning).
 *
 * 이 장의 예제
 *   1) N-Queens 기본 구현 — board 배열 방식
 *   2) 해시셋(연관 배열) 기반 N-Queens 최적화 — O(1) 충돌 검사
 *
 * N-Queens 문제
 *   - N×N 체스판에 서로 공격하지 않게 퀸 N 개를 놓는 방법의 수.
 *   - 같은 열 / 같은 대각선 에 있으면 서로 공격함.
 *
 * 실행 방법
 *   php part2_algorithms/10_backtracking_nqueens/concept.php
 */

ini_set('zend.assertions', '1');
ini_set('assert.exception', '1');

// 🧩 개념 1: N-Queens (board 배열 방식)
// ─────────────────────────────────────────────────────────────
// 한 행에 한 개씩 배치 → row 변수로 깊이 관리.
// board[row] = col 형태로 각 행에서 퀸이 있는 열을 기록.
// 새 퀸을 놓을 때 이미 놓인 퀸들과 "같은 열 / 대각선" 충돌을 검사.

function nQueensBoard(int $n): int {
    $count = 0;
    $board = [];

    $solve = function(int $row) use (&$solve, $n, &$board, &$count): void {
        if ($row === $n) { $count++; return; }   // n 행까지 모두 배치 성공

        for ($col = 0; $col < $n; $col++) {
            $ok = true;
            for ($r = 0; $r < $row; $r++) {
                // 같은 열 → 공격
                if ($board[$r] === $col) { $ok = false; break; }
                // 대각선: 열 차이 == 행 차이
                if (abs($board[$r] - $col) === $row - $r) { $ok = false; break; }
            }
            if ($ok) {
                $board[$row] = $col;
                $solve($row + 1);
                // 재귀 후 별도 복구 없이 다음 col 에서 board[row] 덮어쓰므로 OK
            }
        }
    };

    $solve(0);
    return $count;
}

echo "N=4 방법 수: ", nQueensBoard(4), "\n"; // 예상: 2
echo "N=5 방법 수: ", nQueensBoard(5), "\n"; // 예상: 10

// 🧩 개념 2: 해시셋(연관 배열) 기반 최적화
// ─────────────────────────────────────────────────────────────
// 각 퀸 (row, col) 은
//   - 같은 열:  col
//   - 우하향 대각선:  row - col   (같은 값이면 같은 대각선)
//   - 우상향 대각선:  row + col
// 이 세 가지 "집합" 중 하나라도 이미 점유되어 있으면 불가.
// isset($set[$key]) 로 O(1) 충돌 확인 → 위 board 방식의 O(row) 검사보다 빠름.

function nQueensHash(int $n): int {
    $count = 0;
    $col = [];    // 사용 중인 열
    $d1  = [];    // 우하향 대각선 (row - col)
    $d2  = [];    // 우상향 대각선 (row + col)

    $solve = function(int $row) use (&$solve, $n, &$count, &$col, &$d1, &$d2): void {
        if ($row === $n) { $count++; return; }

        for ($c = 0; $c < $n; $c++) {
            if (isset($col[$c]) || isset($d1[$row - $c]) || isset($d2[$row + $c])) continue;

            // 3가지 집합에 동시 "점유" 표시
            $col[$c] = true;
            $d1[$row - $c] = true;
            $d2[$row + $c] = true;

            $solve($row + 1);

            // 백트래킹: 점유 해제
            unset($col[$c], $d1[$row - $c], $d2[$row + $c]);
        }
    };

    $solve(0);
    return $count;
}

echo "N=8 방법 수(hash): ", nQueensHash(8), "\n"; // 예상: 92

// ─────────────────────────────────────────────────────────────
// ✅ 자기 검증
// ─────────────────────────────────────────────────────────────
assert(nQueensBoard(1) === 1,                "N=1");
assert(nQueensBoard(2) === 0,                "N=2 불가능");
assert(nQueensBoard(3) === 0,                "N=3 불가능");
assert(nQueensBoard(4) === 2,                "N=4");
assert(nQueensBoard(5) === 10,               "N=5");

assert(nQueensHash(4) === 2,                 "hash N=4");
assert(nQueensHash(8) === 92,                "hash N=8");

echo "\n🎉 모든 예제와 검증을 통과했습니다!\n";

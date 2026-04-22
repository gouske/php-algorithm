<?php
/**
 * 🧩 09-02. 표준 입력 — N 줄 배열 입력 패턴
 *
 * 배우는 내용
 *   - N 을 먼저 읽고, N 줄을 반복하며 배열/문자열을 모으기
 *   - 행렬(2D) 입력 패턴
 *
 * 실행 방법
 *   php part1_basics/09_io/02_input_array.php
 *   (또는 `< 입력파일.txt` 로 리다이렉트)
 */

ini_set('zend.assertions', '1');
ini_set('assert.exception', '1');

/*
 * 🧩 가짜 입력:
 *   3           ← N (행 수)
 *   1 2 3       ← 1행
 *   4 5 6       ← 2행
 *   7 8 9       ← 3행
 */
$SAMPLE = "3\n1 2 3\n4 5 6\n7 8 9\n";

function open_stdin(string $sample)
{
    // fstat 으로 STDIN 이 어떤 유형인지 확인합니다:
    //   - 일반 파일(S_IFREG, 0100000) 또는 파이프(S_IFIFO, 0010000) → 실제 입력이 들어오고 있음
    //   - 문자 장치(S_IFCHR, 0020000) → 터미널/대화형 → SAMPLE 로 대체
    $stat = @fstat(STDIN);
    $type = ($stat["mode"] ?? 0) & 0170000;
    $hasRealInput = ($type === 0010000) || ($type === 0100000);

    if ($hasRealInput) return STDIN;

    $mem = fopen("php://memory", "r+");
    fwrite($mem, $sample);
    rewind($mem);
    return $mem;
}

$in = open_stdin($SAMPLE);

// 🧩 예제 1: N 을 읽고, N 줄을 반복 읽기 (2D 배열 만들기)
// ─────────────────────────────────────────────────────────────
// 이 패턴은 코딩테스트 문제의 절반 이상에서 나옵니다. 손에 익혀두세요.

$N = (int)trim(fgets($in));  // 첫 줄: N
$matrix = [];                 // 2D 배열을 담을 빈 배열

for ($i = 0; $i < $N; $i++) {
    $row = array_map('intval', explode(" ", trim(fgets($in))));
    $matrix[] = $row;
}

print_r($matrix);
// 예상:
// [
//   [1,2,3],
//   [4,5,6],
//   [7,8,9],
// ]

// 🧩 예제 2: 2D 배열을 행별 / 열별로 순회
// ─────────────────────────────────────────────────────────────

echo "행 합계:\n";
foreach ($matrix as $i => $row) {
    echo "row $i: ", array_sum($row), "\n";
}
// 예상:
// row 0: 6
// row 1: 15
// row 2: 24

echo "열 합계:\n";
for ($c = 0; $c < $N; $c++) {
    $colSum = 0;
    for ($r = 0; $r < $N; $r++) {
        $colSum += $matrix[$r][$c];
    }
    echo "col $c: $colSum\n";
}
// 예상:
// col 0: 12
// col 1: 15
// col 2: 18

// 🧩 예제 3: 나머지 입력을 한꺼번에 — file("php://stdin")
// ─────────────────────────────────────────────────────────────
// 입력이 매우 많을 때는 한 번에 전부 읽어 메모리에 올리는 게 더 빠르기도 합니다.
// 이 파일에서는 이미 $in 에서 읽어버려 남은 입력이 없으므로 시연만 주석으로 남깁니다.
//
// 실제 사용법:
//   $lines = file("php://stdin", FILE_IGNORE_NEW_LINES);
//   // $lines[0] = 첫 줄, $lines[1] = 둘째 줄, ...

// ─────────────────────────────────────────────────────────────
// ✅ 자기 검증
// ─────────────────────────────────────────────────────────────
assert($N === 3,                                        "N");
assert($matrix === [[1,2,3],[4,5,6],[7,8,9]],          "2D 배열");
assert(array_sum($matrix[0]) === 6,                     "0행 합");
assert(array_sum($matrix[2]) === 24,                    "2행 합");

echo "\n🎉 모든 예제와 검증을 통과했습니다!\n";

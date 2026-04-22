<?php
/**
 * 🧩 09-01. 표준 입력 — 정수 1개 / 공백 구분 여러 개
 *
 * 배우는 내용
 *   - fgets(STDIN) 로 한 줄 읽기
 *   - trim() 으로 끝의 개행 제거
 *   - explode + array_map 으로 정수 배열 변환
 *   - fscanf 로 형식 지정 읽기
 *
 * 실행 방법 (이 파일은 두 가지 방식 모두 지원)
 *   1) 표준 입력 리다이렉트:
 *        php part1_basics/09_io/01_input_int.php < part1_basics/09_io/sample_input.txt
 *   2) 테스트 모드 (아래 SAMPLE_INPUT 을 메모리 스트림으로 주입):
 *        php part1_basics/09_io/01_input_int.php
 *      → 파일 안의 SAMPLE 문자열을 가짜 STDIN 으로 사용하며, 맨 아래 assert 검증이 돕니다.
 *
 * 선수 지식: 04_loops, 05_arrays, 07_strings/03_split_join
 */

ini_set('zend.assertions', '1');
ini_set('assert.exception', '1');

/*
 * 💡 학습용 트릭:
 *    실제 코딩테스트에서는 `fgets(STDIN)` 으로 진짜 표준 입력을 읽습니다.
 *    하지만 학습 파일에서는 "자동 검증" 을 위해 **메모리 스트림** 을 가짜 STDIN 으로 씁니다.
 *    아래 코드는 파이프로 리다이렉트된 입력이 있으면 STDIN 을 그대로 쓰고,
 *    터미널에서 그냥 실행했을 때는 SAMPLE 문자열을 가짜 STDIN 으로 바꿔치기합니다.
 */
$SAMPLE = "5\n3 1 4 1 5\n";

/**
 * STDIN 을 얻되, 대화형 터미널(stdin 이 TTY) 에서는 SAMPLE 을 메모리에 실어 가짜 stdin 으로 돌려줍니다.
 * 파이프/리다이렉트(예: `< sample.txt`) 일 때는 진짜 STDIN 을 그대로 반환합니다.
 */
function open_stdin(string $sample)
{
    // fstat 으로 STDIN 이 어떤 유형인지 확인합니다:
    //   - 일반 파일(S_IFREG, 0100000) 또는 파이프(S_IFIFO, 0010000) → 실제 입력이 들어오고 있음
    //   - 문자 장치(S_IFCHR, 0020000) → 터미널/대화형 → SAMPLE 로 대체
    $stat = @fstat(STDIN);
    $type = ($stat["mode"] ?? 0) & 0170000; // 상위 4비트가 유형 비트
    $hasRealInput = ($type === 0010000) || ($type === 0100000);

    if ($hasRealInput) {
        return STDIN; // 리다이렉트/파이프로 실제 입력이 있음
    }

    // 터미널/학습 환경: 메모리 스트림을 가짜 STDIN 으로 돌려줌
    $mem = fopen("php://memory", "r+");
    fwrite($mem, $sample);
    rewind($mem);
    return $mem;
}

$in = open_stdin($SAMPLE);

// 🧩 예제 1: 정수 1개 읽기
// ─────────────────────────────────────────────────────────────
// fgets($in) 은 한 줄을 통째로 읽어오며, 끝에 개행 문자 `\n` 이 **포함** 되어 있습니다.
// 그래서 trim() 으로 반드시 잘라내고, (int) 또는 intval() 로 숫자로 변환합니다.

$N = (int)trim(fgets($in));
echo "N = $N\n"; // 예상: N = 5

// 🧩 예제 2: 공백으로 구분된 정수 여러 개 읽기 — 코딩테스트 필수 관용구
// ─────────────────────────────────────────────────────────────
// "3 1 4 1 5" 같은 한 줄을 정수 배열로 바꾸는 한 줄 관용구입니다.
// 1) fgets 로 한 줄 읽고
// 2) trim 으로 \n 제거
// 3) explode(" ") 로 단어 배열로 쪼갠 뒤
// 4) array_map('intval', ...) 로 정수 배열로 변환

$arr = array_map('intval', explode(" ", trim(fgets($in))));
print_r($arr); // 예상: [3, 1, 4, 1, 5]

echo "합계: ", array_sum($arr), "\n"; // 예상: 합계: 14

// 🧩 예제 3: fscanf — C 스타일 형식 지정 읽기
// ─────────────────────────────────────────────────────────────
// fscanf 는 형식 문자열(`%d` = 정수, `%s` = 문자열) 에 따라 한 줄을 쪼개 읽습니다.
// 공백으로 구분된 **고정된 수의 값** 을 한 번에 받을 때 편합니다.

// 아래 예제를 실행하려면 입력 소진 상태일 수 있으므로 주석 처리했습니다.
// 실제 쓰임새:
//   fscanf(STDIN, "%d %d", $N, $M); // "5 10" → $N=5, $M=10

// ─────────────────────────────────────────────────────────────
// ✅ 자기 검증
// ─────────────────────────────────────────────────────────────
assert($N === 5,                       "첫 줄 N = 5");
assert($arr === [3, 1, 4, 1, 5],       "두 번째 줄 배열");
assert(array_sum($arr) === 14,         "합계 14");

echo "\n🎉 모든 예제와 검증을 통과했습니다!\n";

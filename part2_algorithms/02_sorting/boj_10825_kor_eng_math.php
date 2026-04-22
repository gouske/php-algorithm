<?php
/**
 * 🧩 백준 10825 — 국영수  ★★☆
 *
 * 문제 링크: https://www.acmicpc.net/problem/10825
 *
 * 문제 요지
 *   - N 명의 학생 (이름, 국어, 영어, 수학) 을 다음 기준으로 정렬하라:
 *     1) 국어 점수 내림차순
 *     2) 국어가 같으면 영어 점수 오름차순
 *     3) 국어·영어가 같으면 수학 점수 내림차순
 *     4) 세 점수 다 같으면 이름 오름차순 (사전순)
 *
 * 핵심 아이디어
 *   - usort 콜백에서 기준을 **단계별로** 비교. 앞 단계에서 승부가 나면 바로 return.
 *   - 문자열 비교는 strcmp 사용.
 *
 * 실행 방법
 *   php part2_algorithms/02_sorting/boj_10825_kor_eng_math.php
 */

ini_set('zend.assertions', '1');
ini_set('assert.exception', '1');

// 🧩 공식 샘플 입력
//   12           ← N
//   각 줄: 이름 국어 영어 수학
//   (아래는 예시; 문제 원본의 예제입니다.)
$SAMPLE = <<<IN
12
Junkyu 50 60 100
Sangkeun 80 60 50
Sunyoung 80 70 100
Soong 50 60 90
Haebin 50 60 100
Kangsoo 60 80 100
Donghyuk 80 60 100
Sei 70 70 70
Wonseob 70 70 90
Sanghyun 70 70 80
nsj 80 80 80
Taewhan 50 60 90

IN;

$EXPECTED = <<<OUT
Donghyuk
Sangkeun
Sunyoung
nsj
Wonseob
Sanghyun
Sei
Kangsoo
Haebin
Junkyu
Soong
Taewhan
OUT;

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
    $students = [];

    for ($i = 0; $i < $N; $i++) {
        // 이름(문자열) + 국어 + 영어 + 수학 (정수) 으로 파싱
        $parts = explode(" ", trim(fgets($in)));
        $students[] = [
            "name" => $parts[0],
            "kor"  => (int)$parts[1],
            "eng"  => (int)$parts[2],
            "math" => (int)$parts[3],
        ];
    }

    // 기준 4단계 정렬
    usort($students, function($a, $b) {
        // 1) 국어 내림차순
        if ($a["kor"]  !== $b["kor"])  return $b["kor"]  <=> $a["kor"];
        // 2) 영어 오름차순
        if ($a["eng"]  !== $b["eng"])  return $a["eng"]  <=> $b["eng"];
        // 3) 수학 내림차순
        if ($a["math"] !== $b["math"]) return $b["math"] <=> $a["math"];
        // 4) 이름 오름차순 (사전순)
        return strcmp($a["name"], $b["name"]);
    });

    // 이름만 줄바꿈으로 출력 (출력 최적화: implode)
    $names = array_map(fn($s) => $s["name"], $students);
    return implode("\n", $names);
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

assert(runWithInput($SAMPLE) === $EXPECTED, "공식 샘플");

echo "\n🎉 모든 예제와 검증을 통과했습니다!\n";

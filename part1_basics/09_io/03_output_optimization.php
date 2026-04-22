<?php
/**
 * 🧩 09-03. 출력 최적화
 *
 * 배우는 내용
 *   - 많은 횟수의 `echo` 는 느릴 수 있음
 *   - 배열에 모아 두었다가 `implode("\n", ...)` 로 **한 번에** 출력하는 관용구
 *   - ob_start / ob_end_flush 로 출력 버퍼 활용
 *
 * 실행 방법
 *   php part1_basics/09_io/03_output_optimization.php
 */

ini_set('zend.assertions', '1');
ini_set('assert.exception', '1');

// 🧩 예제 1: 느린 출력 vs 빠른 출력 — 시간 측정
// ─────────────────────────────────────────────────────────────
// 같은 결과를 만드는 두 가지 방식의 속도를 비교합니다.
// 실제 코딩테스트에서는 출력 줄 수가 수십만을 넘으면 이 차이가 결과를 바꿀 수 있습니다.

$N = 10000;  // 1만 번 출력

// 방법 A: echo 반복  (느림)
ob_start();  // 출력을 화면 대신 버퍼에 모아 결과를 조용히 확인하기 위한 트릭
$t0 = microtime(true);
for ($i = 0; $i < $N; $i++) {
    echo $i, "\n";
}
$t1 = microtime(true);
ob_end_clean();  // 버퍼 비우기
echo "A (echo 반복): ", round(($t1 - $t0) * 1000, 2), " ms\n";

// 방법 B: 배열에 모은 뒤 implode + 한 번의 echo (빠름!)
ob_start();
$t0 = microtime(true);
$buf = [];
for ($i = 0; $i < $N; $i++) {
    $buf[] = $i;
}
echo implode("\n", $buf), "\n";
$t1 = microtime(true);
ob_end_clean();
echo "B (implode 한 방): ", round(($t1 - $t0) * 1000, 2), " ms\n";

// 예상: B 가 A 보다 빠름 (수 배 ~ 수십 배)

// 🧩 예제 2: 실제 코딩테스트 관용구
// ─────────────────────────────────────────────────────────────
// 많은 줄을 뽑아내는 문제(예: BFS 결과 다수 출력) 에서는 항상 이 패턴을 사용하세요.

$output = [];
for ($i = 1; $i <= 5; $i++) {
    $output[] = "line-$i";
}
echo implode("\n", $output), "\n";
// 예상:
// line-1
// line-2
// line-3
// line-4
// line-5

// 🧩 예제 3: 여러 유형의 줄을 섞을 때
// ─────────────────────────────────────────────────────────────
// 모든 결과를 문자열로 만들어 $output 배열에 넣는 것이 핵심.

$output = [];
$output[] = "header";
$output[] = implode(" ", [1, 2, 3]);    // 배열을 문자열로 합쳐 한 줄로
$output[] = "count=" . count($output);
echo implode("\n", $output), "\n";
// 예상:
// header
// 1 2 3
// count=2

// 🧩 예제 4: STDOUT 버퍼링 관련 참고
// ─────────────────────────────────────────────────────────────
// CLI 모드에서는 `echo` 가 라인 단위로 바로 출력되지만,
// `php://stdout` 에 fwrite 를 쓰거나 `ob_start` 를 쓰면 버퍼링이 개입됩니다.
// 학습 목적으로는 위 "배열 + implode" 패턴만 기억하면 충분합니다.

// ─────────────────────────────────────────────────────────────
// ✅ 자기 검증
// ─────────────────────────────────────────────────────────────
$out = [];
for ($i = 1; $i <= 3; $i++) $out[] = "x$i";
assert(implode("\n", $out) === "x1\nx2\nx3", "implode 결과");

echo "\n🎉 모든 예제와 검증을 통과했습니다!\n";

<?php
/**
 * 🧩 03-02. 삼항 연산자 / null 합치기 연산자
 *
 * 배우는 내용
 *   - `조건 ? 참일 때 : 거짓일 때`  (삼항 연산자)
 *   - `$a ?: $b`  (짧은 삼항; Elvis 연산자)
 *   - `$a ?? $b`  (null 합치기 연산자)
 *   - `$a ??= $b` (null 합치기 대입 연산자, PHP 7.4+)
 *
 * 실행 방법
 *   php part1_basics/03_conditionals/02_ternary_null_coalescing.php
 */

ini_set('zend.assertions', '1');
ini_set('assert.exception', '1');

// 🧩 예제 1: 기본 삼항 연산자
// ─────────────────────────────────────────────────────────────
// 문법: `$결과 = 조건 ? 참일때의값 : 거짓일때의값;`
// 짧은 if-else 대신 한 줄로 쓸 때 씁니다.

$score = 75;
$grade = $score >= 60 ? "합격" : "불합격";
echo $grade, "\n"; // 예상: 합격

// 🧩 예제 2: 짧은 삼항 (Elvis) — ?:
// ─────────────────────────────────────────────────────────────
// `$a ?: $b` 는 "$a 가 truthy 면 $a, 아니면 $b" 를 뜻합니다.
// 주의: 0, "", null, []  등 falsy 값일 때 $b 가 선택됩니다.

$username = "";
$display = $username ?: "익명";
echo $display, "\n"; // 예상: 익명  ("" 는 falsy 라 오른쪽 사용)

$n = 0;
$safe = $n ?: 10;
echo $safe, "\n";    // 예상: 10    ← 주의! 0 도 falsy 이므로 오른쪽 사용

// 🧩 예제 3: null 합치기 ?? — **가장 자주 쓰는** 연산자
// ─────────────────────────────────────────────────────────────
// `$a ?? $b` 는 "$a 가 **null 이거나 존재하지 않을 때만** $b" 를 사용합니다.
// 0 이나 빈 문자열은 그대로 유지합니다. 위 ?: 과 결정적으로 다른 점입니다.

$zero = 0;
echo $zero ?? "기본값", "\n";   // 예상: 0    ← 0 은 null 이 아니므로 그대로

$undef = null;
echo $undef ?? "기본값", "\n";  // 예상: 기본값

// 배열에서 키가 없을 때 기본값 주기 — 사실상 관용구
$opts = ["name" => "Alice"];
echo $opts["name"] ?? "이름없음", "\n";  // 예상: Alice
echo $opts["age"]  ?? 0, "\n";             // 예상: 0  (키가 없으므로 기본값 0)

// 🧩 예제 4: ??= 대입 연산자 (PHP 7.4+)
// ─────────────────────────────────────────────────────────────
// `$a ??= $b` 는 "$a 가 null 이면 $a 에 $b 를 대입" 을 줄여 쓴 것입니다.
// 아래 두 줄은 같은 의미입니다:
//   $cache[$key] = $cache[$key] ?? computeExpensive();
//   $cache[$key] ??= computeExpensive();

$cache = [];
$cache["user"] ??= "Alice";  // 없으므로 "Alice" 가 들어감
$cache["user"] ??= "Bob";    // 이미 "Alice" 가 있으므로 무시됨
echo $cache["user"], "\n";   // 예상: Alice

// 🧩 예제 5: ?? 체이닝 — 여러 기본값을 순서대로 시도
// ─────────────────────────────────────────────────────────────
// 환경 변수 같은 "계단식 기본값" 패턴에 유용합니다.

$config = [];
$port = $config["port"] ?? getenv("APP_PORT") ?? 8080;
echo "port = $port\n"; // 예상: port = 8080 (없음 → 없음 → 기본 8080)

// ─────────────────────────────────────────────────────────────
// ✅ 자기 검증
// ─────────────────────────────────────────────────────────────
assert((true ? "Y" : "N") === "Y",           "삼항 true 쪽");
assert((false ? "Y" : "N") === "N",          "삼항 false 쪽");

$empty = "";
assert(($empty ?: "fallback") === "fallback", "?: 는 falsy 에 반응");

$zero = 0;
assert(($zero ?? "fallback") === 0,           "?? 는 0 에 반응 X");

$nullish = null;
assert(($nullish ?? "fallback") === "fallback", "?? 는 null 에 반응");

$arr = ["a" => 1];
assert(($arr["a"] ?? 99) === 1,               "키 있으면 그 값");
assert(($arr["b"] ?? 99) === 99,              "키 없으면 기본값");

$c = [];
$c["x"] ??= "first";
$c["x"] ??= "second";
assert($c["x"] === "first",                   "??= 는 한 번만 대입");

echo "\n🎉 모든 예제와 검증을 통과했습니다!\n";

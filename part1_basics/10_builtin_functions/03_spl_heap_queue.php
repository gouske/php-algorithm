<?php
/**
 * 🧩 10-03. SPL 자료구조 — SplMinHeap / SplMaxHeap / SplQueue / SplStack
 *
 * 배우는 내용
 *   - PHP 가 기본 제공하는 표준 자료구조 라이브러리 (Standard PHP Library)
 *   - SplMinHeap / SplMaxHeap : 우선순위 큐 (다익스트라 핵심)
 *   - SplQueue                : 양방향 큐 (BFS 핵심, array_shift 보다 훨씬 빠름)
 *   - SplStack                : 스택 (DFS 반복 구현)
 *   - 각 연산의 시간 복잡도
 *
 * 실행 방법
 *   php part1_basics/10_builtin_functions/03_spl_heap_queue.php
 */

ini_set('zend.assertions', '1');
ini_set('assert.exception', '1');

// 🧩 예제 1: SplMinHeap — 최솟값이 먼저 나오는 힙
// ─────────────────────────────────────────────────────────────
// insert: O(log N), extract: O(log N), top: O(1)
// 다익스트라, K번째 최솟값, 병합 정렬 머지 등에서 사용.

$heap = new SplMinHeap();
$heap->insert(5);
$heap->insert(1);
$heap->insert(3);
$heap->insert(4);
$heap->insert(2);

echo "top() = ", $heap->top(), "\n"; // 예상: top() = 1 (꺼내지 않고 확인)
echo "count = ", $heap->count(), "\n"; // 예상: 5

// extract 는 가장 작은 값을 꺼내고 제거
echo "extract 순서: ";
while (!$heap->isEmpty()) {
    echo $heap->extract(), " ";
}
echo "\n"; // 예상: extract 순서: 1 2 3 4 5

// 🧩 예제 2: SplMaxHeap — 최댓값이 먼저 나오는 힙
// ─────────────────────────────────────────────────────────────

$max = new SplMaxHeap();
foreach ([5, 1, 3, 4, 2] as $v) $max->insert($v);

echo "max top() = ", $max->top(), "\n"; // 예상: 5
echo "max extract 순서: ";
while (!$max->isEmpty()) echo $max->extract(), " ";
echo "\n"; // 예상: 5 4 3 2 1

// 🧩 예제 3: 다익스트라에서 쓰는 (비용, 노드) 튜플
// ─────────────────────────────────────────────────────────────
// 배열을 힙에 넣으면 PHP 는 **배열 크기비교 규칙** (첫 원소부터 순서대로 비교) 을 적용합니다.
// 따라서 [비용, 노드] 순서로 넣으면 "비용 오름차순" 으로 꺼낼 수 있습니다.

$pq = new SplMinHeap();
$pq->insert([5, "A"]);
$pq->insert([2, "B"]);
$pq->insert([7, "C"]);
$pq->insert([2, "D"]); // 비용 같으면 2순위(문자열) 로 비교 → "B" < "D"

while (!$pq->isEmpty()) {
    [$cost, $name] = $pq->extract();
    echo "cost=$cost node=$name\n";
}
// 예상:
// cost=2 node=B
// cost=2 node=D
// cost=5 node=A
// cost=7 node=C

// 🧩 예제 4: SplQueue — FIFO 큐 (BFS 필수)
// ─────────────────────────────────────────────────────────────
// enqueue: O(1), dequeue: O(1) → array_shift (O(N)) 보다 **훨씬 빠름**.
// BFS 에서 노드 수가 수십만을 넘으면 SplQueue 를 반드시 쓰세요.

$q = new SplQueue();
$q->enqueue("A");
$q->enqueue("B");
$q->enqueue("C");

echo "queue 순서: ";
while (!$q->isEmpty()) {
    echo $q->dequeue(), " ";
}
echo "\n"; // 예상: queue 순서: A B C (FIFO)

// 🧩 예제 5: SplStack — LIFO 스택
// ─────────────────────────────────────────────────────────────
// push: O(1), pop: O(1). DFS 반복 구현, 되돌리기(undo) 구현에 유용합니다.

$st = new SplStack();
$st->push(1);
$st->push(2);
$st->push(3);

echo "stack 순서: ";
while (!$st->isEmpty()) {
    echo $st->pop(), " ";
}
echo "\n"; // 예상: stack 순서: 3 2 1 (LIFO)

// ─────────────────────────────────────────────────────────────
// ✅ 자기 검증
// ─────────────────────────────────────────────────────────────
$h = new SplMinHeap();
foreach ([3, 1, 4, 1, 5] as $v) $h->insert($v);
$sorted = [];
while (!$h->isEmpty()) $sorted[] = $h->extract();
assert($sorted === [1, 1, 3, 4, 5],     "SplMinHeap 로 정렬");

$q = new SplQueue();
$q->enqueue(10); $q->enqueue(20); $q->enqueue(30);
assert($q->dequeue() === 10,             "큐 선입선출 1");
assert($q->dequeue() === 20,             "큐 선입선출 2");

$s = new SplStack();
$s->push("x"); $s->push("y");
assert($s->pop() === "y",                "스택 후입선출");

echo "\n🎉 모든 예제와 검증을 통과했습니다!\n";

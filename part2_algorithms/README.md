# 🏆 Part 2 · PHP 로 배우는 알고리즘

> PHP 기초를 마친 뒤 만나는 **10개 주요 알고리즘 + 기출 문제** 입니다.
> 각 폴더에는 `concept.php` (개념과 기본 구현) 와 기출 문제 풀이 파일이 함께 들어 있습니다.

---

## 📚 알고리즘 로드맵 (10개 주제)

| # | 주제 | 핵심 아이디어 | 시간 복잡도 |
|---|------|---------------|-------------|
| 01 | 이분 탐색 | 정렬된 배열 / 조건 단조성을 절반씩 줄이기 | O(log N) |
| 02 | 정렬 | `usort` + 우주선 연산자 `<=>`, 다중 기준 정렬 | O(N log N) |
| 03 | BFS | SplQueue 로 거리 순 탐색, 최단 거리 보장 | O(V + E) |
| 04 | DFS | 재귀/스택으로 깊이 우선, 연결 요소/경로 탐색 | O(V + E) |
| 05 | 다익스트라 | SplMinHeap 로 가중치 최단 경로 | O((V+E) log V) |
| 06 | LIS | DP O(N²) 또는 이분 탐색 O(N log N) | 두 가지 |
| 07 | 배낭 문제 | 1D DP + 역순 반복이 핵심 | O(N × W) |
| 08 | 투 포인터 | 양수 배열 / 정렬 배열의 구간 문제 | O(N) |
| 09 | 병합 정렬 | 분할 정복, 역전쌍 세기에 응용 | O(N log N) |
| 10 | 백트래킹 (N-Queens) | DFS + 가지치기, N-Queens / 순열 / 조합 | 문제별 |

---

## 🧭 추천 학습 순서

1. **먼저 Part 1 을 충분히 학습한 뒤** Part 2 로 넘어오세요.
2. 각 알고리즘 폴더에서 먼저 `concept.php` → 그다음 기출 문제 순서로 읽는 것을 권장합니다.
3. 기출 문제는 "개념이 실제 문제에서 어떻게 변형되는지" 를 느끼는 데 의미가 있습니다.

**Phase A · 탐색 기본기** (01~05)
→ 이분 탐색 → 정렬 → BFS → DFS → 다익스트라

**Phase B · 최적화 DP** (06~09)
→ LIS → 배낭 → 투 포인터 → 병합 정렬

**Phase C · 고급** (10)
→ 백트래킹 / N-Queens

---

## 🚀 실행 방법

프로젝트 루트(`php-algorithm/`) 에서:

```bash
# 개념 파일 실행
php part2_algorithms/01_binary_search/concept.php

# 기출 문제 풀이 실행
php part2_algorithms/01_binary_search/boj_2805_cutting_tree.php
```

각 파일은 `assert` 자기 검증이 붙어 있어, 마지막에 `🎉` 메시지가 보이면 성공입니다.

기출 문제 파일은 **샘플 입력이 파일 안에 내장** 되어 있어 그대로 실행만 해도 검증이 돕니다.
실제 표준 입력으로 실행하고 싶다면 `php 파일.php < input.txt` 로 리다이렉트하세요.

자세한 실행 방법 (터미널 / VS Code / PhpStorm) 은 [최상위 README](../README.md#3-예제-실행하기) 참고.

---

## 📁 파일 목록

### 01. 이분 탐색
- [concept.php](01_binary_search/concept.php) — 이분 탐색 + 파라메트릭 서치
- [boj_2805_cutting_tree.php](01_binary_search/boj_2805_cutting_tree.php) — 백준 2805 나무 자르기
- [boj_1654_lan_cable.php](01_binary_search/boj_1654_lan_cable.php) — 백준 1654 랜선 자르기
- [programmers_immigration.php](01_binary_search/programmers_immigration.php) — 프로그래머스 입국심사

### 02. 정렬
- [concept.php](02_sorting/concept.php) — sort/usort + 다중 기준 + `<=>`
- [programmers_largest_number.php](02_sorting/programmers_largest_number.php) — 프로그래머스 가장 큰 수
- [boj_10825_kor_eng_math.php](02_sorting/boj_10825_kor_eng_math.php) — 백준 10825 국영수

### 03. BFS
- [concept.php](03_bfs/concept.php) — 그래프/격자 BFS, 다중 출발점
- [boj_2178_maze.php](03_bfs/boj_2178_maze.php) — 백준 2178 미로 탐색
- [boj_7576_tomato.php](03_bfs/boj_7576_tomato.php) — 백준 7576 토마토

### 04. DFS
- [concept.php](04_dfs/concept.php) — 재귀/스택 DFS, 연결 요소
- [boj_2667_apartment.php](04_dfs/boj_2667_apartment.php) — 백준 2667 단지번호붙이기
- [programmers_target_number.php](04_dfs/programmers_target_number.php) — 프로그래머스 타겟 넘버

### 05. 다익스트라
- [concept.php](05_dijkstra/concept.php) — 최소 힙 기반 최단 경로
- [boj_1753_shortest_path.php](05_dijkstra/boj_1753_shortest_path.php) — 백준 1753 최단경로

### 06. LIS
- [concept.php](06_lis/concept.php) — DP O(N²) + O(N log N) + 수열 복원
- [boj_11053_lis.php](06_lis/boj_11053_lis.php) — 백준 11053 LIS (O(N²))
- [boj_12015_lis_fast.php](06_lis/boj_12015_lis_fast.php) — 백준 12015 LIS 2 (O(N log N))
- [boj_14002_lis_print.php](06_lis/boj_14002_lis_print.php) — 백준 14002 LIS 4 (수열 출력)

### 07. 배낭 문제
- [concept.php](07_knapsack/concept.php) — 1D DP + 역순 반복
- [boj_12865_knapsack.php](07_knapsack/boj_12865_knapsack.php) — 백준 12865 평범한 배낭
- [boj_7579_app.php](07_knapsack/boj_7579_app.php) — 백준 7579 앱 (파라미터 뒤집기)

### 08. 투 포인터
- [concept.php](08_two_pointer/concept.php) — 슬라이딩 윈도우, 양 끝 포인터
- [boj_2003_sum_of_numbers.php](08_two_pointer/boj_2003_sum_of_numbers.php) — 백준 2003 수들의 합 2
- [boj_1644_consecutive_primes.php](08_two_pointer/boj_1644_consecutive_primes.php) — 백준 1644 소수의 연속합

### 09. 병합 정렬
- [concept.php](09_merge_sort/concept.php) — 분할 정복 + 역전쌍 카운트
- [boj_1517_bubble_sort.php](09_merge_sort/boj_1517_bubble_sort.php) — 백준 1517 버블 소트 (역전쌍)

### 10. 백트래킹 (N-Queens)
- [concept.php](10_backtracking_nqueens/concept.php) — N-Queens 기본 구현
- [boj_9663_nqueens.php](10_backtracking_nqueens/boj_9663_nqueens.php) — 백준 9663 N-Queen (해시셋 최적화)
- [permutations_combinations.php](10_backtracking_nqueens/permutations_combinations.php) — 순열/조합 직접 생성

---

## 📖 각 파일의 구조

### `concept.php` (개념 파일)
1. 파일 상단 주석 — 배우는 내용 / 선수 지식 / 실행 방법
2. 개념 블록 (`// 🧩 개념 N: ...`) — 단계별 설명
3. 직접 구현 + 실행 예시
4. `assert` 자기 검증

### 기출 문제 파일 (`boj_*`, `programmers_*`)
1. 문제 번호, 제목, 문제 링크
2. "문제 요지" 를 2~3줄로 요약 (본문은 원 사이트에서 확인)
3. "핵심 아이디어" 로 풀이 방향 설명
4. `solve(...)` 또는 `solution(...)` 함수로 구현
5. 백준 형식 문제는 SAMPLE 문자열을 가짜 STDIN 으로 주입해 바로 실행 가능
6. `assert` 로 샘플 케이스 자동 검증

---

## 💡 예제 출처

- [백준 온라인 저지](https://www.acmicpc.net/)
- [프로그래머스](https://school.programmers.co.kr/)

이 저장소는 **예제 풀이 코드** 만 담고 있으며, **문제 본문은 위 사이트에서 직접 확인**하세요.

from typing import Any


def levenstein(word1: str, word2: str) -> int:
    matrix: list[Any] = [None] * (len(word1) + 1)
    matrix[0] = list(range(len(word2) + 1))

    for i in range(1, len(word1) + 1):
        matrix[i] = [0] * (len(word2) + 1)
        matrix[i][0] = i

    for i in range(1, len(word1) + 1):
        for j in range(1, len(word2) + 1):
            ins = 1 + matrix[i][j - 1]
            delete = 1 + matrix[i - 1][j]
            sub = matrix[i - 1][j - 1]

            if word1[i - 1] != word2[j - 1]:
                sub += 1

            matrix[i][j] = min(ins, delete, sub)

    return matrix[len(word1)][len(word2)]


print(levenstein("вход", "вдох"))  # 2
print(levenstein("ввход", "выдох"))  # 3
print(levenstein("муха", "слон"))  # 4

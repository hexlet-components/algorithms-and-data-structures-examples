def distance(word1: str, word2: str) -> int:
    def recursive(index1: int, index2: int) -> int:
        if index1 == len(word1) and index2 == len(word2):
            return 0

        sub_distances = []

        # Комментарии с вопросом — это конструкции с `if`
        # Алгоритм проверяет, можно ли сделать замену, вставку или удаление
        # Если можно, то код выполняется

        # Замена?
        if index1 < len(word1) and index2 < len(word2):
            if word1[index1] == word2[index2]:
                sub_distances.append(recursive(index1 + 1, index2 + 1))
            else:
                sub_distances.append(1 + recursive(index1 + 1, index2 + 1))

        # Удаление?
        if index1 < len(word1):
            sub_distances.append(1 + recursive(index1 + 1, index2))

        # Вставка?
        if index2 < len(word2):
            sub_distances.append(1 + recursive(index1, index2 + 1))

        return min(sub_distances)

    return recursive(0, 0)


print(distance("вход", "вдох"))  # 2
print(distance("ввход", "выдох"))  # 3
print(distance("муха", "слон"))  # 4

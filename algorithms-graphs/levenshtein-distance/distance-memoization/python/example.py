def fast_distance(word1: str, word2: str) -> int:
    cache = {}

    def recursive(index1: int, index2: int) -> int:
        if index1 == len(word1) and index2 == len(word2):
            return 0

        key = f"{index1}:{index2}"

        if key in cache:
            return cache[key]

        sub_distances = []

        if index1 < len(word1) and index2 < len(word2):
            if word1[index1] == word2[index2]:
                sub_distances.append(recursive(index1 + 1, index2 + 1))
            else:
                sub_distances.append(1 + recursive(index1 + 1, index2 + 1))

        if index1 < len(word1):
            sub_distances.append(1 + recursive(index1 + 1, index2))

        if index2 < len(word2):
            sub_distances.append(1 + recursive(index1, index2 + 1))

        cache[key] = min(sub_distances)

        return cache[key]

    return recursive(0, 0)


print(fast_distance("вход", "вдох"))  # 2
print(fast_distance("ввход", "выдох"))  # 3
print(fast_distance("муха", "слон"))  # 4

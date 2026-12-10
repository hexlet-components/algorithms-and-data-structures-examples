stop_words = ["ее", "на", "по", "со", "же", "браво", "всего", "я", "итого"]


def is_stop_word(stop_words: list[str], candidate: str) -> bool:
    for i in range(len(stop_words)):
        if stop_words[i] == candidate:
            return True
    return False


print(str(is_stop_word(stop_words, "итого")).lower())
print(str(is_stop_word(stop_words, "привет")).lower())

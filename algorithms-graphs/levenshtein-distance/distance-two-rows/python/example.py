def distance_rows(source: str, target: str) -> int:
    previous = list(range(len(target) + 1))
    for i in range(1, len(source) + 1):
        current = [i]
        for j in range(1, len(target) + 1):
            replace = previous[j - 1] + int(source[i - 1] != target[j - 1])
            current.append(min(previous[j] + 1, current[j - 1] + 1, replace))
        previous = current
    return previous[-1]


rows = [
    [distance_rows("cat", "cut")],
    [distance_rows("", "abc")],
    [distance_rows("same", "same")],
]
output = "\n".join(",".join(map(str, row)) for row in rows)
print(output)
assert output == "1\n3\n0"

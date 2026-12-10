def hash(s: str) -> int:
    k = 65537
    m = 2**20

    result = 0
    power = 1

    for i in range(len(s)):
        result = (result + power * ord(s[i])) % m
        power = (power * k) % m

    return result


print(hash("Мадрид"))  # 792876
print(hash("Москва"))  # 399671
print(hash("Минск"))  # 857356

def is_prime(n: int) -> bool:
    if n < 2:
        return False

    for i in range(2, n):
        if n % i == 0:
            return False
    return True


print(str(is_prime(1)).lower())  # false
print(str(is_prime(2)).lower())  # true
print(str(is_prime(15)).lower())  # false
print(str(is_prime(17)).lower())  # true
print(str(is_prime(97)).lower())  # true

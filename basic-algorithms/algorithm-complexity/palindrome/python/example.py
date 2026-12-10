def palindrome(string: str) -> bool:
    for i in range(len(string) // 2):
        if string[i] != string[len(string) - 1 - i]:
            return False
    return True


print(str(palindrome("")).lower())  # true
print(str(palindrome("a")).lower())  # true
print(str(palindrome("ab")).lower())  # false
print(str(palindrome("aha")).lower())  # true
print(str(palindrome("abba")).lower())  # true

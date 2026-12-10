const palindrome = (string) => {
  for (let i = 0; i < string.length / 2; i++) {
    if (string[i] != string[string.length - 1 - i]) {
      return false;
    }
  }

  return true;
};

console.log(palindrome("")); // true
console.log(palindrome("a")); // true
console.log(palindrome("ab")); // false
console.log(palindrome("aha")); // true
console.log(palindrome("abba")); // true

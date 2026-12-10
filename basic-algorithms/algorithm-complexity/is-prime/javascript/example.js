const isPrime = (n) => {
  if (n < 2) {
    return false;
  }

  for (let i = 2; i < n; i++) {
    if (n % i == 0) {
      return false;
    }
  }

  return true;
};

console.log(isPrime(1)); // false
console.log(isPrime(2)); // true
console.log(isPrime(15)); // false
console.log(isPrime(17)); // true
console.log(isPrime(97)); // true

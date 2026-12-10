const hash = (s) => {
  const k = 65537;
  const m = 2 ** 20;

  let result = 0;
  let power = 1;
  for (let i = 0; i < s.length; i++) {
    result = (result + power * s.charCodeAt(i)) % m;
    power = (power * k) % m;
  }

  return result;
};

console.log(hash("Мадрид")); // 792876
console.log(hash("Москва")); // 399671
console.log(hash("Минск")); // 857356

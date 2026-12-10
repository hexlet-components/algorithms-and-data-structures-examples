const fastDistance = (word1, word2) => {
  const map = new Map();

  const recursive = (index1, index2) => {
    if (index1 === word1.length && index2 === word2.length) {
      return 0;
    }

    const key = `${index1}:${index2}`;
    if (map.has(key)) {
      return map.get(key);
    }

    const subfastDistances = [];
    if (index1 < word1.length && index2 < word2.length) {
      if (word1.charAt(index1) === word2.charAt(index2)) {
        subfastDistances.push(recursive(index1 + 1, index2 + 1));
      } else {
        subfastDistances.push(1 + recursive(index1 + 1, index2 + 1));
      }
    }

    if (index1 < word1.length) {
      subfastDistances.push(1 + recursive(index1 + 1, index2));
    }

    if (index2 < word2.length) {
      subfastDistances.push(1 + recursive(index1, index2 + 1));
    }

    const result = Math.min(...subfastDistances);
    map.set(key, result);

    return result;
  };

  return recursive(0, 0);
};

console.log(fastDistance("вход", "вдох")); // 2
console.log(fastDistance("ввход", "выдох")); // 3
console.log(fastDistance("муха", "слон")); // 4

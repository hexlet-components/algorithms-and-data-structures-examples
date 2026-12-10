const distance = (word1, word2) => {
  const recursive = (index1, index2) => {
    if (index1 === word1.length && index2 === word2.length) {
      return 0;
    }

    const subDistances = [];

    // Комментарии с вопросом — это конструкции с `if`
    // Алгоритм проверяет, можно ли сделать замену, вставку или удаление
    // Если можно, то код выполняется

    // Замена?
    if (index1 < word1.length && index2 < word2.length) {
      if (word1.charAt(index1) === word2.charAt(index2)) {
        subDistances.push(recursive(index1 + 1, index2 + 1));
      } else {
        subDistances.push(1 + recursive(index1 + 1, index2 + 1));
      }
    }

    // Удаление?
    if (index1 < word1.length) {
      subDistances.push(1 + recursive(index1 + 1, index2));
    }

    // Вставка?
    if (index2 < word2.length) {
      subDistances.push(1 + recursive(index1, index2 + 1));
    }

    return Math.min(...subDistances);
  };

  return recursive(0, 0);
};

console.log(distance("вход", "вдох")); // 2
console.log(distance("ввход", "выдох")); // 3
console.log(distance("муха", "слон")); // 4

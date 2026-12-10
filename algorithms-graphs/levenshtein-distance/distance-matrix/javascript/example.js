const levenstein = (word1, word2) => {
  const matrix = new Array(word1.length + 1);
  matrix[0] = new Array(word2.length + 1);

  for (let i = 0; i <= word2.length; i += 1) {
    matrix[0][i] = i;
  }

  for (let i = 1; i <= word1.length; i += 1) {
    matrix[i] = new Array(word2.length + 1);
    matrix[i][0] = i;
  }

  for (let i = 1; i <= word1.length; i += 1) {
    for (let j = 1; j <= word2.length; j += 1) {
      const ins = 1 + matrix[i][j - 1];
      const del = 1 + matrix[i - 1][j];
      let sub = matrix[i - 1][j - 1];

      if (word1.charAt(i - 1) !== word2.charAt(j - 1)) {
        sub += 1;
      }

      matrix[i][j] = Math.min(ins, del, sub);
    }
  }

  return matrix[word1.length][word2.length];
};

console.log(levenstein("вход", "вдох")); // 2
console.log(levenstein("ввход", "выдох")); // 3
console.log(levenstein("муха", "слон")); // 4

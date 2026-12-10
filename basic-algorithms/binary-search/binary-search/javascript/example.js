const stopWords = [
  "а",
  "без",
  "ближе",
  "браво",
  "бы",
  "вам",
  "вас",
  "весь",
  "во",
  "все",
  "всего",
  "вы",
];

const isStopWord = (candidate) => {
  // индекс первого элемента области поиска
  let first = 0;
  // индекс последнего элемента области поиска
  let last = stopWords.length - 1;

  // пока область поиска не пуста
  while (first <= last) {
    // индекс среднего элемента области поиска
    const middle = Math.floor((first + last) / 2);

    if (candidate === stopWords[middle]) {
      // если нашли слово-кандидат, поиск завершается удачно
      return true;
    }

    if (candidate < stopWords[middle]) {
      // если кандидат меньше, отбрасываем правую половину
      last = middle - 1;
    } else {
      // если кандидат больше, отбрасываем левую половину
      first = middle + 1;
    }
  }

  return false;
};

console.log(isStopWord("вас"));
console.log(isStopWord("привет"));

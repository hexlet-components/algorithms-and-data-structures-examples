const stopWords = ["ее", "на", "по", "со", "же", "браво", "всего", "я", "итого"];

const isStopWord = (candidate) => {
  for (let i = 0; i < stopWords.length; i += 1) {
    if (stopWords[i] === candidate) {
      return true;
    }
  }

  return false;
};

console.log(isStopWord("итого"));
console.log(isStopWord("привет"));

const distanceRows = (source, target) => {
  let previous = Array.from({ length: target.length + 1 }, (_, j) => j);
  for (let i = 1; i <= source.length; i++) {
    const current = [i];
    for (let j = 1; j <= target.length; j++) {
      const replace = previous[j - 1] + Number(source[i - 1] !== target[j - 1]);
      current.push(Math.min(previous[j] + 1, current[j - 1] + 1, replace));
    }
    previous = current;
  }
  return previous[target.length];
};

const rows = [
  [distanceRows("cat", "cut")],
  [distanceRows("", "abc")],
  [distanceRows("same", "same")],
];
const output = rows.map((row) => row.join(",")).join("\n");
console.log(output);
if (output !== "1\n3\n0") {
  throw new Error("Unexpected result");
}

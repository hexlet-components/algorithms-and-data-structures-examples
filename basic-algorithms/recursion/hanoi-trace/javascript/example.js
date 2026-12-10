const hanoiTrace = (height, start, to, trace) => {
  trace.push(`enter ${height} ${start} ${to}`);
  if (height === 1) {
    trace.push(`move ${start} ${to}`);
  } else {
    const temporary = 6 - start - to;
    hanoiTrace(height - 1, start, temporary, trace);
    trace.push(`move ${start} ${to}`);
    hanoiTrace(height - 1, temporary, to, trace);
  }
  trace.push(`leave ${height} ${start} ${to}`);
};

const lines = [];
hanoiTrace(2, 1, 2, lines);
console.log(lines.join("\n"));

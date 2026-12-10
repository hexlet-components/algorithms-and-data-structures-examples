class Graph {
  constructor(vertices) {
    this.vertices = vertices;
    this.size = vertices.length;
    this.edges = Array.from({ length: this.size }, () => Array(this.size).fill(false));
  }

  addEdge(value1, value2) {
    const row = this.vertices.indexOf(value1);
    const column = this.vertices.indexOf(value2);

    if (row === -1 || column === -1) {
      throw new Error("One or both vertices not found");
    }

    this.edges[row][column] = true;
  }

  findCycle() {
    const WHITE = 0;
    const GRAY = 1;
    const BLACK = 2;

    const colors = Array(this.size).fill(WHITE);

    const visit = (i, path = []) => {
      if (colors[i] === GRAY) {
        return [this.vertices[i]]; // старт цикла
      }

      if (colors[i] === BLACK) {
        return null;
      }

      colors[i] = GRAY;

      for (let j = 0; j < this.size; j++) {
        if (this.edges[i][j]) {
          const result = visit(j, [...path, this.vertices[i]]);
          if (Array.isArray(result)) {
            // замкнуть цикл, если мы вернулись к стартовой вершине
            if (result[0] === this.vertices[i]) {
              return result;
            }
            return [...result, this.vertices[i]];
          }
        }
      }

      colors[i] = BLACK;
      return null;
    };

    for (let i = 0; i < this.size; i++) {
      const result = visit(i);
      if (Array.isArray(result)) {
        return result.reverse(); // чтобы путь шел по порядку
      }
    }

    return null; // цикла нет
  }
}

const graph = new Graph(["0", "1", "2", "3", "4", "5", "6"]);
graph.addEdge("0", "1");
graph.addEdge("1", "2");
graph.addEdge("1", "5");
graph.addEdge("2", "3");
graph.addEdge("2", "4");
graph.addEdge("5", "6");
graph.addEdge("6", "0");

const cycle = graph.findCycle(); // [ '1', '5', '6', '0' ];
console.log(cycle.join(","));

class Vertex {
  constructor(value) {
    this.value = value;
    this.adjacentVertices = [];
  }

  addLink(vertex) {
    if (!this.isLinked(vertex)) {
      this.adjacentVertices.push(vertex);
      vertex.adjacentVertices.push(this);
    }
  }

  isLinked(vertex) {
    return this.adjacentVertices.includes(vertex);
  }
}

class Graph {
  vertices = [];

  getVertex(value) {
    return this.vertices.find((x) => x.value === value);
  }

  addVertex(value) {
    if (this.getVertex(value) === undefined) {
      this.vertices.push(new Vertex(value));
    }
  }

  addEdge(value1, value2) {
    const vertex1 = this.getVertex(value1);
    const vertex2 = this.getVertex(value2);
    if (vertex1 !== undefined && vertex2 !== undefined) {
      vertex1.addLink(vertex2);
    }
  }
}

const graph = new Graph();

graph.addVertex("Москва");
graph.addVertex("Санкт Петербург");
graph.addVertex("Калининград");
graph.addVertex("Омск");
graph.addVertex("Новосибирск");
graph.addVertex("Якутск");

graph.addEdge("Санкт Петербург", "Калининград");
graph.addEdge("Калининград", "Москва");
graph.addEdge("Калининград", "Якутск");
graph.addEdge("Москва", "Якутск");
graph.addEdge("Москва", "Омск");
graph.addEdge("Москва", "Новосибирск");
graph.addEdge("Омск", "Новосибирск");

const races = graph.getVertex("Новосибирск").adjacentVertices;
console.log(races[0].value); // => 'Москва'

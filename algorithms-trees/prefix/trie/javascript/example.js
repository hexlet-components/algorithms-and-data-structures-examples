class Trie {
  constructor(key, parent = null) {
    this.key = key;
    this.children = {};
    this.parent = parent;
    this.end = false;
  }

  getWord() {
    let output = [];
    let node = this;

    while (node.parent !== null) {
      output.unshift(node.key);
      node = node.parent;
    }
    return output.join("");
  }

  contains(word) {
    let node = this;
    for (let i = 0; i < word.length; i++) {
      if (node.children[word[i]]) {
        node = node.children[word[i]];
      } else {
        return false;
      }
    }
    return node.end;
  }

  insert(word) {
    let node = this;
    for (let i = 0; i < word.length; i++) {
      if (!node.children[word[i]]) {
        node.children[word[i]] = new Trie(word[i], node);
      }
      node = node.children[word[i]];
      if (i === word.length - 1) {
        node.end = true;
      }
    }
  }

  remove(word) {
    let node = this;
    const findWord = (node, word, index) => {
      if (index === word.length) {
        if (!node.end) {
          return false;
        }
        node.end = false;
        return Object.keys(node.children).length === 0;
      }
      if (!node.children[word[index]]) {
        return false;
      }
      if (findWord(node.children[word[index]], word, index + 1)) {
        delete node.children[word[index]];
        return !node.end && Object.keys(node.children).length === 0;
      }
      return false;
    };
    findWord(node, word, 0);
  }

  findPrefix(prefix) {
    let node = this;
    for (const char of prefix) {
      if (!node.children[char]) {
        return null;
      }
      node = node.children[char];
    }
    return node;
  }
}

const trie = new Trie("");
trie.insert("car");
trie.insert("cart");
console.log(trie.findPrefix("ca").getWord());
console.log(trie.findPrefix("car").getWord());
console.log(
  Number(trie.contains("ca")),
  Number(trie.contains("car")),
  Number(trie.contains("cart")),
);
trie.remove("car");
trie.remove("dog");
console.log(Number(trie.contains("car")), Number(trie.contains("cart")));
console.log(trie.findPrefix("cart").getWord());

from LinkedList import LinkedList


class Hash:
    def __init__(self):
        self.table = []
        self.count = 0

    def hash(self, s):
        k = 65537
        m = 2**20

        result = 0
        power = 1

        for i in range(len(s)):
            result = (result + power * ord(s[i])) % m
            power = (power * k) % m

        return result

    def calculate_index(self, table, key):
        return self.hash(key) % len(table)

    def rebuild_table_if_need(self):
        if len(self.table) == 0:
            self.table = [None for _ in range(128)]
        else:
            load_factor = self.count / len(self.table)

            if load_factor >= 0.8:
                new_table = [None for _ in range(len(self.table) * 2)]

                for list_ in self.table:
                    if list_ is None:
                        continue
                    node = list_.head
                    while node is not None:
                        pair = node.value
                        new_index = self.calculate_index(new_table, pair["key"])
                        if new_table[new_index] is None:
                            new_table[new_index] = LinkedList()

                        new_table[new_index].append(pair)
                        node = node.next

                self.table = new_table

    def set(self, key, value):
        self.rebuild_table_if_need()
        index = self.calculate_index(self.table, key)

        if self.table[index] is None:
            self.table[index] = LinkedList()

        node = self.table[index].head
        while node is not None:
            if node.value["key"] == key:
                node.value["value"] = value
                return
            node = node.next

        self.table[index].append({"key": key, "value": value})
        self.count += 1

    def get(self, key):
        if not self.table:
            return None
        index = self.calculate_index(self.table, key)

        if self.table[index] is None:
            return None

        node = self.table[index].head
        while node is not None:
            pair = node.value
            if pair["key"] == key:
                return pair["value"]
            node = node.next

        return None


table = Hash()
for i in range(150):
    table.set(f"key{i}", i)
table.set("key7", 700)
print(table.get("key7"))  # 700
print(table.get("key42"))  # 42
print(table.get("key149"))  # 149
print(table.get("missing") or "none")  # none

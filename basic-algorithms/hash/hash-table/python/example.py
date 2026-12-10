from typing import Any

from LinkedList import LinkedList


class Hash:
    def __init__(self) -> None:
        self.table: list[LinkedList[dict[str, Any]] | None] = []
        self.count = 0

    def hash(self, s: str) -> int:
        k = 65537
        m = 2**20

        result = 0
        power = 1

        for i in range(len(s)):
            result = (result + power * ord(s[i])) % m
            power = (power * k) % m

        return result

    def calculate_index(
        self, table: list[LinkedList[dict[str, Any]] | None], key: str
    ) -> int:
        return self.hash(key) % len(table)

    def rebuild_table_if_need(self) -> None:
        if len(self.table) == 0:
            self.table = [None for _ in range(128)]
        else:
            load_factor = self.count / len(self.table)

            if load_factor >= 0.8:
                new_table: list[LinkedList[dict[str, Any]] | None] = [
                    None for _ in range(len(self.table) * 2)
                ]

                for list_ in self.table:
                    if list_ is None:
                        continue
                    node = list_.head
                    while node is not None:
                        pair = node.value
                        new_index = self.calculate_index(new_table, pair["key"])
                        bucket = new_table[new_index]
                        if bucket is None:
                            bucket = LinkedList()
                            new_table[new_index] = bucket

                        bucket.append(pair)
                        node = node.next

                self.table = new_table

    def set(self, key: str, value: int) -> None:
        self.rebuild_table_if_need()
        index = self.calculate_index(self.table, key)

        bucket = self.table[index]
        if bucket is None:
            bucket = LinkedList()
            self.table[index] = bucket

        node = bucket.head
        while node is not None:
            if node.value["key"] == key:
                node.value["value"] = value
                return
            node = node.next

        bucket.append({"key": key, "value": value})
        self.count += 1

    def get(self, key: str) -> int | None:
        if not self.table:
            return None
        index = self.calculate_index(self.table, key)

        bucket = self.table[index]
        if bucket is None:
            return None

        node = bucket.head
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

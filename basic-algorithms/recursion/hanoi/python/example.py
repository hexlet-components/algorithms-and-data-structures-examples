def hanoi(height: int, start: int, to: int) -> None:
    if height == 1:
        print(f"с {start} на {to}")
        return

    temporary = 6 - start - to
    hanoi(height - 1, start, temporary)
    print(f"с {start} на {to}")
    hanoi(height - 1, temporary, to)


hanoi(4, 1, 2)
# => с 1 на 3
# => с 1 на 2
# => с 3 на 2
# => с 1 на 3
# => с 2 на 1
# => с 2 на 3
# => с 1 на 3
# => с 1 на 2
# => с 3 на 2
# => с 3 на 1
# => с 2 на 1
# => с 3 на 2
# => с 1 на 3
# => с 1 на 2
# => с 3 на 2

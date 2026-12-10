from __future__ import annotations


def hanoi_trace(height: int, start: int, to: int, trace: list[str]) -> None:
    trace.append(f"enter {height} {start} {to}")
    if height == 1:
        trace.append(f"move {start} {to}")
    else:
        temporary = 6 - start - to
        hanoi_trace(height - 1, start, temporary, trace)
        trace.append(f"move {start} {to}")
        hanoi_trace(height - 1, temporary, to, trace)
    trace.append(f"leave {height} {start} {to}")


lines: list[str] = []
hanoi_trace(2, 1, 2, lines)
print("\n".join(lines))

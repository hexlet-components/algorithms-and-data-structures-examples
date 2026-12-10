def hanoi_trace(height, start, to, trace)
  trace << "enter #{height} #{start} #{to}"
  if height == 1
    trace << "move #{start} #{to}"
  else
    temporary = 6 - start - to
    hanoi_trace(height - 1, start, temporary, trace)
    trace << "move #{start} #{to}"
    hanoi_trace(height - 1, temporary, to, trace)
  end
  trace << "leave #{height} #{start} #{to}"
end

lines = []
hanoi_trace(2, 1, 2, lines)
puts lines

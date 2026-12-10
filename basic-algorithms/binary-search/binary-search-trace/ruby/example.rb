def trace_search(items, target, trace)
  first = 0
  last = items.length - 1
  while first <= last
    middle = first + (last - first) / 2
    trace << "#{first} #{last} #{middle} #{items[middle]}"
    return middle if items[middle] == target

    if items[middle] < target
      first = middle + 1
    else
      last = middle - 1
    end
  end
  -1
end

lines = []
items = %w[ant bee cat dog fox]
lines << trace_search(items, 'dog', lines).to_s
lines << trace_search(items, 'cow', lines).to_s
lines << trace_search([], 'dog', lines).to_s
puts lines

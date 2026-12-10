def remove_duplicates(items)
  visited = Set.new
  i = 0

  while i < items.size
    if visited.include?(items[i])
      items.delete_at(i)
      i -= 1
    else
      visited.add(items[i])
    end

    i += 1
  end
end

items = [3, 1, 3, 2, 1, 3, 4, 2]
remove_duplicates(items)
puts items.join(' ')

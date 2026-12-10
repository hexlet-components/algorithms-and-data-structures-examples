def bubble_count(items)
  comparisons = 0
  (items.length - 1).downto(1) do |last|
    swapped = false
    last.times do |i|
      comparisons += 1
      if items[i] > items[i + 1]
        items[i], items[i + 1] = items[i + 1], items[i]
        swapped = true
      end
    end
    break unless swapped
  end
  comparisons
end

lines = []
[[1, 2, 3, 4], [4, 3, 2, 1], [2, 1, 2, 1]].each do |items|
  lines << bubble_count(items).to_s
end
puts lines

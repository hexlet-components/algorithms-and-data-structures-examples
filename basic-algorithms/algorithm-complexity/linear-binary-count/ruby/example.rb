def linear_count(items, target)
  checks = 0
  items.each do |value|
    checks += 1
    break if value == target
  end
  checks
end

def binary_count(items, target)
  first = 0
  last = items.length - 1
  checks = 0
  while first <= last
    middle = first + (last - first) / 2
    checks += 1
    break if items[middle] == target

    if items[middle] < target
      first = middle + 1
    else
      last = middle - 1
    end
  end
  checks
end

lines = []
[8, 16, 32].each do |size|
  items = (0...size).to_a
  lines << "#{size} #{linear_count(items, size)} #{binary_count(items, size)}"
end
puts lines

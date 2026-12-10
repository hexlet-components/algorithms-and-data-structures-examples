def partition(items, left, right, pivot)
  loop do
    left += 1 while items[left] < pivot
    right -= 1 while items[right] > pivot

    return right + 1 if left >= right

    items[left], items[right] = items[right], items[left]

    left += 1
    right -= 1
  end
end

def sort(items, left, right)
  length = right - left + 1

  return if length < 2

  pivot = items[left]

  split_index = partition(items, left, right, pivot)

  sort(items, left, split_index - 1)
  sort(items, split_index, right)
end

def quick_sort(items)
  sort(items, 0, items.size - 1)
end

items = [86, 66, 44, 77, 56, 64, 76, 39, 32, 93, 33, 54, 63, 96, 5, 41, 20, 58, 55, 28]
quick_sort(items)
puts items.join(' ')

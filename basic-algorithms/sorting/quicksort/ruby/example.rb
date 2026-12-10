def partition(items, left, right, pivot)
  loop do
    left += 1 while items[left] < pivot

    right -= 1 while items[right] > pivot

    return right + 1 if left >= right

    temporary = items[left]
    items[left] = items[right]
    items[right] = temporary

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

def quicksort(items)
  sort(items, 0, items.size - 1)
end

items = [57, 10, 52, 43, 55, 93, 34, 24, 99]
quicksort(items)
puts items.inspect # => [10, 24, 34, 43, 52, 55, 57, 93, 99]

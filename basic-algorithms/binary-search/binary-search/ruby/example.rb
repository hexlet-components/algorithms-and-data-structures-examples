STOP_WORDS = ['а', 'без', 'ближе', 'браво', 'бы', 'вам', 'вас', 'весь', 'во', 'все', 'всего', 'вы'].freeze

def stop_word?(candidate)
  # индекс первого элемента области поиска
  first = 0
  # индекс последнего элемента области поиска
  last = STOP_WORDS.size - 1

  # пока область поиска не пуста
  while first <= last
    # индекс среднего элемента области поиска
    middle = (first + last) / 2

    # если нашли слово-кандидат, поиск завершается удачно
    return true if candidate == STOP_WORDS[middle]

    if candidate < STOP_WORDS[middle]
      # если кандидат меньше, отбрасываем правую половину
      last = middle - 1
    else
      # если кандидат больше, отбрасываем левую половину
      first = middle + 1
    end
  end

  false
end

puts stop_word?('вас')
puts stop_word?('привет')

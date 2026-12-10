require_relative 'LinkedList'

capitals = Array.new(100)

set_capital = lambda do |year, city|
  index = year % capitals.size

  capitals[index] = LinkedList.new if capitals[index].nil?

  capitals[index].append({ key: year, value: city })
end

get_capital = lambda do |year|
  index = year % capitals.size

  return nil if capitals[index].nil?

  node = capitals[index].head
  while node
    pair = node.value
    return pair[:value] if pair[:key] == year

    node = node.next
  end

  nil
end

set_capital.call(881, 'Вена')
set_capital.call(1237, 'Берлин')
set_capital.call(1323, 'Вильнюс')
set_capital.call(1614, 'Тирана')
set_capital.call(1167, 'Копенгаген')
set_capital.call(963, 'Люксембург')
set_capital.call(1067, 'Минск')
set_capital.call(1191, 'Дублин')
set_capital.call(1275, 'Амстердам')
set_capital.call(752, 'Ватикан')
set_capital.call(1786, 'Рейкьявик')
set_capital.call(1200, 'Варшава')
set_capital.call(1872, 'Будапешт')
set_capital.call(856, 'Мадрид')
set_capital.call(1147, 'Москва')
puts get_capital.call(1167) # Копенгаген
puts get_capital.call(1067) # Минск
puts get_capital.call(1191) # Дублин
puts get_capital.call(1999) || 'none' # none

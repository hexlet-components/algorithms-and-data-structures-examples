products = [
  { name: 'Телевизор', price: 100_000, rating: 9.1 },
  { name: 'Холодильник', price: 20_000, rating: 8.3 },
  { name: 'Пылесос', price: 14_000, rating: 7.5 },
  { name: 'Стиральная машина', price: 30_000, rating: 9.2 },
  { name: 'Миелофон', price: 200_000, rating: 8.7 },
  { name: 'Микроволновка', price: 7000, rating: 8.2 },
  { name: 'Проигрыватель', price: 20_000, rating: 9.0 },
  { name: 'Посудомоечная машина', price: 80_000, rating: 7.8 },
  { name: 'Мультиварка', price: 5000, rating: 7.1 },
]

def compare_by_price(item1, item2)
  if item1[:price] < item2[:price]
    -1
  elsif item1[:price] == item2[:price]
    0
  else
    1
  end
end

def compare_by_rating(item1, item2)
  if item1[:rating] < item2[:rating]
    -1
  elsif item1[:rating] == item2[:rating]
    0
  else
    1
  end
end

def bubble_sort(items, comparator)
  (items.size - 1).downto(1) do |limit|
    (0...limit).each do |i|
      next if comparator.call(items[i], items[i + 1]) <= 0

      temporary = items[i]
      items[i] = items[i + 1]
      items[i + 1] = temporary
    end
  end
end

bubble_sort(products, method(:compare_by_price))
puts products.map { |product| product[:name] }.join(', ')

bubble_sort(products, method(:compare_by_rating))
puts products.map { |product| product[:name] }.join(', ')

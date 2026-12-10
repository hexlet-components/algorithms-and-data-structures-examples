def backpack(valuables, max_weight)
  seen = []
  result = { names: [], sum_price: 0.0, sum_weight: 0 }

  bruteforce = lambda do |sum_price, sum_weight|
    is_leaf = true

    valuables.each do |val|
      next if seen.include?(val)
      next if val[:weight] + sum_weight > max_weight

      is_leaf = false
      seen.push(val)
      bruteforce.call(sum_price + val[:price], sum_weight + val[:weight])
      seen.pop
    end

    if is_leaf && sum_price >= result[:sum_price]
      result[:sum_price] = sum_price
      result[:sum_weight] = sum_weight
      result[:names] = seen.map { |val| val[:name] }
    end
  end

  bruteforce.call(0.0, 0.0)

  result
end

valuables = [
  { name: 'Корона', weight: 1.5, price: 150_000 },
  { name: 'Кувшинчик', weight: 4, price: 60_000 },
  { name: 'Кувшин', weight: 8, price: 80_000 },
  { name: 'Шкатулка', weight: 2, price: 40_000 },
  { name: 'Сундучок', weight: 8, price: 90_000 },
  { name: 'Сундук', weight: 12, price: 120_000 },
  { name: 'Диадема', weight: 1.2, price: 70_000 },
  { name: 'Горшок с монетами', weight: 3, price: 40_000 },
  { name: 'Сабля', weight: 8, price: 90_000 },
  { name: 'Скипетр', weight: 6, price: 30_000 },
]

decision = backpack(valuables, 20)
puts decision[:names].join(',')
puts decision[:sum_price].to_i
puts decision[:sum_weight]
# {
#   names: [
#     'Сабля',
#     'Горшок с монетами',
#     'Диадема',
#     'Шкатулка',
#     'Кувшинчик',
#     'Корона'
#   ],
#   sum_price: 450000,
#   sum_weight: 19.7
# }

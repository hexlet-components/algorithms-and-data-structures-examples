# имя hash занято: Object#hash участвует в работе штатных хешей языка
def string_hash(s)
  k = 65_537
  m = 2**20

  result = 0
  power = 1

  s.each_char do |char|
    result = (result + power * char.ord) % m
    power = (power * k) % m
  end

  result
end

puts string_hash('Мадрид') # 792876
puts string_hash('Москва') # 399671
puts string_hash('Минск') # 857356

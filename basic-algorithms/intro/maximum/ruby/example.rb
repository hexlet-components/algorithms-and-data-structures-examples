def maximum(values)
  best = values[0]
  values.each do |value|
    best = value if value > best
  end
  best
end

puts maximum([47, 19, 82, 35])

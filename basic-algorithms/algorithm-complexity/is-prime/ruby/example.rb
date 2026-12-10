def prime?(n)
  return false if n < 2

  (2...n).each do |i|
    return false if (n % i).zero?
  end

  true
end

puts prime?(1) # false
puts prime?(2) # true
puts prime?(15) # false
puts prime?(17) # true
puts prime?(97) # true

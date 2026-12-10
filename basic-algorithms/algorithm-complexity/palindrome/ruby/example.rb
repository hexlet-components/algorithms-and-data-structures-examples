def palindrome?(string)
  (0...string.size / 2).each do |i|
    return false if string[i] != string[string.size - 1 - i]
  end

  true
end

puts palindrome?('') # true
puts palindrome?('a') # true
puts palindrome?('ab') # false
puts palindrome?('aha') # true
puts palindrome?('abba') # true

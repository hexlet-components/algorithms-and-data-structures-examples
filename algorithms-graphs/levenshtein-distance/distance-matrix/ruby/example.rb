def levenstein(word1, word2)
  matrix = Array.new(word1.size + 1)
  matrix[0] = (0..word2.size).to_a

  (1..word1.size).each do |i|
    matrix[i] = Array.new(word2.size + 1, 0)
    matrix[i][0] = i
  end

  (1..word1.size).each do |i|
    (1..word2.size).each do |j|
      ins = 1 + matrix[i][j - 1]
      del = 1 + matrix[i - 1][j]
      sub = matrix[i - 1][j - 1]

      sub += 1 if word1[i - 1] != word2[j - 1]

      matrix[i][j] = [ins, del, sub].min
    end
  end

  matrix[word1.size][word2.size]
end

puts levenstein("вход", "вдох") # 2
puts levenstein("ввход", "выдох") # 3
puts levenstein("муха", "слон") # 4

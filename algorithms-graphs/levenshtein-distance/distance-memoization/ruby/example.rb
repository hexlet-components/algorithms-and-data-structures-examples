def fast_distance(word1, word2)
  cache = {}

  recursive = lambda do |index1, index2|
    return 0 if index1 == word1.size && index2 == word2.size

    key = "#{index1}:#{index2}"

    return cache[key] if cache.key?(key)

    sub_distances = []

    if index1 < word1.size && index2 < word2.size
      if word1[index1] == word2[index2]
        sub_distances.push(recursive.call(index1 + 1, index2 + 1))
      else
        sub_distances.push(1 + recursive.call(index1 + 1, index2 + 1))
      end
    end

    sub_distances.push(1 + recursive.call(index1 + 1, index2)) if index1 < word1.size
    sub_distances.push(1 + recursive.call(index1, index2 + 1)) if index2 < word2.size

    cache[key] = sub_distances.min
  end

  recursive.call(0, 0)
end

puts fast_distance("вход", "вдох") # 2
puts fast_distance("ввход", "выдох") # 3
puts fast_distance("муха", "слон") # 4

def distance(word1, word2)
  recursive = lambda do |index1, index2|
    return 0 if index1 == word1.size && index2 == word2.size

    sub_distances = []

    # Комментарии с вопросом — это конструкции с `if`
    # Алгоритм проверяет, можно ли сделать замену, вставку или удаление
    # Если можно, то код выполняется

    # Замена?
    if index1 < word1.size && index2 < word2.size
      if word1[index1] == word2[index2]
        sub_distances.push(recursive.call(index1 + 1, index2 + 1))
      else
        sub_distances.push(1 + recursive.call(index1 + 1, index2 + 1))
      end
    end

    # Удаление?
    sub_distances.push(1 + recursive.call(index1 + 1, index2)) if index1 < word1.size

    # Вставка?
    sub_distances.push(1 + recursive.call(index1, index2 + 1)) if index2 < word2.size

    sub_distances.min
  end

  recursive.call(0, 0)
end

puts distance("вход", "вдох") # 2
puts distance("ввход", "выдох") # 3
puts distance("муха", "слон") # 4

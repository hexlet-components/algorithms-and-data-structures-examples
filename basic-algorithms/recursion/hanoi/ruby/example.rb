def hanoi(height, from, to)
  if height == 1
    puts "с #{from} на #{to}"
    return
  end

  temporary = 6 - from - to
  hanoi(height - 1, from, temporary)
  puts "с #{from} на #{to}"
  hanoi(height - 1, temporary, to)
end

hanoi(4, 1, 2)
# => с 1 на 3
# => с 1 на 2
# => с 3 на 2
# => с 1 на 3
# => с 2 на 1
# => с 2 на 3
# => с 1 на 3
# => с 1 на 2
# => с 3 на 2
# => с 3 на 1
# => с 2 на 1
# => с 3 на 2
# => с 1 на 3
# => с 1 на 2
# => с 3 на 2

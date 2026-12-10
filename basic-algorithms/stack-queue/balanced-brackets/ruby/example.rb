def balanced(text)
  stack = []
  opening = '([{'
  closing = ')]}'
  text.each_char do |character|
    if opening.include?(character)
      stack << character
    else
      index = closing.index(character)
      return false if index.nil? || stack.empty? || stack.pop != opening[index]
    end
  end
  stack.empty?
end

lines = []
['([])', '([)]', '(', ''].each do |text|
  lines << (balanced(text) ? '1' : '0')
end
puts lines

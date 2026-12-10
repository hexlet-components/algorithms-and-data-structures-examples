class Stack
  def initialize
    @items = []
  end

  def push(value)
    @items.push(value)
  end

  def pop
    @items.pop
  end

  def empty?
    @items.empty?
  end
end

stack = Stack.new
expression = '3 2 + 4 5 + *'
lexems = expression.split(' ')
lexems.each do |lexem|
  case lexem
  when '+'
    b = stack.pop
    a = stack.pop
    stack.push(a + b)
  when '-'
    b = stack.pop
    a = stack.pop
    stack.push(a - b)
  when '*'
    b = stack.pop
    a = stack.pop
    stack.push(a * b)
  when '/'
    b = stack.pop
    a = stack.pop
    stack.push(a / b)
  else
    stack.push(lexem.to_f)
  end
end

puts stack.pop.to_i # 45

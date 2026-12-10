require_relative 'LinkedList'

class Stack
  def initialize
    @items = LinkedList.new
  end

  def push(value)
    @items.add(value)
  end

  def pop
    @items.remove
  end

  def empty?
    @items.head.nil?
  end
end

stack = Stack.new
stack.push(1)
stack.push(2)
stack.push(3)
puts stack.pop # 3
puts stack.pop # 2
puts stack.empty? ? 'empty' : 'not empty' # not empty
puts stack.pop # 1
puts stack.empty? ? 'empty' : 'not empty' # empty

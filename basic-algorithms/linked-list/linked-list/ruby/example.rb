class LinkedListNode
  attr_accessor :value, :next

  def initialize(value, next_node = nil)
    @value = value
    @next = next_node
  end
end

class LinkedList
  attr_accessor :head

  def initialize
    @head = nil
  end

  def add(value)
    @head = LinkedListNode.new(value, @head)
  end

  def insert(index, value)
    if @head.nil?
      @head = LinkedListNode.new(value, nil)
    elsif index.zero?
      add(value)
    else
      current = @head

      while !current.next.nil? && index > 1
        current = current.next
        index -= 1
      end

      current.next = LinkedListNode.new(value, current.next)
    end
  end

  def contains?(value)
    current = @head

    while current
      return true if current.value == value

      current = current.next
    end

    false
  end

  def length
    result = 0
    current = @head

    while current
      result += 1
      current = current.next
    end

    result
  end

  def remove
    return nil if @head.nil?

    value = @head.value
    @head = @head.next

    value
  end

  def remove_at(index)
    if @head.nil?
      nil
    elsif index.zero? || @head.next.nil?
      remove
    else
      current = @head

      while !current.next.next.nil? && index > 1
        current = current.next
        index -= 1
      end

      value = current.next.value
      current.next = current.next.next

      value
    end
  end
end

list = LinkedList.new
list.add(3)
list.add(12)
list.add(8)
list.add(5)
puts "length #{list.length}"
puts "contains 12 #{list.contains?(12)}"
puts "contains 7 #{list.contains?(7)}"
list.insert(2, 10)
list.insert(0, 1)
list.insert(9, 7)
puts "length #{list.length}"
puts "removeAt 2 #{list.remove_at(2)}"
puts "removeAt 9 #{list.remove_at(9)}"
puts "remove #{list.remove}"
puts "remove #{list.remove}"
puts "length #{list.length}"

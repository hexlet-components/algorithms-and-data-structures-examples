class DoublyLinkedListNode
  attr_accessor :value, :previous, :next

  def initialize(value, previous_node = nil, next_node = nil)
    @value = value
    @previous = previous_node
    @next = next_node
  end
end

class DoublyLinkedList
  attr_accessor :head, :tail

  def initialize
    @head = nil
    @tail = nil
  end

  def insert_begin(value)
    if @head.nil?
      node = DoublyLinkedListNode.new(value, nil, nil)
      @head = node
      @tail = node
    else
      node = DoublyLinkedListNode.new(value, nil, @head)
      @head.previous = node
      @head = node
    end
  end

  def insert_end(value)
    if @tail.nil?
      node = DoublyLinkedListNode.new(value, nil, nil)
      @tail = node
      @head = node
    else
      node = DoublyLinkedListNode.new(value, @tail, nil)
      @tail.next = node
      @tail = node
    end
  end

  def remove_begin
    return nil if @head.nil?

    result = @head.value

    if @head == @tail
      @head = nil
      @tail = nil
    else
      @head = @head.next
      @head.previous = nil
    end

    result
  end

  def fore
    Enumerator.new do |yielder|
      current = @head

      while current
        yielder << current.value

        current = current.next
      end
    end
  end
end

def sum(items)
  result = 0

  items.each do |item|
    result += item
  end

  result
end

list = DoublyLinkedList.new
list.insert_begin(1)
list.insert_begin(2)
list.insert_begin(3)
list.insert_begin(4)

puts sum(list.fore) # => 10

list.insert_end(5)
puts "tail #{list.tail.value}"
puts "sum #{sum(list.fore)}"
puts "removeBegin #{list.remove_begin}"
puts "removeBegin #{list.remove_begin}"
puts "sum #{sum(list.fore)}"
puts "removeBegin #{list.remove_begin}"
puts "removeBegin #{list.remove_begin}"
puts "removeBegin #{list.remove_begin}"
puts "empty #{list.head.nil? && list.tail.nil? ? 'yes' : 'no'}"

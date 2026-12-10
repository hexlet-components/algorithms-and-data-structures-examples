class DemoNode
  attr_accessor :value, :previous, :next

  def initialize(value, previous = nil)
    @value = value
    @previous = previous
    @next = nil
  end
end

class DemoList
  attr_accessor :head, :tail

  def initialize
    @head = @tail = nil
  end

  def remove_first
    return -1 if @head.nil?

    removed = @head
    @head = removed.next
    if @head.nil?
      @tail = nil
    else
      @head.previous = nil
    end
    removed.next = nil
    removed.value
  end
end

lines = []
items = DemoList.new
items.head = DemoNode.new(10)
items.tail = DemoNode.new(20, items.head)
items.head.next = items.tail
lines << items.remove_first.to_s
lines << "#{items.head.value} #{items.tail.value}"
raise 'previous' unless items.head.previous.nil?

lines << items.remove_first.to_s << items.remove_first.to_s
lines << (items.head.nil? && items.tail.nil? ? 'empty' : 'broken')
puts lines

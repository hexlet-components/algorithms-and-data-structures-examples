class DemoNode
  attr_accessor :value, :next

  def initialize(value, next_node = nil)
    @value = value
    @next = next_node
  end
end

def remove_after(previous)
  removed = previous.next
  return nil if removed.nil?

  previous.next = removed.next
  removed.next = nil
  removed
end

lines = []
head = DemoNode.new(10, DemoNode.new(20, DemoNode.new(30)))
removed = remove_after(head)
lines << removed.value.to_s
lines << "#{head.value} #{head.next.value}"
lines << (removed.next.nil? ? 'detached' : 'linked')
lines << (remove_after(head.next).nil? ? 'none' : 'removed')
puts lines

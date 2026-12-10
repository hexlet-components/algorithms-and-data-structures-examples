class DemoEntry
  attr_accessor :key, :value, :next

  def initialize(key, value, next_node = nil)
    @key = key
    @value = value
    @next = next_node
  end
end

def lookup(buckets, key)
  current = buckets[key % buckets.length]
  until current.nil?
    return current.value if current.key == key

    current = current.next
  end
  'none'
end

lines = []
buckets = Array.new(4)
buckets[1] = DemoEntry.new(1, 'one', DemoEntry.new(5, 'five', DemoEntry.new(9, 'nine')))
[5, 13, 2].each { |key| lines << lookup(buckets, key) }
puts lines

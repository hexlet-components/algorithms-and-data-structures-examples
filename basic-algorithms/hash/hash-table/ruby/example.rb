require_relative 'LinkedList'

# класс нельзя назвать Hash: объявление переоткрыло бы класс ядра языка
class HashTable
  def initialize
    @table = []
    @count = 0
  end

  def string_hash(s)
    k = 65_537
    m = 2**20

    result = 0
    power = 1

    s.each_char do |char|
      result = (result + power * char.ord) % m
      power = (power * k) % m
    end

    result
  end

  def calculate_index(table, key)
    string_hash(key) % table.size
  end

  def rebuild_table_if_need
    if @table.empty?
      @table = Array.new(128)
      return
    end

    load_factor = @count.to_f / @table.size

    return if load_factor < 0.8

    new_table = Array.new(@table.size * 2)

    @table.compact.each do |list|
      node = list.head
      while node
        pair = node.value
        new_index = calculate_index(new_table, pair[:key])

        new_table[new_index] = LinkedList.new if new_table[new_index].nil?

        new_table[new_index].append(pair)
        node = node.next
      end
    end

    @table = new_table
  end

  def set(key, value)
    rebuild_table_if_need

    index = calculate_index(@table, key)

    @table[index] = LinkedList.new if @table[index].nil?

    node = @table[index].head
    while node
      if node.value[:key] == key
        node.value[:value] = value
        return
      end
      node = node.next
    end

    @table[index].append({ key: key, value: value })
    @count += 1
  end

  def get(key)
    return nil if @table.empty?

    index = calculate_index(@table, key)

    return nil if @table[index].nil?

    node = @table[index].head
    while node
      pair = node.value
      return pair[:value] if pair[:key] == key

      node = node.next
    end

    nil
  end
end

table = HashTable.new
150.times { |i| table.set("key#{i}", i) }
table.set('key7', 700)
puts table.get('key7') # 700
puts table.get('key42') # 42
puts table.get('key149') # 149
puts table.get('missing') || 'none' # none

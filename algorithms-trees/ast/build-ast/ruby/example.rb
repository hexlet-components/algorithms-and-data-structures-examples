INSTRUCTION_TYPE = { argument: 'argument', unary: 'unary', multiple: 'multiple' }.freeze

class ASTree
  attr_accessor :instruction_type, :operator, :children, :value

  def initialize
    @instruction_type = nil
    @operator = nil
    @children = nil
    @value = nil
  end

  def inner_build_ast(instruction, operator, args, value = nil)
    raise 'У узла должно быть значение или дочерние узлы' if args.nil? && value.nil?

    if (args.nil? && instruction != INSTRUCTION_TYPE[:argument]) ||
       (value.nil? && instruction == INSTRUCTION_TYPE[:argument])
      raise 'У узла указан некорректный тип'
    end

    @operator = operator
    @instruction_type = instruction

    if instruction == INSTRUCTION_TYPE[:argument]
      @children = nil
      @value = value

      return self
    end

    @value = nil

    @children = if instruction == INSTRUCTION_TYPE[:unary]
                  [ASTree.build_ast(args)]
                else
                  args.map { |elem| ASTree.build_ast(elem) }
                end

    self
  end

  def self.build_ast(node)
    result = ASTree.new

    return result.inner_build_ast(INSTRUCTION_TYPE[:argument], nil, nil, node) unless node.is_a?(Array)

    operator = node[0]
    args = node[1]
    instruction = args.is_a?(Array) ? INSTRUCTION_TYPE[:multiple] : INSTRUCTION_TYPE[:unary]

    result.inner_build_ast(instruction, operator, args)
  end
end

structure = ['assign', ['a', ['sum', [['multiply', [5, 10]], ['sqrt', 6]]]]]
tree = ASTree.build_ast(structure)

puts tree.instruction_type # => multiple
puts tree.operator # => assign
puts tree.children.size # => 2
puts tree.children[0].value # => a

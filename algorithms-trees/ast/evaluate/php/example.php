<?php

declare(strict_types=1);

class ASTree
{
    public ?string $instructionType;

    public ?string $operator;

    public ASTree|array|null $children;

    public int|string|null $value;

    const ARGUMENT = 'argument';

    const UNARY = 'unary';

    const MULTIPLE = 'multiple';

    public function __construct()
    {
        $this->instructionType = null;
        $this->operator = null;
        $this->children = null;
        $this->value = null;
    }

    public function innerBuildAst(
        string $instruction,
        ?string $operator,
        array|int|string|null $args,
        int|string|null $value = null,
    ): ASTree {
        if ($args === null && $value === null) {
            throw new Exception('У узла должно быть значение или дочерние узлы');
        }
        if ($args === null && $instruction !== 'ARGUMENT' || $value === null && $instruction === 'ARGUMENT') {
            throw new Exception('У узла указан некорректный тип');
        }

        $this->operator = $operator;
        $this->instructionType = $instruction;
        if ($this->instructionType !== 'ARGUMENT') {
            $this->value = null;
            if ($this->instructionType === 'UNARY') {
                assert($args !== null);
                $this->children = self::buildAST($args);
            }
            if ($this->instructionType === 'MULTIPLE') {
                assert(is_array($args));
                $this->children = [];
                foreach ($args as $elem) {
                    $this->children[] = self::buildAST($elem);
                }
            }
        } else {
            $this->children = null;
            $this->value = $value;
        }

        return $this;
    }

    public static function buildAST(array|int|string $node): ASTree
    {
        $result = new ASTree();

        if (is_array($node)) {
            $operator = $node[0];
            $args = $node[1];
            $instruction = is_array($args) ? 'MULTIPLE' : 'UNARY';

            return $result->innerBuildAst($instruction, $operator, $args);
        }

        return $result->innerBuildAst('ARGUMENT', null, null, $node);
    }

    public function evaluate(): int
    {
        if ($this->children === null) {
            assert(is_int($this->value));

            return $this->value;
        }
        assert(is_array($this->children));
        $left = $this->children[0]->evaluate();
        $right = $this->children[1]->evaluate();
        if ($this->operator === 'sum') {
            return $left + $right;
        }
        if ($this->operator === 'multiply') {
            return $left * $right;
        }
        throw new RuntimeException('Unsupported operator');
    }
}

$first = ASTree::buildAST(['multiply', [['sum', [2, 3]], 4]]);
$second = ASTree::buildAST(['sum', [2, ['multiply', [3, 4]]]]);
echo $first->evaluate() . "\n";
echo $second->evaluate() . "\n";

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
}

$structure = ['assign', ['a', ['sum', [['multiply', [5, 10]], ['sqrt', 6]]]]];
$tree = ASTree::buildAST($structure);
assert(is_array($tree->children));
echo strtolower((string) $tree->instructionType) . "\n";
echo (string) $tree->operator . "\n";
echo count($tree->children) . "\n";
echo $tree->children[0]->value . "\n";

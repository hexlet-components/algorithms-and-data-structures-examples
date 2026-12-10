<div align="center">

<a href="https://hexlet.io/?utm_source=github&utm_medium=link&utm_campaign=algorithms-and-data-structures-examples">
    <picture>
        <source media="(prefers-color-scheme: dark)" srcset="https://raw.githubusercontent.com/Hexlet/brand-assets/master/images/svg/hexlet_wordmark_white_rus.svg">
        <img src="https://raw.githubusercontent.com/Hexlet/brand-assets/master/images/svg/hexlet_wordmark_primary_rus.svg" alt="Хекслет" height="64">
    </picture>
</a>

# Примеры к курсам по алгоритмам и структурам данных

[![CI](https://github.com/hexlet-components/algorithms-and-data-structures-examples/actions/workflows/main.yml/badge.svg)](https://github.com/hexlet-components/algorithms-and-data-structures-examples/actions/workflows/main.yml)
[![Check](https://github.com/hexlet-components/algorithms-and-data-structures-examples/actions/workflows/check.yml/badge.svg)](https://github.com/hexlet-components/algorithms-and-data-structures-examples/actions/workflows/check.yml)

</div>

Компонент создаёт и поддерживает команда [Хекслета](https://hexlet.io/?utm_source=github&utm_medium=link&utm_campaign=algorithms-and-data-structures-examples), образовательного проекта.

Здесь лежат примеры кода из уроков курсов Хекслета по алгоритмам на семи языках, JavaScript, Python, PHP, Java, Go, Ruby и C#. Урок ссылается на каталог с примерами, и студент запускает их у себя той командой, которую показывает курс. Код совпадает с текстом урока, поэтому правка примера здесь требует такой же правки урока.

## Как устроены каталоги

Путь к примеру собирается из курса, урока, примера и языка.

```text
basic-algorithms/recursion/hanoi/
├── expected.txt
├── javascript/example.js
├── python/example.py
├── php/example.php
├── java/Main.java
├── go/main.go
├── ruby/example.rb
└── csharp/Program.cs
```

Вкладки урока решают одну задачу с одинаковыми данными, поэтому вывод у всех языков общий и лежит в `expected.txt`.

| Каталог | Курс |
| --- | --- |
| `basic-algorithms` | [Основы алгоритмов и структур данных](https://ru.hexlet.io/courses/basic-algorithms) |
| `algorithms-trees` | [Алгоритмы на деревьях](https://ru.hexlet.io/courses/algorithms-trees) |
| `algorithms-graphs` | [Алгоритмы на графах](https://ru.hexlet.io/courses/algorithms-graphs) |

## Запуск примера

Команда выполняется из каталога языка.

| Язык | Запуск |
| --- | --- |
| JavaScript | `node example.js` |
| Python | `python3 example.py` |
| PHP | `php example.php` |
| Java | `java Main.java` |
| Go | `go run main.go` |
| Ruby | `ruby example.rb` |
| C# | `dotnet run Program.cs` |

CI запускает примеры на Node.js 26, Python 3.14, PHP 8.5, JDK 17, Go последней версии, Ruby 4.0 и .NET 10. Эти версии и более новые подходят. Запуск `dotnet run Program.cs` без файла проекта появился в .NET 10.

## Проверки

```sh
mise run setup
mise run test
mise run check
```

`mise run test` запускает каждый пример и сравнивает вывод с `expected.txt`. Каталог и языки можно указать, например `mise run test basic-algorithms/recursion python go`. `mise run check` гоняет тот же набор, что CI, то есть разметку, опечатки, ссылки, workflows и форматтеры языков. `make <задача>` вызывает ту же задачу mise.

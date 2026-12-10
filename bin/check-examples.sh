#!/usr/bin/env bash
# Запускает каждый пример отдельным процессом той командой, которую урок
# показывает студенту, и сравнивает вывод с expected.txt каталога примера.
# Вкладки урока решают одну задачу с одинаковыми данными, поэтому ожидаемый
# вывод у всех языков общий.
#
#   bin/check-examples.sh                                  все примеры, все языки
#   bin/check-examples.sh python go                        только перечисленные языки
#   bin/check-examples.sh basic-algorithms/sorting python  только примеры каталога
set -uo pipefail
cd "$(dirname "$0")/.." || exit 1

all=(javascript python php java go ruby csharp)
root=.
if [ "$#" -gt 0 ] && [ -d "$1" ]; then
  root="./${1#./}"
  shift
fi
if [ "$#" -gt 0 ]; then langs=("$@"); else langs=("${all[@]}"); fi

run() {
  case "$1" in
    javascript) node example.js ;;
    python) python3 example.py ;;
    php) php example.php ;;
    java) java Main.java ;;
    go) go run main.go ;;
    ruby) ruby example.rb ;;
    csharp) dotnet run Program.cs ;;
    *) echo "неизвестный язык $1" >&2; return 2 ;;
  esac
}

errors=$(mktemp)
trap 'rm -f "$errors"' EXIT
failed=0
passed=0

while IFS= read -r expected; do
  dir=$(dirname "$expected")
  # Пример, который урок показывает не на всех языках, перечисляет свои языки
  # в файле LANGUAGES, по одному на строку.
  example_langs=("${langs[@]}")
  if [ -f "$dir/LANGUAGES" ]; then
    example_langs=()
    for lang in "${langs[@]}"; do
      grep -qx "$lang" "$dir/LANGUAGES" && example_langs+=("$lang")
    done
  fi
  for lang in "${example_langs[@]}"; do
    if [ ! -d "$dir/$lang" ]; then
      echo "FAIL $dir/$lang: каталога нет"
      failed=$((failed + 1))
      continue
    fi
    actual=$(cd "$dir/$lang" && run "$lang" 2>"$errors")
    code=$?
    if [ "$code" -eq 0 ] && [ "$actual" = "$(cat "$expected")" ]; then
      passed=$((passed + 1))
      echo "ok   $dir/$lang"
    else
      failed=$((failed + 1))
      echo "FAIL $dir/$lang: код выхода $code"
      diff <(printf '%s\n' "$actual") "$expected" | sed 's/^/    /'
      sed 's/^/    stderr: /' "$errors"
    fi
  done
done < <(find "$root" -name expected.txt -not -path './.git/*' -not -path '*/node_modules/*' | sort)

echo "пройдено $passed, упало $failed"
[ "$failed" -eq 0 ] && [ "$passed" -gt 0 ]

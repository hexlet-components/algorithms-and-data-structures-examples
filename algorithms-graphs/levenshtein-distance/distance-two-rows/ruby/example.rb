def distance_rows(source, target)
  a = source.chars
  b = target.chars
  previous = (0..b.length).to_a
  (1..a.length).each do |i|
    current = [i]
    (1..b.length).each do |j|
      replace = previous[j - 1] + (a[i - 1] == b[j - 1] ? 0 : 1)
      current << [previous[j] + 1, current[j - 1] + 1, replace].min
    end
    previous = current
  end
  previous[-1]
end

rows = [[distance_rows("cat", "cut")], [distance_rows("", "abc")], [distance_rows("same", "same")]]
output = rows.map { |row| row.join(",") }.join("\n")
puts output
raise "Unexpected result" unless output == "1\n3\n0"

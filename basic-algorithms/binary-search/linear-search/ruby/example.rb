STOP_WORDS = ['ее', 'на', 'по', 'со', 'же', 'браво', 'всего', 'я', 'итого'].freeze

def stop_word?(candidate)
  STOP_WORDS.each do |word|
    return true if word == candidate
  end

  false
end

puts stop_word?('итого')
puts stop_word?('привет')

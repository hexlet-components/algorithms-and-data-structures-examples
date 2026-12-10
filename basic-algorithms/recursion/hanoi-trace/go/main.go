package main

import (
	"fmt"
	"strings"
)

func hanoiTrace(height, start, to int, trace *[]string) {
	*trace = append(*trace, fmt.Sprintf("enter %d %d %d", height, start, to))
	if height == 1 {
		*trace = append(*trace, fmt.Sprintf("move %d %d", start, to))
	} else {
		temporary := 6 - start - to
		hanoiTrace(height-1, start, temporary, trace)
		*trace = append(*trace, fmt.Sprintf("move %d %d", start, to))
		hanoiTrace(height-1, temporary, to, trace)
	}
	*trace = append(*trace, fmt.Sprintf("leave %d %d %d", height, start, to))
}

func main() {
	lines := []string{}
	hanoiTrace(2, 1, 2, &lines)
	fmt.Println(strings.Join(lines, "\n"))
}

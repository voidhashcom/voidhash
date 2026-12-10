package person

import (
	"bufio"
	"io"
	"strings"
	"unicode"
	"unicode/utf8"
)

// Why a record is not valid CSV. Studio's reader reports the same three, and
// import-vectors.json names them as a left-out line's reason.
const (
	csvQuoteInCell    = "quote_in_cell"
	csvTextAfterQuote = "text_after_quote"
	csvUnclosedQuote  = "unclosed_quote"
)

// csvProblemWords says what each problem is, as the end of a sentence.
var csvProblemWords = map[string]string{
	csvQuoteInCell:    "a quote appears inside a cell that does not start with one",
	csvTextAfterQuote: "text follows the closing quote of a cell",
	csvUnclosedQuote:  "a quote opens a cell and is never closed",
}

// csvRecord is one record of a file of people, by the line it starts on:
// its cells as written, or why it is not valid CSV.
type csvRecord struct {
	line    int
	cells   []string
	problem string
}

// blank is a record without a value in any cell.
func (r csvRecord) blank() bool {
	return r.problem == "" && !strings.ContainsFunc(strings.Join(r.cells, ""), func(c rune) bool { return !isTrimmed(c) })
}

// csvReader reads a file of people a record at a time, as RFC 4180 does and
// as Studio's reader does, so both read the same rows from the same file: a
// quoted cell may hold commas, doubled quotes and line breaks; spaces and tabs
// before a cell's opening quote are dropped; CRLF is a line break, in a
// quoted cell too. A quote inside an unquoted cell, or text after a closing
// quote, makes the record invalid and skips the rest of its line; a quote
// never closed makes the rest of the file one invalid record. Empty lines are
// not records, but count, so a record's line is its line in the file.
//
// Encoding/csv differs on each of these, which is why the import has its own
// reader.
type csvReader struct {
	in      *bufio.Reader
	line    int
	started bool
	// badLines are the lines holding a byte that is not UTF-8, or U+FFFD.
	badLines []int
}

func newCSVReader(in io.Reader) *csvReader {
	return &csvReader{in: bufio.NewReaderSize(in, 1<<16), line: 1}
}

// readRune is the next character and the line it is on. CRLF reads as one
// line break, and a byte order mark that starts the file is not part of it.
func (r *csvReader) readRune() (rune, int, error) {
	ch, _, err := r.in.ReadRune()
	if err != nil {
		return 0, r.line, err
	}
	if !r.started {
		r.started = true
		if ch == '\ufeff' {
			return r.readRune()
		}
	}
	line := r.line
	switch ch {
	case '\r':
		if next, _, err := r.in.ReadRune(); err == nil {
			if next == '\n' {
				ch = '\n'
			} else {
				_ = r.in.UnreadRune()
			}
		}
	case utf8.RuneError:
		if len(r.badLines) == 0 || r.badLines[len(r.badLines)-1] != line {
			r.badLines = append(r.badLines, line)
		}
	}
	if ch == '\n' {
		r.line++
	}
	return ch, line, nil
}

// next is the next record, or io.EOF at the end of the file.
func (r *csvReader) next() (csvRecord, error) {
	const (
		start = iota
		unquoted
		quoted
		afterQuote
		invalid
	)
	var (
		cells   []string
		cell    strings.Builder
		state   = start
		empty   = true
		record  csvRecord
		endCell = func() {
			cells = append(cells, cell.String())
			cell.Reset()
			state = start
		}
	)
	for {
		ch, line, err := r.readRune()
		if err == io.EOF {
			switch {
			case empty:
				return record, io.EOF
			case state == quoted:
				record.problem = csvUnclosedQuote
			case state != invalid:
				endCell()
				record.cells = cells
			}
			return record, nil
		}
		if err != nil {
			return record, err
		}
		if empty {
			if ch == '\n' {
				continue
			}
			empty, record.line = false, line
		}
		switch state {
		case start:
			switch ch {
			case '\n':
				endCell()
				record.cells = cells
				return record, nil
			case ' ', '\t':
			case '"':
				state = quoted
			case ',':
				endCell()
			default:
				cell.WriteRune(ch)
				state = unquoted
			}
		case unquoted:
			switch ch {
			case ',':
				endCell()
			case '\n':
				endCell()
				record.cells = cells
				return record, nil
			case '"':
				record.problem, state = csvQuoteInCell, invalid
			default:
				cell.WriteRune(ch)
			}
		case quoted:
			if ch == '"' {
				state = afterQuote
			} else {
				cell.WriteRune(ch)
			}
		case afterQuote:
			switch ch {
			case '"':
				cell.WriteRune('"')
				state = quoted
			case ',':
				endCell()
			case '\n':
				endCell()
				record.cells = cells
				return record, nil
			default:
				record.problem, state = csvTextAfterQuote, invalid
			}
		case invalid:
			if ch == '\n' {
				return record, nil
			}
		}
	}
}

// isTrimmed is a character a cell or header is trimmed of: whitespace as
// JavaScript's String.prototype.trim defines it, which includes U+FEFF, so
// Studio trims the same.
func isTrimmed(r rune) bool {
	switch r {
	case '\t', '\n', '\v', '\f', '\r', '\ufeff', '\u2028', '\u2029':
		return true
	}
	return unicode.Is(unicode.Zs, r)
}

// trimCell is a cell or header without the whitespace and byte order marks
// at either end.
func trimCell(text string) string {
	return strings.TrimFunc(text, isTrimmed)
}

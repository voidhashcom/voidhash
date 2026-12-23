package symbols

import (
	"errors"
	"regexp"
	"sort"
)

// scope is the extent of one function's body in a script, and its name.
type scope struct {
	start, end uint64
	functionName
}

// functionName is a function's name as the parts to join, such as a class and
// its method.
type functionName struct {
	prefix string
	parts  []namePart
}

type namePart struct {
	text string
	at   place
	// identifier says a minifier may have shortened this name, so the source map
	// has the original. The name of a property is what the code says.
	identifier bool
}

type tokenKind uint8

const (
	tokenStart   tokenKind = iota // before the first token
	tokenName                     // identifiers and keywords
	tokenString                   // text holds what is between the quotes
	tokenLiteral                  // numbers, templates and regular expressions
	tokenMark                     // punctuation
)

type token struct {
	kind    tokenKind
	text    string
	at      place
	newline bool // a line ended before it
	// operand says an expression may end with this token, so a "/" after it
	// divides.
	operand bool
	// statement marks the ":" of a label or a case, after which "{" is a block.
	statement bool
}

func (t token) is(mark string) bool { return t.kind == tokenMark && t.text == mark }

type bracketKind uint8

const (
	bracketGroup    bracketKind = iota // ( ) and [ ]
	bracketTemplate                    // ${ }
	bracketBlock                       // statements, a function's body among them
	bracketObject
	bracketClass
)

// bracket is an open bracket and what the scanner knows about its content.
type bracket struct {
	shut     byte
	kind     bracketKind
	openedAt int // the number of the token that opened it
	// function is the scope that ends with this bracket, -1 when none does.
	function int
	// parameters is set when these are a function's parameters: its name.
	parameters *functionName
	control    bool // it follows "if", "for", "while" or "with"
	async      bool // it follows "async"
	method     bool // it belongs to a method, after which the next member starts
	arrowBody  bool
	// member is the name of the object's or class's member being read, while
	// head says that its name may still follow.
	member functionName
	head   bool
	// class is the name of the class this is the body of.
	class functionName
	// heading is the name of a class whose body is still to come.
	heading *functionName
	// assigned names the function that starts right after token assignedAt.
	left       functionName
	assigned   functionName
	assignedAt int
	// choices counts the "?" whose ":" is still to come.
	choices int
	// arrows are the functions whose body is an expression in this bracket.
	arrows []arrow
}

type arrow struct{ function, choices int }

type scanner struct {
	code         []byte
	at           int
	line, column int

	brackets     []bracket
	closed       bracket // the bracket closed last
	scopes       []scope
	number       int // the number of the current token
	last, before token

	// function is the name of a function whose parameters are to come, arrow that
	// of one whose body is.
	function, arrow *functionName
}

var errUnbalanced = errors.New("the script's brackets do not match")

// scanFunctions finds the functions of a script. It reads the script once and
// keeps a stack of open brackets, so its time and memory grow with the script
// alone.
//
// It knows as much of the language as it takes to tell functions from the rest
// of a minifier's output, and gives up on a script it loses track of.
func scanFunctions(code []byte) ([]scope, error) {
	s := &scanner{code: code}
	s.brackets = []bracket{{kind: bracketBlock, function: -1, assignedAt: -1}}
	if len(code) > 1 && code[0] == '#' && code[1] == '!' {
		s.skipLine()
	}
	for {
		next, ok, err := s.next()
		if err != nil {
			return nil, err
		}
		if !ok {
			break
		}
		if err := s.read(next); err != nil {
			return nil, err
		}
	}
	if len(s.brackets) != 1 {
		return nil, errUnbalanced
	}
	s.endArrows(-1, scriptKey(s.line, s.column))
	sort.SliceStable(s.scopes, func(a, b int) bool { return s.scopes[a].start < s.scopes[b].start })
	return s.scopes, nil
}

func (s *scanner) top() *bracket { return &s.brackets[len(s.brackets)-1] }

func (s *scanner) startFunction(name functionName, start uint64) int {
	s.scopes = append(s.scopes, scope{start: start, end: start, functionName: name})
	return len(s.scopes) - 1
}

// endArrows ends the arrow functions of this bracket that started inside more
// than the given number of choices.
func (s *scanner) endArrows(choices int, end uint64) {
	top := s.top()
	for n := len(top.arrows); n > 0 && top.arrows[n-1].choices > choices; n-- {
		s.scopes[top.arrows[n-1].function].end = end
		top.arrows = top.arrows[:n-1]
	}
}

// assignedTo is the name of what the function starting at a token is assigned to.
func (s *scanner) assignedTo(start int, async bool) functionName {
	if async {
		start--
	}
	if top := s.top(); top.assignedAt >= 0 && top.assignedAt == start-1 {
		return top.assigned
	}
	return functionName{}
}

func (s *scanner) read(t token) error {
	key := scriptKey(t.at.line, t.at.column)
	top := s.top()
	s.number++

	// A line that ends a statement without a semicolon.
	if t.newline && s.last.operand && (t.kind != tokenMark || t.text == "{") {
		s.endArrows(-1, key)
		if top.kind == bracketClass {
			top.head = true
		}
	}
	if s.arrow != nil && !t.is("{") {
		function := s.startFunction(*s.arrow, key)
		top.arrows = append(top.arrows, arrow{function, top.choices})
		s.arrow = nil
	}

	var err error
	switch t.kind {
	case tokenName:
		s.readName(t)
	case tokenString:
		if top.head {
			top.member = functionName{}
			if plainName.MatchString(t.text) {
				top.member = top.memberName(t)
			}
		}
	case tokenLiteral:
		top.member = functionName{}
	case tokenMark:
		t, err = s.readMark(t, key)
	}
	s.before, s.last = s.last, t
	return err
}

var plainName = regexp.MustCompile(`^[A-Za-z_$][\w$]{0,99}$`)

func (b *bracket) memberName(t token) functionName {
	member := namePart{text: t.text, at: t.at}
	if b.kind != bracketClass || len(b.class.parts) == 0 {
		return functionName{parts: []namePart{member}}
	}
	if t.text == "constructor" {
		return functionName{prefix: "new ", parts: b.class.parts}
	}
	return functionName{parts: append(append([]namePart{}, b.class.parts...), member)}
}

func (s *scanner) readName(t token) {
	top := s.top()
	name := functionName{parts: []namePart{{text: t.text, at: t.at, identifier: true}}}
	switch {
	case s.last.is(".") || s.last.is("?."):
		name.parts[0].identifier = false
		top.left = name
	case top.head:
		// A word such as "get" or "async" is replaced by the name after it.
		top.member = top.memberName(t)
	case s.function != nil:
		*s.function = name
	case top.heading != nil && s.last.kind == tokenName && s.last.text == "class" && t.text != "extends":
		*top.heading = name
	case t.text == "function":
		assigned := s.assignedTo(s.number, s.last.text == "async")
		s.function = &assigned
	case t.text == "class":
		assigned := s.assignedTo(s.number, false)
		top.heading = &assigned
	default:
		top.left = name
	}
}

func (s *scanner) readMark(t token, key uint64) (token, error) {
	top := s.top()
	switch t.text {
	case "(", "[", "{", "${":
		s.openBracket(t, key)
	case ")", "]", "}":
		return s.closeBracket(t, key)
	case ",", ";":
		s.endArrows(-1, key)
		top.head = top.kind == bracketObject && t.text == "," || top.kind == bracketClass && t.text == ";"
		if t.text == ";" {
			top.choices = 0
		}
	case "?":
		top.choices++
	case ":":
		switch {
		case top.choices > 0:
			top.choices--
			s.endArrows(top.choices, key)
		case top.kind == bracketObject:
			top.assigned, top.assignedAt, top.head = top.member, s.number, false
		default:
			t.statement = top.kind == bracketBlock
		}
	case "=":
		top.assigned, top.assignedAt = functionName{}, s.number
		if top.head {
			top.assigned, top.head = top.member, false
		} else if s.last.kind == tokenName {
			top.assigned = top.left
		}
	case "=>":
		var name functionName
		if s.last.is(")") {
			name = s.assignedTo(s.closed.openedAt, s.closed.async)
		} else {
			name = s.assignedTo(s.number-1, s.before.text == "async")
		}
		s.arrow = &name
	case "++", "--":
		t.operand = s.last.operand
	case "*", "@":
		// Part of a member's head: "*items() {}".
	default:
		top.head = false
	}
	return t, nil
}

var controlWords = map[string]bool{"if": true, "for": true, "while": true, "with": true}

func (s *scanner) openBracket(t token, key uint64) {
	top := s.top()
	next := bracket{shut: '}', openedAt: s.number, function: -1, assignedAt: -1}
	lastWord := ""
	if s.last.kind == tokenName && !s.before.is(".") {
		lastWord = s.last.text
	}
	switch t.text {
	case "[":
		next.shut = ']'
	case "${":
		next.kind = bracketTemplate
	case "(":
		next.shut = ')'
		next.async = lastWord == "async"
		switch {
		case s.function != nil:
			next.parameters, s.function = s.function, nil
		case top.head:
			member := top.member
			next.parameters, next.method, top.head = &member, true, false
		default:
			next.control = controlWords[lastWord]
		}
	case "{":
		next.kind = bracketBlock
		switch {
		case s.arrow != nil:
			next.function, next.arrowBody = s.startFunction(*s.arrow, key), true
			s.arrow = nil
		case s.last.is(")") && s.closed.parameters != nil:
			next.function, next.method = s.startFunction(*s.closed.parameters, key), s.closed.method
		case top.heading != nil:
			next.kind, next.class, next.head = bracketClass, *top.heading, true
			top.heading = nil
		case top.kind == bracketClass && top.head && lastWord == "static":
			next.function, next.method = s.startFunction(functionName{}, key), true
			top.head = false
		case !s.startsBlock():
			next.kind, next.head = bracketObject, true
		}
	}
	s.brackets = append(s.brackets, next)
}

// startsBlock tells a block's "{" from an object's by what is before it.
func (s *scanner) startsBlock() bool {
	switch s.last.kind {
	case tokenName:
		return s.last.operand || s.last.text == "else" || s.last.text == "do"
	case tokenMark:
		switch s.last.text {
		case ";", "{", "}", ")":
			return true
		}
		return s.last.statement
	}
	return true
}

func (s *scanner) closeBracket(t token, key uint64) (token, error) {
	s.endArrows(-1, key)
	if len(s.brackets) == 1 || s.top().shut != t.text[0] {
		return t, errUnbalanced
	}
	s.closed = *s.top()
	s.brackets = s.brackets[:len(s.brackets)-1]
	parent := s.top()
	if s.closed.function >= 0 {
		s.scopes[s.closed.function].end = key + 1
	}
	switch {
	case t.text == "]" && parent.head:
		parent.member = functionName{} // a computed name
	case t.text == "}" && s.closed.method:
		parent.head = true
	}
	switch s.closed.kind {
	case bracketGroup:
		t.operand = !s.closed.control
	case bracketObject:
		t.operand = true
	case bracketBlock:
		t.operand = s.closed.arrowBody
	case bracketTemplate:
		t, err := s.readTemplate(t.at)
		if err == nil && t.is("${") {
			s.openBracket(t, key)
		}
		return t, err
	}
	return t, nil
}

// Words after which an expression is still to come.
var openWords = map[string]bool{
	"return": true, "typeof": true, "case": true, "in": true, "of": true, "new": true, "void": true,
	"delete": true, "throw": true, "yield": true, "await": true, "do": true, "else": true,
	"instanceof": true, "extends": true, "default": true, "import": true, "export": true,
}

var longMarks = map[string]bool{
	"=>": true, "==": true, "===": true, "!=": true, "!==": true, "<=": true, ">=": true,
	"+=": true, "-=": true, "*=": true, "/=": true, "%=": true, "**": true, "**=": true,
	"&=": true, "|=": true, "^=": true, "&&": true, "||": true, "??": true, "&&=": true, "||=": true, "??=": true,
	"<<": true, ">>": true, ">>>": true, "<<=": true, ">>=": true, ">>>=": true,
	"++": true, "--": true, "?.": true, "...": true,
}

func (s *scanner) next() (token, bool, error) {
	newline, err := s.skipSpace()
	if err != nil {
		return token{}, false, err
	}
	if s.at >= len(s.code) {
		return token{}, false, nil
	}
	t := token{at: place{s.line, s.column}, newline: newline}
	c := s.code[s.at]
	start := s.at
	switch {
	case c == '"' || c == '\'':
		if err := s.skipQuoted(c); err != nil {
			return t, false, err
		}
		t.kind, t.operand = tokenString, true
		t.text = string(s.code[start+1 : s.at-1])
	case c == '`':
		s.step()
		t, err = s.readTemplate(t.at)
		t.newline = newline
		return t, err == nil, err
	case isDigit(c) || c == '.' && s.at+1 < len(s.code) && isDigit(s.code[s.at+1]):
		hexadecimal := c == '0' && s.at+1 < len(s.code) && s.code[s.at+1]|0x20 == 'x'
		for s.at < len(s.code) {
			c := s.code[s.at]
			exponent := !hexadecimal && (c == '+' || c == '-') && s.code[s.at-1]|0x20 == 'e' && s.at > start
			if !isNamePart(c) && c != '.' && !exponent {
				break
			}
			s.step()
		}
		t.kind, t.operand = tokenLiteral, true
	case isNamePart(c):
		for s.at < len(s.code) && isNamePart(s.code[s.at]) {
			s.step()
		}
		t.kind, t.text = tokenName, string(s.code[start:s.at])
		t.operand = !openWords[t.text] || s.last.is(".") || s.last.is("?.")
	case c == '/' && !s.last.operand:
		if err := s.skipPattern(); err != nil {
			return t, false, err
		}
		t.kind, t.operand = tokenLiteral, true
	default:
		length := 1
		for n := 4; n > 1; n-- {
			if s.at+n <= len(s.code) && longMarks[string(s.code[s.at:s.at+n])] {
				length = n
				break
			}
		}
		// "a?.5:b" is a choice.
		if length == 2 && c == '?' && s.code[s.at+1] == '.' && s.at+2 < len(s.code) && isDigit(s.code[s.at+2]) {
			length = 1
		}
		for range length {
			s.step()
		}
		t.kind, t.text = tokenMark, string(s.code[start:s.at])
	}
	return t, true, nil
}

// step moves past one byte. Columns count UTF-16 units, as browsers and source
// maps do.
func (s *scanner) step() {
	c := s.code[s.at]
	s.at++
	switch {
	case c == '\n', c == '\r' && (s.at == len(s.code) || s.code[s.at] != '\n'):
		s.line++
		s.column = 0
	case c >= 0x80 && c < 0xC0: // inside a character
	case c >= 0xF0:
		s.column += 2
	default:
		s.column++
	}
}

func (s *scanner) skipLine() {
	for s.at < len(s.code) && s.code[s.at] != '\n' {
		s.step()
	}
}

func (s *scanner) skipSpace() (newline bool, err error) {
	line := s.line
	for s.at < len(s.code) {
		switch c := s.code[s.at]; {
		case c == ' ', c == '\t', c == '\n', c == '\r', c == '\v', c == '\f':
			s.step()
		case c == '/' && s.at+1 < len(s.code) && s.code[s.at+1] == '/':
			s.skipLine()
		case c == '/' && s.at+1 < len(s.code) && s.code[s.at+1] == '*':
			s.step()
			s.step()
			for s.at+1 < len(s.code) && !(s.code[s.at] == '*' && s.code[s.at+1] == '/') {
				s.step()
			}
			if s.at+1 >= len(s.code) {
				return false, errUnbalanced
			}
			s.step()
			s.step()
		default:
			return s.line > line, nil
		}
	}
	return s.line > line, nil
}

func (s *scanner) skipQuoted(quote byte) error {
	s.step()
	for s.at < len(s.code) {
		c := s.code[s.at]
		s.step()
		if c == quote {
			return nil
		}
		if c == '\\' && s.at < len(s.code) {
			s.step()
		} else if c == '\n' {
			return errUnbalanced
		}
	}
	return errUnbalanced
}

func (s *scanner) skipPattern() error {
	s.step()
	class := false
	for s.at < len(s.code) {
		c := s.code[s.at]
		if c == '\n' {
			return errUnbalanced
		}
		s.step()
		switch {
		case c == '\\' && s.at < len(s.code):
			s.step()
		case c == '[':
			class = true
		case c == ']':
			class = false
		case c == '/' && !class:
			for s.at < len(s.code) && isNamePart(s.code[s.at]) {
				s.step()
			}
			return nil
		}
	}
	return errUnbalanced
}

// readTemplate reads a template's text up to its end or its next "${".
func (s *scanner) readTemplate(at place) (token, error) {
	for s.at < len(s.code) {
		c := s.code[s.at]
		s.step()
		switch {
		case c == '\\' && s.at < len(s.code):
			s.step()
		case c == '`':
			return token{kind: tokenLiteral, at: at, operand: true}, nil
		case c == '$' && s.at < len(s.code) && s.code[s.at] == '{':
			s.step()
			return token{kind: tokenMark, text: "${", at: at}, nil
		}
	}
	return token{}, errUnbalanced
}

func isDigit(c byte) bool { return c >= '0' && c <= '9' }

func isNamePart(c byte) bool {
	return isDigit(c) || c >= 'a' && c <= 'z' || c >= 'A' && c <= 'Z' || c == '_' || c == '$' || c == '#' || c == '\\' || c >= 0x80
}

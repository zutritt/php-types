# Change Log

## [1.6.0]

### Fixed

- One-line docblocks (`/** @var list<array<string, mixed>> */`) are now highlighted.
- Types with spaces are now highlighted completely: array shapes (`array{id: int, name: string}`), object shapes, generics (`Collection<int, Foo>`), nested generics and callables (`callable(int, string): bool`).
- Array shapes, generics and callables that span more than one line are now highlighted.
- `@method` now accepts `$this`, nullable (`?Foo`), array (`Foo[]`), generic and shape return types, and methods without a return type.
- `@param int &$byRef` no longer breaks the highlighting of the next line.
- `@return $this` is no longer marked as invalid.
- Tags with more than one space after `*` are now highlighted.
- An unbalanced type (for example `@return array{id: int`) no longer breaks the code after the docblock.
- Removed the unused `phpdoc` language registration. The grammar is only an injection into PHP and does not need a language.

### Added

- `@psalm-` prefix for all tags, `@psalm-type Name = Type`, `@psalm-suppress`, `@psalm-inheritors`, `@psalm-if-this-is`, `@psalm-mutation-free`, `@psalm-external-mutation-free`.
- Tags: `@phpstan-sealed`, `@phpstan-allow-private-mutation`, `@phpstan-readonly-allow-private-mutation`, `@phpstan-all-methods-pure`, `@phpstan-all-methods-impure`, `@pure-unless-callable-is-impure`, `@pure-unless-parameter-passed`, `@phpstan-assert`, `@phpstan-this-out`, `@internal`, `@api`, `@final`, `@no-named-arguments` and more.
- Template defaults: `@template T of object = \stdClass`.
- Types: `positive-float`, `negative-float`, `non-positive-float`, `non-negative-float`, `finite-float`, `float<min, max>`, `uppercase-string`, `non-empty-uppercase-string`, `decimal-int-string`, `non-decimal-int-string`, `empty-scalar`, `non-empty-scalar`, `empty`, `number`, `associative-array`, `noreturn`, `class-string-map`, `static-closure`, `static-pure-closure`, `interface-string`, `trait-string`, `enum-string`.
- Keywords inside types: `min`, `max`, `covariant`, `contravariant`, `of`, `not`.
- Conditional return types (`($value is int ? A : B)`), quoted and optional shape keys (`'key'?: int`), wildcard constants (`Foo::*FOO*`), float literals, by-reference and variadic parameters.

## [1.0.0]

- First release.

<?php

/*
 * Test file for the "PHP Doc Extended" grammar.
 * Open this file in VS Code with the extension active and check the colors.
 * All type expressions in the docblocks below must have type colors, not the comment color.
 */

namespace App\Test;

use Carbon\CarbonPeriod;
use DateTimeInterface;
use Illuminate\Support\Collection;

// ---------------------------------------------------------------------------
// 1. One-line docblocks
// ---------------------------------------------------------------------------

class OneLiners
{
    /** @var list<array<string, mixed>> */
    public array $data = [];

    /** @var array{id: int, name: string} */
    public array $shape = [];

    /** @var int */
    public int $count = 0;

    /** @var non-empty-string $name */
    public string $name = 'x';

    /** @var Collection<int, \App\Models\User> $users */
    public Collection $users;

    /** @return $this */
    public function self(): static { return $this; }

    /** @param array{a: int, b?: string} $options */
    public function options(array $options): void {}

    /** @phpstan-ignore-next-line */
    public function ignored(): void {}

    /** @var int|null Description text after the type. */
    public ?int $described = null;
}

// ---------------------------------------------------------------------------
// 2. Array shapes and object shapes with spaces
// ---------------------------------------------------------------------------

class Shapes
{
    /**
     * @return array{subject: string, to: list<string>, bcc: list<string>, replyTo: list<string>, html: string, text: string}
     */
    public function sole(string $id): array { return []; }

    /**
     * @return array{0: int, 1: string}
     */
    public function tuple(): array { return []; }

    /**
     * @return array{user: array{id: int, roles: list<string>}, meta?: array<string, mixed>}
     */
    public function nested(): array { return []; }

    /**
     * @return object{id: int, name: string}
     */
    public function object(): object { return (object) []; }

    /**
     * @param array{key: string, 'quoted-key': int, "other key"?: bool} $options The options.
     * @return list<array{id: int, name: string}>|null
     */
    public function quoted(array $options): ?array { return null; }

    /**
     * @return array{
     *     id: int,
     *     name: string,
     *     tags: list<string>,
     * }
     */
    public function multiLine(): array { return []; }

    /**
     * @param array{
     *     id: int,
     *     name?: string,
     * } $input
     */
    public function multiLineParam(array $input): void {}

    /**
     * @var array{
     *     a: int,
     *     b: array{c: string},
     * }
     */
    public array $multiLineVar = [];
}

// ---------------------------------------------------------------------------
// 3. Generics with spaces and nesting
// ---------------------------------------------------------------------------

class Generics
{
    /**
     * @return Collection<int, array{id: int, name: string}>
     */
    private function search(string $q): Collection { return new Collection(); }

    /**
     * @return array<string, list<int>>
     */
    public function nestedGeneric(): array { return []; }

    /**
     * @return array<string, array<int, list<array{id: int}>>>
     */
    public function deepGeneric(): array { return []; }

    /**
     * @param \Closure(int, string): bool $callback
     * @param callable(array<string, int> $map): void $other
     * @return callable(int $a, int $b): (int|float)
     */
    public function callables(\Closure $callback, callable $other): callable { return fn () => 1; }

    /**
     * @param class-string<\App\Models\User> $class
     * @param key-of<self::MAP> $key
     * @param value-of<self::MAP> $value
     * @param int<0, max> $range
     * @param int-mask<1, 2, 4> $mask
     */
    public function special(string $class, string $key, string $value, int $range, int $mask): void {}

    /**
     * @param ?int $a
     * @param int[] $b
     * @param array<int, string>[] $c
     * @param (int|string)[] $d
     * @param int &$byRef
     * @param string ...$rest
     */
    public function misc(?int $a, array $b, array $c, array $d, int &$byRef, string ...$rest): void {}
}

// ---------------------------------------------------------------------------
// 4. Templates, inheritance, custom types
// ---------------------------------------------------------------------------

/**
 * @template TKey of array-key
 * @template TValue
 * @template-covariant TItem of array{id: int, name: string}
 * @template TMap of array<string, list<int>>
 * @extends Collection<TKey, TValue>
 * @implements \IteratorAggregate<TKey, array{key: TKey, value: TValue}>
 * @use SomeTrait<int, string>
 * @mixin \Illuminate\Database\Eloquent\Builder<static>
 *
 * @phpstan-type UserShape array{id: int, name: string, roles: list<string>}
 * @phpstan-type Callback callable(int, string): bool
 * @psalm-type Psalm array{a: int}
 * @phpstan-import-type UserShape from \App\Other\Thing as ImportedShape
 * @phpstan-require-extends \App\BaseClass
 *
 * @property array{a: int, b: string} $shape
 * @property-read list<int> $ids
 * @property-write string $name
 *
 * @see \App\Other\Thing::method()
 * @deprecated
 * @immutable
 */
class Templates extends Collection
{
    /**
     * @throws \RuntimeException|\LogicException
     * @phpstan-assert-if-true array{id: int} $value
     * @phpstan-assert non-empty-string $name
     * @phpstan-self-out self<int>
     * @param-out list<string> $out
     */
    public function assertions(mixed $value, string $name, ?array &$out): bool { return true; }
}

// ---------------------------------------------------------------------------
// 5. @method tags
// ---------------------------------------------------------------------------

/**
 * @method        $this             floorCenturies(float $precision = 1)
 * @method        $this             roundDecade(float $precision = 1, string $function = "round")
 * @method        string            shortAbsoluteDiffForHumans(DateTimeInterface $other = null, int $parts = 1)
 * @method        CarbonPeriod      quartersUntil($endDate = null, int|float $factor = 1)
 * @method        float             diffInUTCQuarters(DateTimeInterface|string|null $date, bool $absolute = false)
 * @method static $this             create(int $year = 0)
 * @method static static            make()
 * @method        ?Foo              nullable()
 * @method        Foo[]             items()
 * @method        Collection<int, Foo> collection(array{a: int, b: string} $options = [])
 * @method        array{id: int, name: string} shape()
 * @method        void              noArgs()
 * @method        noReturnType(int $a)
 * @method static noReturnTypeStatic()
 */
class Methods
{
}

// ---------------------------------------------------------------------------
// 6. Ignores and misc
// ---------------------------------------------------------------------------

class Ignores
{
    /**
     * @phpstan-ignore argument.type, return.type (Reason for the ignore)
     * @phpstan-ignore-line
     * @phpstan-ignore-next-line
     */
    public function ignored(): void {}

    /**
     * Description with an @ symbol in the text, for example mail@example.com.
     *
     * @param string $value Description for the value.
     * @return void
     */
    public function plain(string $value): void {}
}

// ---------------------------------------------------------------------------
// 7. Edge cases
// ---------------------------------------------------------------------------

class EdgeCases
{
    /**
     * @return $this
     */
    public function fluent(): static { return $this; }

    /**
     * @param $untyped Only a variable, no type.
     * @return
     */
    public function invalid($untyped) {}

    /**
     * @return ($value is int ? non-empty-string : list<int>)
     */
    public function conditional(mixed $value): string|array { return ''; }

    /**
     * @param 'asc'|'desc' $direction
     * @param self::SORT_* $flag
     * @param int|float|\Stringable &...$values
     */
    public function literals(string $direction, int $flag, int|float|\Stringable &...$values): void {}

    /**
     * Unbalanced type: the docblock must still close and the code below must have normal colors.
     * @return array{id: int
     */
    public function unbalanced(): array { return []; }

    /** @psalm-param array<string, int> $map */
    public function psalm(array $map): void {}

    /** @var int|string*/
    public int|string $noSpaceBeforeClose = 0;
}

// ---------------------------------------------------------------------------
// 8. Newer PHPStan / Psalm types and tags
// ---------------------------------------------------------------------------

/**
 * @template T of object = \stdClass
 * @phpstan-sealed Foo|Bar
 * @psalm-inheritors Foo|Bar
 * @psalm-if-this-is Foo<int>
 * @phpstan-require-implements \Countable
 * @phpstan-consistent-constructor
 * @phpstan-allow-private-mutation
 * @phpstan-readonly-allow-private-mutation
 * @phpstan-all-methods-pure
 * @phpstan-all-methods-impure
 * @psalm-mutation-free
 * @psalm-suppress PossiblyNullReference, MixedAssignment
 */
class NewerSyntax
{
    /**
     * @param positive-float|non-negative-float|finite-float $a
     * @param float<0, 1.5>|float<-1.5, .5>|int<min, max> $b
     * @param uppercase-string|decimal-int-string|non-decimal-int-string|non-empty-uppercase-string $c
     * @param empty-scalar|non-empty-scalar|empty|number|associative-array|noreturn $d
     * @param list{int, string} $e
     * @param non-empty-list{int, string, ...<int>} $f
     * @param array{foo: int, ...<string, int>} $g
     * @param array{Foo::BAR: int, Foo::class: string} $h
     * @param object{foo: int}&\stdClass $i
     * @param Collection<covariant Foo, contravariant Bar> $j
     * @param class-string-map<T of Foo, T> $k
     * @param static-closure(int, int=): string $l
     * @param static-pure-closure(float ...$floats): (int|null) $m
     * @param Closure<T of Foo>(T): T $n
     * @param array<K of key-of<Config>, Config[K]> $o
     * @param SOME_CONSTANT|Foo::*FOO* $p
     * @param enum-string<T>|value-of<BackedEnum> $q
     * @param \BcMath\Number|Number $r A class named Number keeps the class color.
     * @pure-unless-callable-is-impure $cb
     * @pure-unless-parameter-passed $x
     * @phpstan-this-out self<int>
     * @return ($value is not null ? string : never)
     */
    public function types(): mixed { return null; }

    /**
     * @return T[K]|null
     */
    public function offsetAccess(): mixed { return null; }
}

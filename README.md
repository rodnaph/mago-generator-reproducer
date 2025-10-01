# Closure Return Type Reproducer

Reproduces a possible issue with return values on Closures in docblocks.

# Reproduce

```
$> composer install
$> vendor/bin/mago analyze
error[invalid-yield-value-type]: Invalid value type yielded; expected `array{0: (closure(): array<array-key, mixed>|void)}`, but found `list{array{'bar': string('baz')}}`.
   ┌─ src/App/File.php:12:15
   │
12 │           yield (function (): array {
   │ ╭───────────────^
13 │ │             return [
14 │ │                 ['bar' => 'baz'],
15 │ │             ];
16 │ │         })();
   │ ╰────────────^ This expression yields type `list{array{'bar': string('baz')}}`
   │
   = The type of the value yielded must be assignable to the value type declared in the Generator's return type hint.
   = --- original
     +++ modified
     @@ -1,3 +1,5 @@
     -array{
     -  0: (closure(): array<array-key, mixed>|void),
     +list{
     +  array{
     +    'bar': string('baz'),
     +  },
      }
   = Help: Ensure the yielded value matches the expected type, or adjust the Generator's return type hint.

error: found 1 issues: 1 error(s)
```

Removing the return type from the Closure fixes the issue, but other return types (eg. string) have the same result.

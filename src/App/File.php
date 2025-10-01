<?php

declare(strict_types=1);

namespace Rod\MagoGeneratorReproducer\App;

class File
{
    /** @return iterable<array-key, array{\Closure():void|array<mixed>}> */
    public function foo(): iterable
    {
        yield (function (): array {
            return [
                ['bar' => 'baz'],
            ];
        })();
    }
}

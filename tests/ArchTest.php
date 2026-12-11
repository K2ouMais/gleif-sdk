<?php

arch('will not use debugging functions')
    ->expect(['dd', 'dump', 'ray', 'var_dump'])
    ->each->not->toBeUsed();

arch('source code uses strict types')
    ->expect('K2ouMais\Gleif')
    ->toUseStrictTypes();

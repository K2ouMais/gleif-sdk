<?php

use K2ouMais\Gleif\Tests\TestCase;

require_once __DIR__.'/Support/helpers.php';

uses(TestCase::class)->in(__DIR__);
pest()->group('integration')->in(__DIR__.'/Integration');

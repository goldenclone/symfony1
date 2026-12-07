<?php

require_once dirname(__FILE__).'/../../bootstrap/unit.php';

sfToolkit::addIncludePath(dirname(__FILE__).'/../../../lib/vendor/propel-generator/classes');
require_once 'propel/engine/database/reverse/pgsql/PgsqlSchemaParser.php';

$t = new lime_test(6);
$parser = new PgsqlSchemaParser();
$lengthScale = new ReflectionMethod($parser, 'processLengthScale');
$lengthScale->setAccessible(true);

$t->is($lengthScale->invoke($parser, (22 << 16) + 6 + 4, 'numeric'), array('length' => '22', 'scale' => '6'), 'The parser reads numeric precision and scale');
$t->is($lengthScale->invoke($parser, (10 << 16) + 4, 'numeric'), array('length' => '10', 'scale' => '0'), 'The parser keeps a scale of zero');
$t->is($lengthScale->invoke($parser, ((3 << 16) | (-2 & 0x7ff)) + 4, 'numeric'), array('length' => '3', 'scale' => '-2'), 'The parser reads a negative scale');
$t->is($lengthScale->invoke($parser, -1, 'numeric'), array('length' => null, 'scale' => null), 'The parser accepts a numeric type without a precision');
$t->is($lengthScale->invoke($parser, 0, 'timestamp'), array('length' => '0', 'scale' => null), 'The parser reads a timestamp with precision zero');
$t->is($lengthScale->invoke($parser, 36, 'varchar'), array('length' => '32', 'scale' => null), 'The parser reads the character limit');

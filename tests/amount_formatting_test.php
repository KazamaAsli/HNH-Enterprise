<?php
define('BASEPATH', __DIR__);

require_once dirname(__DIR__) . '/application/helpers/my_helper.php';

function failAmountFormattingTest($message)
{
    fwrite(STDERR, 'Amount formatting test failed: ' . $message . PHP_EOL);
    exit(1);
}

function assertAmountFormat($expected, $actual, $label)
{
    if (!hash_equals((string) $expected, (string) $actual)) {
        failAmountFormattingTest(
            $label . PHP_EOL . 'Expected: ' . $expected . PHP_EOL . 'Actual: ' . $actual
        );
    }
}

if (!function_exists('formatAmountNumber')) {
    failAmountFormattingTest('formatAmountNumber() belum tersedia.');
}

assertAmountFormat(
    '1.234.567,89',
    formatAmountNumber(1234567.891, '2', ',', '.'),
    'locale grouping and rounding'
);
assertAmountFormat(
    '-1 234 567.500',
    formatAmountNumber(-1234567.5, '3', '.', ' '),
    'negative amount and three decimals'
);
assertAmountFormat(
    '1,235',
    formatAmountNumber(1234.56, '0', '.', ','),
    'zero precision rounds while preserving thousands grouping'
);
assertAmountFormat(
    '1234.5',
    formatAmountNumber(1234.5, '', '.', ''),
    'precision Off preserves significant fraction'
);
assertAmountFormat(
    '1.234,5',
    formatAmountNumber(1234.5, '', ',', '.'),
    'precision Off still honors decimal and thousands separators'
);
assertAmountFormat(
    '1234.5',
    formatAmountNumber(1234.5, '2', '', ''),
    'decimal separator Off falls back safely without corrupting value'
);
assertAmountFormat(
    '1234.5',
    formatAmountNumber(1234.5, '2', '', '.'),
    'decimal separator Off cannot collide with thousands separator'
);
assertAmountFormat(
    '0.00',
    formatAmountNumber('invalid', '2', '.', ','),
    'invalid amount becomes zero'
);
assertAmountFormat(
    '1.234,50Rp',
    formatAmountForCompany(1234.5, (object) array(
        'precision' => '2',
        'decimals_separator' => ',',
        'thousands_separator' => '.',
        'currency' => 'Rp',
        'currency_position' => 'After Amount',
    ), true),
    'company formatter respects currency position'
);
assertAmountFormat('1.01', formatAmountNumber(1.005, '2', '.', ''), 'positive midpoint rounding');
assertAmountFormat('-1.01', formatAmountNumber(-1.005, '2', '.', ''), 'negative midpoint rounding');
assertAmountFormat('2.68', formatAmountNumber(2.675, '2', '.', ''), 'positive 2.675 rounding');
assertAmountFormat('-2.68', formatAmountNumber(-2.675, '2', '.', ''), 'negative 2.675 rounding');
assertAmountFormat(
    '10,00 / 2.000,50',
    formatAmountListForCompany('10, 2000.5', (object) array(
        'precision' => '2',
        'decimals_separator' => ',',
        'thousands_separator' => '.',
    )),
    'canonical amount lists are formatted item by item'
);

echo 'Amount formatting tests passed.' . PHP_EOL;

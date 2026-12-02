<?php

namespace smoke;

use Castor\Attribute\AsTask;

defined('CASTOR_USE_CHDIR') || define('CASTOR_USE_CHDIR', true);

#[AsTask(description: 'Check that the compiled binary can use SQLite')]
function sqlite(): void
{
    $pdo = new \PDO('sqlite::memory:');

    echo 'SQLite ', $pdo->query('SELECT sqlite_version()')->fetchColumn(), \PHP_EOL;
}

#[AsTask(description: 'Check that the compiled binary can format a date in French, with the locales of ICU')]
function intl(): void
{
    $month = (new \IntlDateFormatter('fr_FR', \IntlDateFormatter::NONE, \IntlDateFormatter::NONE, pattern: 'MMMM yyyy'))->format(new \DateTimeImmutable('2026-12-01'));

    if ('décembre 2026' !== $month) {
        throw new \RuntimeException(\sprintf('ICU formats December 2026 in French as "%s": its French locale is missing.', $month));
    }

    echo 'ICU ', \INTL_ICU_VERSION, ': ', $month, \PHP_EOL;
}

<?php

declare(strict_types=1);

namespace Aternos\Hawk\Enums;

/**
 * Compression schemes of chunks in region files, stored in the byte before the chunk data
 */
class CompressionScheme
{
    public const int GZIP = 1;
    public const int ZLIB = 2;
    public const int UNCOMPRESSED = 3;
}

<?php

declare(strict_types=1);

namespace Aternos\Hawk;

use Aternos\Hawk\Enums\CompressionScheme;
use Aternos\Nbt\IO\Writer\ZLibCompressedStringWriter;
use Aternos\Nbt\NbtFormat;
use Aternos\Nbt\Tag\CompoundTag;
use Aternos\Nbt\Tag\ListTag;
use Exception;

class EntitiesChunk extends Chunk
{
    /**
     * @return void
     * @throws Exception
     */
    public function replaceTags(): void
    {
        $writer = (new ZLibCompressedStringWriter())->setFormat(NbtFormat::JAVA_EDITION);
        $this->tag->set($this->entitiesTagName, $this->createEntitiesTag());
        $this->tag->write($writer);
        $this->compressedData = $writer->getStringData();
        $this->compressedDataLength = strlen($this->compressedData);
        // The chunk may have been read with another scheme, but it is always written with ZLib
        $this->compressionScheme = CompressionScheme::ZLIB;
    }

    /**
     * @return ListTag
     * @throws Exception
     */
    public function createEntitiesTag(): ListTag
    {
        $entities = new ListTag();
        $entities->setContentType(CompoundTag::TYPE);
        foreach ($this->entities as $entity) {
            $entities[] = $entity->createTag();
        }
        return $entities;
    }
}
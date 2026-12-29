<?php

declare(strict_types=1);

namespace Aternos\Hawk\Versions\v2724;

use Aternos\Hawk\McCoordinates2D;
use Aternos\Hawk\McCoordinates3D;
use Aternos\Hawk\Section;
use Aternos\Hawk\Versions\v2586\BlockChunkV2586;
use Aternos\Nbt\Tag\CompoundTag;

class BlockChunkV2724 extends BlockChunkV2586
{
    /**
     * @param CompoundTag $tag
     * @param McCoordinates2D $coordinates
     * @param int $version
     * @return Section|null
     */
    public function newSectionFromTag(CompoundTag $tag, McCoordinates2D $coordinates, int $version): ?Section
    {
        return SectionV2724::newFromTag($tag, $coordinates, $version);
    }

    /**
     * @param McCoordinates3D $coordinates
     * @param int $version
     * @return Section
     */
    public function newEmptySection(McCoordinates3D $coordinates, int $version): Section
    {
        return SectionV2724::newEmpty($coordinates, $version);
    }

    public function setTags(): void
    {
        $this->tag->set($this->sectionsTagName, $this->createSectionsTag());
        $this->tag->set($this->blockEntitiesTagName, $this->createBlockEntitiesTag());
    }

}

<?php

declare(strict_types=1);

namespace Aternos\Hawk\Tests\Unit;

use Aternos\Hawk\BlockRegion;
use Aternos\Hawk\DataBlock;
use Aternos\Hawk\Exceptions\VersionNotSupportedException;
use Aternos\Hawk\File;
use Aternos\Hawk\McCoordinates3D;
use Exception;
use PHPUnit\Framework\Attributes\DataProvider;

class BlockRegionTest extends HawkTestCase
{
    /**
     * @param File[] $blockFiles
     * @param array $entitiesFiles
     * @return void
     * @throws Exception
     */
    #[DataProvider('provideSingleBlockFile')]
    public function testGetBlock(array $blockFiles, array $entitiesFiles): void
    {
        $region = new BlockRegion($blockFiles[0]);
        if (!$this->areBlocksSupportedInDataSet()) {
            $this->expectException(VersionNotSupportedException::class);
        }
        $block = $region->getBlock($this->getBlockCoords());
        $this->assertInstanceOf(DataBlock::class, $block);
        $this->assertEquals("minecraft:furnace", $block->getPaletteBlock()->getName());
        $this->closeFiles($blockFiles, $entitiesFiles);
    }

    /**
     * @param File[] $blockFiles
     * @param array $entitiesFiles
     * @return void
     * @throws Exception
     */
    #[DataProvider('provideSingleBlockFile')]
    public function testReplaceBlock(array $blockFiles, array $entitiesFiles): void
    {
        $region = new BlockRegion($blockFiles[0]);
        if (!$this->areBlocksSupportedInDataSet()) {
            $this->expectException(VersionNotSupportedException::class);
        }
        $block = $region->getBlock($this->getBlockCoords());
        $this->assertInstanceOf(DataBlock::class, $block);
        $this->assertEquals("minecraft:furnace", $block->getPaletteBlock()->getName());
        $region->replaceBlock($this->getBlockCoords(), "minecraft:wool");
        $block = $region->getBlock($this->getBlockCoords());
        $this->assertInstanceOf(DataBlock::class, $block);
        $this->assertEquals("minecraft:wool", $block->getPaletteBlock()->getName());
        $this->closeFiles($blockFiles, $entitiesFiles);
    }

    /**
     * Worlds that were upgraded contain chunks of different versions.
     * Up to 1.16.5, entities are stored in the block region, since 1.17 they have their own files.
     *
     * @return void
     * @throws Exception
     */
    public function testReadingNewerChunkKeepsEntitiesOfOlderChunk(): void
    {
        $versionsDirectory = __DIR__ . "/../../examples/resources/versions";
        $oldRegion = file_get_contents($versionsDirectory . "/1.16.5/region/r.0.0.mca");
        $newRegion = file_get_contents($versionsDirectory . "/1.17.1/region/r.0.0.mca");
        $oldLocation = unpack("N", $oldRegion)[1];
        $newLocation = unpack("N", $newRegion)[1];
        $oldChunk = substr($oldRegion, ($oldLocation >> 8) * 4096, ($oldLocation & 0xFF) * 4096);
        $newChunk = substr($newRegion, ($newLocation >> 8) * 4096, ($newLocation & 0xFF) * 4096);

        // The header takes the first two sectors, the old chunk becomes chunk 0, 0 and the new chunk becomes chunk 1, 0
        $oldSectorCount = $oldLocation & 0xFF;
        $newSectorCount = $newLocation & 0xFF;
        $header = pack("NN", (2 << 8) | $oldSectorCount, ((2 + $oldSectorCount) << 8) | $newSectorCount);
        $file = new File();
        $file->setFileName("r.0.0.mca");
        $file->setContent(str_pad($header, 2 * 4096, "\0") . $oldChunk . $newChunk);

        $region = new BlockRegion($file);
        $entities = $region->getAllEntitiesFromBlockChunk($this->getBlockCoords());
        $this->assertNotEmpty($entities);
        $entity = $entities[array_key_first($entities)];

        $region->getChunkFromBlock(new McCoordinates3D(16, 1, 0));

        $this->assertSame($entities, $region->getAllEntitiesFromBlockChunk($this->getBlockCoords()));
        $this->assertContains($entity, $region->getEntities($entity->getName(), $entity->getCoordinates()));
        $file->close();
    }
}

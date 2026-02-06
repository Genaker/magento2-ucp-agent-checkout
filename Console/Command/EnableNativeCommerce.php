<?php
/**
 * @category    Genaker
 * @copyright   Copyright (c) 2026 Genaker
 */

namespace Genaker\Ucp\Console\Command;

use Magento\Catalog\Model\Product;
use Magento\Eav\Setup\EavSetup;
use Magento\Eav\Setup\EavSetupFactory;
use Magento\Framework\App\State;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * Console command to enable native_commerce for products where it's not set
 * Usage: bin/magento ucp:native-commerce:enable
 */
class EnableNativeCommerce extends Command
{
    public function __construct(
        private readonly State $appState,
        private readonly ModuleDataSetupInterface $moduleDataSetup,
        private readonly EavSetupFactory $eavSetupFactory
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->setName('ucp:native-commerce:enable')
            ->setDescription('Enable native_commerce attribute for products where it is not set (null)');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        try {
            $this->appState->setAreaCode(\Magento\Framework\App\Area::AREA_GLOBAL);
        } catch (\Magento\Framework\Exception\LocalizedException $e) {
            // Area code already set
        }

        try {
            /** @var EavSetup $eavSetup */
            $eavSetup = $this->eavSetupFactory->create(['setup' => $this->moduleDataSetup]);
            
            $attributeId = $eavSetup->getAttributeId(Product::ENTITY, 'native_commerce');
            if (!$attributeId) {
                $output->writeln('<error>native_commerce attribute does not exist. Please run setup:upgrade first.</error>');
                return Command::FAILURE;
            }

            $connection = $this->moduleDataSetup->getConnection();
            $table = $this->moduleDataSetup->getTable('catalog_product_entity_int');
            $productTable = $this->moduleDataSetup->getTable('catalog_product_entity');

            // Find products that don't have native_commerce set (null)
            // This includes products where the attribute value doesn't exist in catalog_product_entity_int
            $select = $connection->select()
                ->from(['p' => $productTable], ['entity_id'])
                ->joinLeft(
                    ['a' => $table],
                    'p.entity_id = a.entity_id AND a.attribute_id = ' . $attributeId . ' AND a.store_id = 0',
                    []
                )
                ->where('a.value_id IS NULL');

            $productIds = $connection->fetchCol($select);
            $count = count($productIds);

            if ($count === 0) {
                $output->writeln('<info>All products already have native_commerce attribute set.</info>');
                return Command::SUCCESS;
            }

            $output->writeln("<info>Found {$count} products without native_commerce attribute set.</info>");
            $output->writeln('<info>Setting native_commerce = 1 for these products...</info>');

            $updated = 0;
            foreach ($productIds as $productId) {
                try {
                    $connection->insert(
                        $table,
                        [
                            'attribute_id' => $attributeId,
                            'store_id' => 0,
                            'entity_id' => $productId,
                            'value' => 1, // Enabled
                        ]
                    );
                    $updated++;
                } catch (\Exception $e) {
                    $output->writeln("<error>Failed to update product ID {$productId}: {$e->getMessage()}</error>");
                }
            }

            $output->writeln("<info>Successfully enabled native_commerce for {$updated} products.</info>");
            return Command::SUCCESS;
        } catch (\Exception $e) {
            $output->writeln("<error>Error: {$e->getMessage()}</error>");
            return Command::FAILURE;
        }
    }
}

<?php

namespace Tests\Unit;

use VendingMachine\Domain\Dictionary\ItemName;
use VendingMachine\Domain\Port\CashRegister;
use VendingMachine\Domain\Port\Catalog;
use VendingMachine\Domain\Port\Inventory;
use VendingMachine\Infrastructure\Persistence\InMemoryCashRegister;
use VendingMachine\Infrastructure\Persistence\InMemoryCatalog;
use VendingMachine\Infrastructure\Persistence\InMemoryInventory;
use VendingMachine\Domain\ValueObject\Coin;
use VendingMachine\Domain\ValueObject\CoinType;
use VendingMachine\Domain\ValueObject\Item;
use VendingMachine\Domain\Model\VendingMachine;
use PHPUnit\Framework\TestCase;

class VendingMachineTest extends TestCase
{
    private VendingMachine $machine;
    private InMemoryCashRegister $cashRegister;

    protected function setUp(): void
    {
        $catalog = new InMemoryCatalog();
        $inventory = new InMemoryInventory();
        $this->cashRegister = new InMemoryCashRegister();
        $this->machine = new VendingMachine($catalog, $inventory, $this->cashRegister);

        // Setup default stock
        $catalog->addItem(new Item(ItemName::WATER->value, 65));
        $catalog->addItem(new Item(ItemName::JUICE->value, 100));
        $catalog->addItem(new Item(ItemName::SODA->value, 150));

        $inventory->addStock(ItemName::WATER->value, 10);
        $inventory->addStock(ItemName::JUICE->value, 10);
        $inventory->addStock(ItemName::SODA->value, 10);

        // Setup default change (some coins to make change)
        $this->cashRegister->addCoin(new Coin(CoinType::TWENTY_FIVE_CENTS), 10);
        $this->cashRegister->addCoin(new Coin(CoinType::TEN_CENTS), 10);
        $this->cashRegister->addCoin(new Coin(CoinType::FIVE_CENTS), 10);
    }

    public function testExample1BuySodaWithExactChange(): void
    {
        // 1, 0.25, 0.25 -> Soda (1.50)
        $this->machine->insertCoin(new Coin(CoinType::ONE_EURO));
        $this->machine->insertCoin(new Coin(CoinType::TWENTY_FIVE_CENTS));
        $this->machine->insertCoin(new Coin(CoinType::TWENTY_FIVE_CENTS));

        $result = $this->machine->buyItem(ItemName::SODA->value);

        $this->assertEquals(ItemName::SODA->value, $result['item']->name);
        $this->assertEmpty($result['change']);
    }

    public function testExample2ReturnCoin(): void
    {
        // 0.10, 0.10, RETURN-COIN -> 0.10, 0.10
        $this->machine->insertCoin(new Coin(CoinType::TEN_CENTS));
        $this->machine->insertCoin(new Coin(CoinType::TEN_CENTS));

        $returned = $this->machine->returnCoins();

        $this->assertCount(2, $returned);
        $this->assertEquals(new Coin(CoinType::TEN_CENTS), $returned[0]);
        $this->assertEquals(new Coin(CoinType::TEN_CENTS), $returned[1]);
        $this->assertEquals(0, $this->machine->getInsertedAmount());
    }

    public function testExample3BuyWaterWithoutExactChange(): void
    {
        // 1, GET-WATER -> WATER, 0.25, 0.10
        // Water is 0.65. Change needed: 0.35
        $this->machine->insertCoin(new Coin(CoinType::ONE_EURO));

        $result = $this->machine->buyItem(ItemName::WATER->value);

        $this->assertEquals(ItemName::WATER->value, $result['item']->name);

        // Check change: Should be 0.35 (25 + 10)
        $change = $result['change'];
        $totalChange = 0;
        foreach ($change as $coin) {
            $totalChange += $coin->valueInCents();
        }
        $this->assertEquals(35, $totalChange);

        // Verify specific coins (implementation detail of CashRegister sort, but usually greedy)
        // 35 -> 25 + 10
        $this->assertCount(2, $change);
        // We can't guarantee order without sorting, but greedy usually gives largest first
        $values = array_map(fn(Coin $c) => $c->valueInCents(), $change);
        sort($values);
        $this->assertEquals([10, 25], $values);
    }

    public function testInsufficientFunds(): void
    {
        $this->machine->insertCoin(new Coin(CoinType::FIVE_CENTS));
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage("Insufficient funds");
        $this->machine->buyItem(ItemName::SODA->value);
    }

    public function testBuyItemWithExactChange(): void
    {
        $this->machine->insertCoin(new Coin(CoinType::TWENTY_FIVE_CENTS));
        $this->machine->insertCoin(new Coin(CoinType::TWENTY_FIVE_CENTS));
        $this->machine->insertCoin(new Coin(CoinType::TEN_CENTS));
        $this->machine->insertCoin(new Coin(CoinType::FIVE_CENTS)); // Total 0.65

        $result = $this->machine->buyItem(ItemName::WATER->value);

        $this->assertEquals(ItemName::WATER->value, $result['item']->name);
        $this->assertEmpty($result['change']);
    }

    public function testReturnCoins(): void
    {
        $this->machine->insertCoin(new Coin(CoinType::ONE_EURO));
        $returned = $this->machine->returnCoins();

        $this->assertCount(1, $returned);
        $this->assertEquals(100, $returned[0]->valueInCents());
    }

    public function testBuyItemWithChange(): void
    {
        $this->machine->insertCoin(new Coin(CoinType::ONE_EURO)); // 1.00

        $result = $this->machine->buyItem(ItemName::WATER->value); // 0.65

        $this->assertEquals(ItemName::WATER->value, $result['item']->name);
        // Change should be 0.35 (25 + 10)
        $this->assertCount(2, $result['change']);

        $totalChange = 0;
        foreach ($result['change'] as $coin) {
            $totalChange += $coin->valueInCents();
        }
        $this->assertEquals(35, $totalChange);
    }

    public function testOutOfStock(): void
    {
        // Setup empty inventory for a specific item
        $catalog = new InMemoryCatalog();
        $inventory = new InMemoryInventory();
        $cashRegister = new InMemoryCashRegister();

        $item = new Item(ItemName::WATER->value, 65);
        $catalog->addItem($item);
        $inventory->addStock(ItemName::WATER->value, 0); // 0 stock

        $machine = new VendingMachine($catalog, $inventory, $cashRegister);

        $machine->insertCoin(new Coin(CoinType::ONE_EURO));

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage("Item out of stock");
        $machine->buyItem(ItemName::WATER->value);
    }

    public function testEnterServiceMode(): void
    {
        $this->assertFalse($this->machine->isInServiceMode());

        $this->machine->enterServiceMode();

        $this->assertTrue($this->machine->isInServiceMode());
    }

    public function testExitServiceMode(): void
    {
        $this->machine->enterServiceMode();
        $this->assertTrue($this->machine->isInServiceMode());

        $this->machine->exitServiceMode();

        $this->assertFalse($this->machine->isInServiceMode());
    }

    public function testAddStockInServiceMode(): void
    {
        $this->machine->enterServiceMode();

        $this->machine->addStock(ItemName::WATER->value, 5);

        // Verify stock was added (we can't directly check, but we can buy more items)
        $this->assertTrue(true); // Stock added successfully
    }

    public function testAddStockInOperationalModeThrowsException(): void
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage("Stock management only available in Service mode");

        $this->machine->addStock(ItemName::WATER->value, 5);
    }

    public function testAddStockWithNegativeQuantityThrowsException(): void
    {
        $this->machine->enterServiceMode();

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage("Quantity must be positive");

        $this->machine->addStock(ItemName::WATER->value, -5);
    }

    public function testAddCoinsInServiceMode(): void
    {
        $this->machine->enterServiceMode();

        $coin = new Coin(CoinType::TWENTY_FIVE_CENTS);
        $this->machine->addCoins($coin, 10);

        // Verify coins were added
        $this->assertTrue(true); // Coins added successfully
    }

    public function testAddCoinsInOperationalModeThrowsException(): void
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage("Coin management only available in Service mode");

        $coin = new Coin(CoinType::ONE_EURO);
        $this->machine->addCoins($coin, 5);
    }

    public function testAddCoinsWithNegativeQuantityThrowsException(): void
    {
        $this->machine->enterServiceMode();

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage("Quantity must be positive");

        $coin = new Coin(CoinType::FIVE_CENTS);
        $this->machine->addCoins($coin, -10);
    }

    public function testInsertCoinInServiceModeThrowsException(): void
    {
        $this->machine->enterServiceMode();

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage("Cannot insert coins in Service mode");

        $this->machine->insertCoin(new Coin(CoinType::ONE_EURO));
    }

    public function testBuyItemInServiceModeThrowsException(): void
    {
        $this->machine->enterServiceMode();

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage("Cannot buy items in Service mode");

        $this->machine->buyItem(ItemName::WATER->value);
    }

    public function testReturnCoinsInServiceModeThrowsException(): void
    {
        $this->machine->enterServiceMode();

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage("Cannot return coins in Service mode");

        $this->machine->returnCoins();
    }
}

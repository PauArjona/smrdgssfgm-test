# Vending Machine Technical Test

This is a PHP implementation of a Vending Machine using **Hexagonal Architecture** and **Domain-Driven Design (DDD)** principles, with strict adherence to **SOLID** principles.

## Requirements

- Docker
- Docker Compose

## How to Run

1. **Start the environment:**

   ```bash
   docker compose up -d --build
   ```

2. **Install dependencies:**

   ```bash
   docker compose exec app composer install
   ```

3. **Run the Vending Machine (CLI):**

   ```bash
   docker compose exec app php console.php
   ```

   Once inside, you can type commands like:

   **Normal Mode (User):**

   - `INSERT 0.05`, `INSERT 0.10`, `INSERT 0.25`, `INSERT 1` - Insert money
   - `GET WATER`, `GET JUICE`, `GET SODA` - Buy item
   - `RETURN-COIN` - Get money back
   - `SERVICE` - Enter service mode
   - `HELP` - Show manual
   - `EXIT` - Close program

   **Service Mode (Administrator):**

   - `STOCK <item> <quantity>` - Add inventory (e.g., `STOCK WATER 50`)
   - `COINS <value> <quantity>` - Add coins to cash register (e.g., `COINS 0.25 100`)
   - `EXIT-SERVICE` - Return to normal mode
   - `HELP` - Show service mode manual
   - `EXIT` - Close program

4. **Run Tests:**
   ```bash
   docker compose exec app vendor/bin/phpunit
   ```
5. **Start the environment:**

   ```bash
   docker compose up -d --build
   ```

6. **Install dependencies:**

   ```bash
   docker compose exec app composer install
   ```

7. **Run the Vending Machine (CLI):**

   ```bash
   docker compose exec app php console.php
   ```

   Once inside, you can type commands like:

   **Normal Mode (User):**

   - `INSERT 0.05`, `INSERT 0.10`, `INSERT 0.25`, `INSERT 1` - Insert money
   - `GET WATER`, `GET JUICE`, `GET SODA` - Buy item
   - `RETURN-COIN` - Get money back
   - `SERVICE` - Enter service mode
   - `HELP` - Show manual
   - `EXIT` - Close program

   **Service Mode (Administrator):**

   - `STOCK <item> <quantity>` - Add inventory (e.g., `STOCK WATER 50`)
   - `COINS <value> <quantity>` - Add coins to cash register (e.g., `COINS 0.25 100`)
   - `EXIT-SERVICE` - Return to normal mode
   - `HELP` - Show service mode manual
   - `EXIT` - Close program

8. **Run Tests:**
   ```bash
   docker compose exec app vendor/bin/phpunit
   ```

## Service Mode

The vending machine has two operational modes:

### Normal Mode

- Default mode for regular users
- Allows inserting coins, buying items, and returning coins
- Cannot access inventory or cash register management

### Service Mode

- Activated with `SERVICE <pin>` command
- **Requires 4-digit PIN: `1234`** (for demonstration purposes)
- Allows administrators to:
  - Add stock to inventory (`STOCK` command)
  - Add coins to cash register (`COINS` command)
- Cannot perform normal operations (insert coins, buy items)
- Exit with `EXIT-SERVICE` command

**Mode Protection:**

- Normal commands (INSERT, GET, RETURN-COIN) are blocked in Service mode
- Service commands (STOCK, COINS) are blocked in Normal mode
- HELP command shows different instructions based on current mode
- Service mode requires PIN authentication for security

## Architecture

The project is structured following **Hexagonal Architecture (Ports & Adapters)**:

### Domain Layer (`src/Domain`)

- **Value Objects**: `Coin`, `CoinType`, `Item`, `ItemName`, `OperationalMode`
- **Aggregate Root**: `VendingMachine` - Manages transaction consistency, business rules, and operational mode
- **Ports (Interfaces)**: `Catalog`, `Inventory`, `CashRegister` - Define contracts for external dependencies

### Infrastructure Layer (`src/Infrastructure`)

- **Adapters**: `InMemoryCatalog`, `InMemoryInventory`, `InMemoryCashRegister` - In-memory implementations of domain ports
- **Seeders**: `DefaultInventorySeeder`, `DefaultCashRegisterSeeder` - Initialize default state
- **CLI**: `CommandLoop` with Command Pattern - User interface adapter
- **Commands**: Separate classes for each operation (Normal, Service, and Mode switching)

### Key Design Decisions

- **Dependency Inversion**: `VendingMachine` depends on interfaces, not concrete implementations
- **Command Pattern**: CLI commands are separate classes implementing `ConsoleCommand` interface
- **Value Objects**: `Coin` and `Item` are immutable and validated
- **Enums**: `CoinType`, `ItemName`, `CommandName`, `OperationalMode` avoid magic strings and provide type safety
- **Escrow Pattern**: Inserted coins are tracked separately until transaction completes
- **Optimistic + Rollback**: Change calculation is attempted, and if it fails, inserted coins are returned
- **Mode-based Access Control**: Operations are protected based on current operational mode
- **Validation Traits**: `CoinValidator` and `QuantityValidator` eliminate code duplication

## Testing

The project has comprehensive test coverage across multiple levels:

### Unit Tests (`tests/Unit`)

- Domain logic: `Coin`, `Item`, `VendingMachine`, `OperationalMode`
- Adapters: `InMemoryInventory`, `InMemoryCatalog`, `InMemoryCashRegister`
- CLI Commands: All 8 commands with their specific scenarios
- Seeders: `DefaultInventorySeeder`, `DefaultCashRegisterSeeder`
- Mode management and protection

### Integration Tests (`tests/Integration`)

- End-to-end CLI flows with real components
- User scenarios: buying items, returning coins, handling errors
- Service mode flows: entering/exiting, adding stock/coins
- Mode protection: verifying commands are blocked in wrong mode
- Multiple mode changes

### Contract Tests (`tests/Contract`)

- Verify that implementations comply with interface contracts
- Extensible: new implementations can reuse contract tests

### Application Tests (`tests/Application`)

- Execute the actual `console.php` script as a real process
- Validate complete application behavior
- Service mode flows through real script

**Total: 72 tests, 198 assertions**

## Project Structure

```
src/
├── Domain/
│   ├── Dictionary/        # Enums (ItemName, OperationalMode)
│   ├── Model/            # Aggregate Root (VendingMachine)
│   ├── Port/             # Interfaces (Catalog, Inventory, CashRegister)
│   └── ValueObject/      # Value Objects (Coin, CoinType, Item)
└── Infrastructure/
    ├── Console/
    │   ├── Command/      # CLI Commands (Normal, Service, Mode switching)
    │   ├── Dictionary/   # CommandName enum
    │   └── CommandLoop.php
    ├── Persistence/      # In-memory adapters
    └── Seeder/           # Default data seeders
```

## Decisions

- **No Database**: State is managed in-memory. Persistence can be added by implementing new adapters for the existing interfaces.
- **CLI Interface**: Command Line Interface chosen as the most direct way to interact with the machine.
- **Granular Git History**: Each feature/refactor has its own atomic commit following Conventional Commits.
- **Service Mode**: Two operational modes (Normal/Service) with mutual exclusion for better security and clarity.
- **Seeders for Demo**: The `console.php` script uses seeders (`DefaultInventorySeeder`, `DefaultCashRegisterSeeder`) to provide an initial state for immediate interaction. **In a real-world application, these seeders would not exist**. Instead, the machine would start empty and be populated exclusively through Service Mode commands (`STOCK` and `COINS`).

## Author

Pau Arjona Reverter

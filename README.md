# Sproutly Backend Interview Test
To ensure data integrity in transactions ledger, I implemented simple double entry system for wallets and transactions, where each transaction must have at least one `debit` and one `credit` entry. Such that the sum of all debits and credits for each transaction sums up to `zero`. This approach sets a solid foundation for more complex transaction flows.

To actualize this, I maintain three tables `wallets`, to keep track of user balances, `transactions` to store general metadata about a particular transaction, and `transaction_entries` which contains the actual monetary movement for a transaction. It will contain `at least two(2)` entries for a particular transaction(debit and credit).

## Design Choices
- On the `wallets` table, I chose to maintain to types of balances, `book_balance` and `available_balance`. This comes in handy when third party APIs are introduced and some form of network delays is inevitable.

- Also, I held the assumption that a user could maintain multiple wallets, in case of multi-currency wallets systems. To prevent a user will have two wallets of the same currency, I put a composite unique constraint on (user_id, currency) wallets table.

- Double entry transaction ledger with `transaction` and `transaction_entries` table.

## Setup
To run this project locally, you should have PHP, Composer & [Docker](https://docs.docker.com/get-started/get-docker) installed

Clone the repository

```bash
git@github.com:oxiginedev/sproutly-backend-test.git
```

Change working directory and install project dependencies

```bash
cd sproutly-backend-test

composer install
```

Prepare project

```bash
cp .env.example .env
php artisan key:generate
```

Start up docker

```bash
./vendor/bin/sail up
```

## Documentation

This project was documented with Postman. Collection can be found within `docs` folder of this repository.

## Test
All tests passing

```bash
composer test
```

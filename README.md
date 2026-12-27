# Soccer Payment Tracker

A simple web application for organizing soccer games and tracking player payments. Add games, register players, update the amount each player has paid, and view outstanding balances for each game.

Built with PHP, HTML, and CSS, the app stores records in plain-text files without requiring a database.

## Features

- Add soccer games with a date and fee per player.
- Automatically assign a unique Game ID to each new game.
- View all registered games and their fees.
- Register players for an existing game with an initial payment, including zero.
- Prevent duplicate registration for the same player name and game.
- Update a player’s total amount paid.
- View player payment statuses: **Paid**, **Partial**, or **Unpaid**.
- View the number of players, expected payments, collected payments, and outstanding balance for each game.
- Validate form inputs and prevent payments from exceeding the game fee.

## Technology

| Technology | Purpose |
| --- | --- |
| PHP | Form processing, validation, sessions, and file storage |
| HTML | Pages, forms, navigation, and tables |
| CSS | Shared page styling |
| Plain-text `.dat` files | Persistent game and payment records |

## Project Files

| File | Purpose |
| --- | --- |
| `index.html` | Homepage with links to the application’s main pages |
| `addgame.php` | Add games and generate Game IDs |
| `games.php` | Display registered games |
| `payments.php` | Register players, update payment totals, and display payment statuses |
| `summary.php` | Display payment totals for each game |
| `styles.css` | Shared styles for all pages |
| `games.dat` | Game records |
| `payments.dat` | Player registration and payment records |

## Run Locally

### Requirements

- PHP installed and available in your terminal
- A web browser
- Read and write access to `games.dat` and `payments.dat` for the PHP process

### Setup

1. Clone or download the repository.
2. Keep all project files in the same directory. The homepage should be named `index.html`; if your downloaded copy is named `index(1).html`, rename it.
3. Ensure `games.dat` and `payments.dat` exist. Keep the included records for a demo, or back them up and empty both files for a fresh start.
4. Open a terminal in the project directory and start PHP’s local development server:

   ```bash
   php -S localhost:8000
   ```

5. Visit [http://localhost:8000/index.html](http://localhost:8000/index.html).

The PHP pages must be served through PHP. Opening the homepage directly from your file manager will not run the server-side functionality. PHP’s built-in server is intended for local development.

## Usage

### 1. Add a Game

Open **Add Game**, enter a date in `YYYY-MM-DD` format and a positive whole-number fee, then submit the form. The app assigns the next Game ID based on the highest ID already stored.

Use **Add Another Game** when entering another game. A session flag helps prevent the same game submission from being saved again on refresh.

### 2. Register Players

Open **Payments** and enter an existing Game ID, the player’s name, and the amount already paid. Enter `0` for an unpaid player.

Player names currently accept English letters and spaces. Registration checks use the Game ID and exact player name, so use consistent spelling and capitalization.

### 3. Update Payments

Under **Update Player Payment**, enter the Game ID, the same player name used during registration, and the **new total amount paid**.

For example, if a player has paid $3 and later pays another $7, enter `10` as the new total.

### 4. View the Summary

Open **Summary** to view each game’s registered player count and payment totals.

| Metric | Calculation |
| --- | --- |
| Expected | Registered players × fee per player |
| Collected | Sum of recorded payments for that game |
| Outstanding | Expected − collected |

## Data Format

Each `.dat` file stores one comma-separated record per line.

### `games.dat`

```text
GameID,YYYY-MM-DD,FeePerPlayer
```

Example record:

```text
1,2026-11-15,10
```

### `payments.dat`

```text
GameID,PlayerName,AmountPaid
```

Example record:

```text
1,Arjun,10
```

These format descriptions are not header rows; the actual files contain records only. Payment updates replace the matching record’s total rather than creating a history of individual transactions.

## Current Limitations

- Fees and payments accept whole-number amounts only; decimal amounts are not supported.
- Player names do not support accents, hyphens, apostrophes, or digits.
- Date validation checks the `YYYY-MM-DD` pattern rather than full calendar validity.
- Data is stored in local text files, so back up both `.dat` files before clearing or editing records.

The app records payments for tracking purposes; it does not process online payments.

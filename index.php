<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Wallet</title>
    <link rel="stylesheet" href="components/ui/layout.css">
</head>

<body>
    <header>
        <h1>My Wallet</h1>
    </header>
    <main>
        <!-- ACCOUNTS DISPLAY -->
        <div class="account_container">
            <div class="item">
                <div class="account_name"><strong>RESERVE</strong></div>
                <div class="amount">100000.00 Ar</div>
            </div>
            <div class="item">
                <div class="account_name"><strong>BUSES</strong></div>
                <div class="amount">10000.00 Ar</div>
            </div>
            <div class="item">
                <div class="account_name"><strong>LUNCHES</strong></div>
                <div class="amount">30000.00 Ar</div>
            </div>
            <div class="item">
                <div class="account_name"><strong>SNACKS</strong></div>
                <div class="amount">15000.00 Ar</div>
            </div>
            <div class="item">
                <div class="account_name"><strong>BARBER</strong></div>
                <div class="amount">6000.00 Ar</div>
            </div>
            <div class="item">
                <div class="account_name"><strong>LAUNDRY</strong></div>
                <div class="amount">3000.00 Ar</div>
            </div>
            <!-- AMOUNT TOTAL -->
            <div class="item">
                <div class="account_name total"><strong>TOTAL</strong></div>
                <div class="amount total"><strong>100000.00 Ar</strong></div>
            </div>
        </div>

        <!-- TRANSACT FORMULAR -->
        <dialog id="transact">
            <div class="layout">
                <h2>TRANSACT</h2>
                <form action="" method="POST">
                    <div class="input">
                        <label for="account">Select an account: </label>
                        <select name="account_selected" id="account">
                            <option value="reserve">Reserve</option>
                            <option value="buses">Buses</option>
                            <option value="lunches">Lunches</option>
                            <option value="snacks">Snacks</option>
                            <option value="barber">Barber</option>
                            <option value="laundry">Laundry</option>
                        </select>
                    </div>

                    <div class="input">
                        <label for="action">Select an operation: </label>
                        <select name="action" id="action">
                            <option value="deposit">Deposit</option>
                            <option value="withdraw">Withdraw</option>
                            <option value="transfer">Transfer</option>
                        </select>
                    </div>

                    <div class="input" id="transfer">
                        <label for="transfer_account">Select the account destinated for the transfer: </label>
                        <select name="account_transfer" id="transfer_account">
                            <option value="reserve">Reserve</option>
                            <option value="buses">Buses</option>
                            <option value="lunches">Lunches</option>
                            <option value="snacks">Snacks</option>
                            <option value="barber">Barber</option>
                            <option value="laundry">Laundry</option>
                        </select>
                    </div>

                    <div class="input">
                        <label for="description">Add a description: </label>
                        <input type="text" name="description" id="description" required>
                    </div>

                    <div class="button_container">
                        <button class="action_button" type="submit"><strong>PROCEED</strong></button>
                        <button class="action_button cancel" type="reset"
                            onclick="document.getElementById('transact').close()">
                            <strong>Cancel</strong>
                        </button>
                    </div>
                </form>
            </div>
        </dialog>

        <!-- HISTORY DIALOG -->
        <dialog id="history">
            <div class="layout">
                <h2>HISTORY</h2>
                <table>
                    <tr>
                        <th>Account</th>
                        <th>Amount</th>
                        <th>Description</th>
                        <th>Date</th>
                    </tr>
                    <tr>
                        <td class="deposit">Mvola</td>
                        <td class="deposit">20000.00 Ar</td>
                        <td>Deposit from my dad</td>
                        <td>2026-12-20 12:25:15</td>
                    </tr>
                    <tr>
                        <td class="withdraw">Reserve</td>
                        <td class="withdraw">5000.00 Ar</td>
                        <td>Bought 2 eggs.</td>
                        <td>2026-12-23 07:05:15</td>
                    </tr>
                    <tr>
                        <td class="transfer">
                            <div class="td_layout">
                                <div class="withdraw">Mvola</div> ->
                                <div class="deposit">Cash</div>
                            </div>
                        </td>
                        <td class="deposit">15000.00 Ar</td>
                        <td>For a shopping</td>
                        <td>2026-12-25 05:30:25</td>
                    </tr>
                </table>
                <div class="button_container">
                    <button class="action_button" onclick="document.getElementById('history').close()">Close</button>
                </div>
            </div>
        </dialog>

        <!-- BUTTONS -->
        <div class="button_container">
            <button class="action_button" onclick="document.getElementById('transact').showModal()">
                <strong>TRANSACT</strong>
            </button>
            <button class="action_button" onclick="document.getElementById('history').showModal()">
                <strong>CHECK HISTORY</strong>
            </button>
        </div>
    </main>
    <footer><strong>&copy;2026 MyWallet</strong> - RAJAONARISON Allen Ornish</footer>
</body>

</html>
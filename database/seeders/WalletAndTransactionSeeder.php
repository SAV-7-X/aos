<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Wallet;
use App\Models\Transaction;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WalletAndTransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear existing data
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Transaction::truncate();
        Wallet::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Get all users
        $users = User::all();
        
        if ($users->count() === 0) {
            // Create a test user if none exists
            $users = User::factory(5)->create();
        }

        // Create wallets for each user
        foreach ($users as $user) {
            $wallet = Wallet::create([
                'user_id' => $user->id,
                'balance' => 1000, // Initial balance
                'last_transaction' => now(),
            ]);

            // Create transactions for each wallet
            $this->createTransactions($wallet);
        }
    }

    /**
     * Create transactions for a wallet
     */
    private function createTransactions($wallet)
    {
        $transactionTypes = ['credit', 'debit'];
        $transactionStatus = ['pending', 'completed', 'failed'];
        
        // Create between 3 and 8 random transactions for each wallet
        $numTransactions = rand(3, 8);
        
        for ($i = 0; $i < $numTransactions; $i++) {
            $isCredit = $transactionTypes[rand(0, 1)] === 'credit';
            $amount = rand(50, 500);
            $openingAmount = $wallet->balance;
            
            if ($isCredit) {
                $type = 'credit';
                $closingAmount = $openingAmount + $amount;
            } else {
                $type = 'debit';
                $closingAmount = $openingAmount - $amount;
                // Prevent negative balance
                if ($closingAmount < 0) {
                    $closingAmount = 0;
                    $amount = $openingAmount;
                }
            }
            
            // Create the transaction
            Transaction::create([
                'wallet_id' => $wallet->id,
                'amount' => $amount,
                'type' => $type,
                'description' => $isCredit ? 'Deposit' : 'Withdrawal',
                'reference' => 'REF-' . strtoupper(substr(md5(rand()), 0, 8)),
                'utr' => 'UTR' . rand(100000, 999999),
                'remark' => $isCredit ? 'Deposit to account' : 'Withdrawal from account',
                'opening_amount' => $openingAmount,
                'closing_amount' => $closingAmount,
                'status' => $transactionStatus[rand(0, 2)],
                'created_at' => now()->subHours(rand(1, 72)), // Random time in the last 3 days
            ]);
            
            // Update wallet balance for the next transaction
            $wallet->balance = $closingAmount;
        }
        
        // Update the wallet's last transaction time and save
        $wallet->last_transaction = now();
        $wallet->save();
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Data\ErpData;

class TransactionController extends Controller
{
    // GET /api/transactions/summary
    public function summary()
    {
        $transactions = ErpData::getTransactions();

        $totalTransaction = count($transactions);

        $totalNominal = 0;

        foreach ($transactions as $transaction) {

            $totalNominal += $transaction['total'];

        }

        $average = $totalNominal / $totalTransaction;

        return response()->json([
            'total_transaction' => $totalTransaction,
            'total_nominal' => $totalNominal,
            'average_transaction' => $average
        ]);
    }

    // GET /api/transactions/customer/{name}
    public function customer($name)
    {
        $transactions = ErpData::getTransactions();

        $result = [];

        foreach ($transactions as $transaction) {

            if (
                strtolower($transaction['customer'])
                ==
                strtolower($name)
            ) {

                $result[] = $transaction;

            }
        }

        return response()->json($result);
    }
}
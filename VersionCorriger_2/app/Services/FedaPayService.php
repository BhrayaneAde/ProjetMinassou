<?php

namespace App\Services;

use FedaPay\FedaPay;
use FedaPay\Transaction;
use Exception;

class FedaPayService
{
    public function __construct()
    {
        FedaPay::setApiKey(config('fedapay.secret_key'));
        FedaPay::setEnvironment(config('fedapay.sandbox') ? 'sandbox' : 'live');
    }

    /**
     * Créer une transaction de paiement
     */
    public function createTransaction($amount, $description, $customerData = [])
    {
        try {
            $transaction = Transaction::create([
                'description' => $description,
                'amount' => $amount,
                'currency' => [
                    'iso' => config('fedapay.currency', 'XOF')
                ],
                'callback_url' => config('fedapay.callback_url'),
                'cancel_url' => config('fedapay.cancel_url'),
                'return_url' => config('fedapay.return_url'),
                'customer' => [
                    'firstname' => $customerData['firstname'] ?? '',
                    'lastname' => $customerData['lastname'] ?? '',
                    'email' => $customerData['email'] ?? '',
                    'phone_number' => [
                        'number' => $customerData['phone'] ?? '',
                        'country' => $customerData['country'] ?? 'BJ'
                    ]
                ]
            ]);

            return [
                'success' => true,
                'transaction_id' => $transaction->id,
                'token' => $transaction->token,
                'url' => $transaction->url
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Vérifier le statut d'une transaction
     */
    public function getTransactionStatus($transactionId)
    {
        try {
            $transaction = Transaction::retrieve($transactionId);
            
            return [
                'success' => true,
                'status' => $transaction->status,
                'transaction' => $transaction
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Traiter le webhook de FedaPay
     */
    public function handleWebhook($payload, $signature)
    {
        try {
            // Vérifier la signature du webhook
            $expectedSignature = hash_hmac('sha256', $payload, config('fedapay.webhook_secret'));
            
            if (!hash_equals($expectedSignature, $signature)) {
                throw new Exception('Invalid webhook signature');
            }

            $data = json_decode($payload, true);
            
            return [
                'success' => true,
                'event' => $data['name'] ?? null,
                'transaction' => $data['entity'] ?? null
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Initier un paiement mobile money
     */
    public function initiateMobilePayment($amount, $phone, $description, $customerData = [], $returnUrl = null, $cancelUrl = null)
    {
        try {
            $transaction = Transaction::create([
                'description' => $description,
                'amount' => $amount,
                'currency' => [
                    'iso' => config('fedapay.currency', 'XOF')
                ],
                'callback_url' => config('fedapay.callback_url'),
                'cancel_url' => $cancelUrl ?: config('fedapay.cancel_url'),
                'return_url' => $returnUrl ?: config('fedapay.return_url'),
                'customer' => [
                    'firstname' => $customerData['firstname'] ?? '',
                    'lastname' => $customerData['lastname'] ?? '',
                    'email' => $customerData['email'] ?? '',
                    'phone_number' => [
                        'number' => $phone,
                        'country' => $customerData['country'] ?? 'BJ'
                    ]
                ]
            ]);

            // Générer le token de paiement
            $token = $transaction->generateToken();

            return [
                'success' => true,
                'transaction_id' => $transaction->id,
                'token' => $token->token,
                'url' => $token->url
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }
}

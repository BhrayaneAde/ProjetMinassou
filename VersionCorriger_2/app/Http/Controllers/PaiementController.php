<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Paiement;
use App\Models\Assurance;
use App\Services\FedaPayService;

class PaiementController extends Controller
{
    protected $fedaPayService;

    public function __construct(FedaPayService $fedaPayService)
    {
        $this->fedaPayService = $fedaPayService;
    }

    public function index(){
        $Paiement = Paiement::with(['user','assurance.client'])->orderBy('id','desc')->get();
        return response()->json([
            "Paiement"=>$Paiement,
        ]);
    }

    public function createPaiement(Request $request){
        $this->validate($request,[
            'assurance_id' => 'required|exists:assurances,id',
            'method_paiement' => 'required|in:cash,momo',
            'montant' => 'required|numeric|min:100',
            'user_id' => 'required|exists:users,id',
            'phone' => 'nullable|string',
            'select_phone' => 'nullable|string',
        ]);

        // Normalize types
        $assuranceId = (int) $request->assurance_id;
        $method = (string) $request->method_paiement;
        $amount = (int) $request->montant;
        $userId = (int) $request->user_id;
        $phone = $request->phone ? (string) $request->phone : null;
        $selectPhone = $request->select_phone ? (string) $request->select_phone : null;

        $status = $method === 'cash' ? 'completed' : 'pending';

        $paiement = Paiement::create([
            'assurance_id' => $assuranceId,
            'method_paiement' => $method,
            'select_phone' => $selectPhone,
            'phone' => $phone,
            'montant' => $amount,
            'user_id' => $userId,
            'status' => $status,
        ]);

        // For cash payments, immediately recalculate assurance status
        if ($status === 'completed') {
            $this->recalculateAssuranceStatus($assuranceId);
        }

        return response()->json([
            'success' => true,
            'Paiement' => $paiement
        ]);
    }

    /**
     * Initier un paiement avec FedaPay
     */
    public function initiateFedaPayPayment(Request $request)
    {
        $this->validate($request, [
            'assurance_id' => 'required|exists:assurances,id',
            'montant' => 'required|numeric|min:100',
            'phone' => 'required|string',
            'user_id' => 'required|exists:users,id',
            'method_paiement' => 'required|in:cash,momo',
            'return_url' => 'nullable|url',
            'cancel_url' => 'nullable|url',
            'epargne_id' => 'nullable|integer'
        ]);

        try {
            // Récupérer les informations de l'assurance et du client
            $assurance = \App\Models\Assurance::with('client')->find($request->assurance_id);

            // Normaliser les types pour aligner front/back
            $amount = (int) $request->montant;
            $phone = (string) $request->phone;
            $assuranceId = (int) $request->assurance_id;
            $userId = (int) $request->user_id;
            $method = (string) $request->method_paiement; // dynamic storage per request

            $customerData = [
                'firstname' => $assurance->client->prenom,
                'lastname' => $assurance->client->nom,
                'email' => $assurance->client->email,
                'phone' => $phone,
                'country' => 'BJ' // Bénin par défaut
            ];

            $description = "Paiement assurance - Police: " . $assurance->code;

            // Créer la transaction FedaPay
            $result = $this->fedaPayService->initiateMobilePayment(
                $amount,
                $phone,
                $description,
                $customerData,
                $request->input('return_url'),
                $request->input('cancel_url')
            );

            if ($result['success']) {
                // Enregistrer le paiement en base avec le statut en attente
                $paiement = Paiement::create([
                    'assurance_id' => $assuranceId,
                    'epargne_id' => $request->input('epargne_id') ? (int) $request->input('epargne_id') : null,
                    // Store the method provided by the frontend (must be one of ['cash','momo'])
                    'method_paiement' => $method,
                    'select_phone' => $request->select_phone ?? null,
                    'phone' => $phone,
                    'montant' => $amount,
                    'user_id' => $userId,
                    'fedapay_transaction_id' => $result['transaction_id'],
                    'status' => 'pending'
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Transaction initiée avec succès',
                    'paiement' => $paiement,
                    'payment_url' => $result['url'],
                    'transaction_id' => $result['transaction_id']
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur lors de l\'initiation du paiement',
                    'error' => $result['error']
                ], 400);
            }

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur serveur',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function showPaiement($id){
        $Paiement = Paiement::find($id);
        return response()->json([
            "Paiement"=>$Paiement
        ]);
    }

    public function clientPaiement($client_id){
        $Paiement = Paiement::whereHas('assurance', function ($query) use ($client_id){
            $query->where('client_id', $client_id);
        })->with(['user', 'assurance.client'])->get();

        return response()->json([
            'Paiement'=>$Paiement
        ]);
    }

    public function updatePaiement(Request $request, $id){
        $data = Paiement::find($id);
        $Paiement = $data->update($request->all());
        return response()->json([
            "Paiement"=>$Paiement
        ]);
    }

    public function deletePaiement($id){
        $data = Paiement::find($id);
        $Paiement = $data->delete();
        return response()->json([
            "Paiement"=>$Paiement
        ]);
    }

    /**
     * Webhook pour recevoir les notifications de FedaPay
     */
    public function fedaPayWebhook(Request $request)
    {
        $payload = $request->getContent();
        $signature = $request->header('X-Fedapay-Signature');

        $result = $this->fedaPayService->handleWebhook($payload, $signature);

        if ($result['success']) {
            $event = $result['event'];
            $transaction = $result['transaction'];

            // Traiter selon le type d'événement
            switch ($event) {
                case 'transaction.approved':
                    $this->handleTransactionApproved($transaction);
                    break;
                case 'transaction.declined':
                    $this->handleTransactionDeclined($transaction);
                    break;
                case 'transaction.canceled':
                    $this->handleTransactionCanceled($transaction);
                    break;
            }

            return response()->json(['status' => 'success'], 200);
        }

        return response()->json(['status' => 'error'], 400);
    }

    /**
     * Vérifier le statut d'un paiement FedaPay
     */
    public function checkFedaPayStatus($transactionId)
    {
        $result = $this->fedaPayService->getTransactionStatus($transactionId);

        if ($result['success']) {
            // Mettre à jour le statut local
            $paiement = Paiement::where('fedapay_transaction_id', $transactionId)->first();
            
            if ($paiement) {
                $status = $this->mapFedaPayStatus($result['status']);
                $paiement->update(['status' => $status]);

                // Recalculer le statut de l'assurance si le paiement est terminé
                if ($status === 'completed') {
                    $this->recalculateAssuranceStatus($paiement->assurance_id);
                }

                return response()->json([
                    'success' => true,
                    'status' => $status,
                    'paiement' => $paiement
                ]);
            }
        }

        return response()->json([
            'success' => false,
            'error' => $result['error'] ?? 'Transaction non trouvée'
        ], 404);
    }

    private function handleTransactionApproved($transaction)
    {
        $paiement = Paiement::where('fedapay_transaction_id', $transaction['id'])->first();
        if ($paiement) {
            $paiement->update(['status' => 'completed']);

            // Si lié à une tranche (epargne), la marquer comme payée
            if (!empty($paiement->epargne_id)) {
                $epargne = \App\Models\Epargne::find($paiement->epargne_id);
                if ($epargne) {
                    $epargne->update([
                        'statuts' => 'Payé',
                        'date_paiement' => now(),
                    ]);
                }
            }
            // Paiement confirmé -> recalcul du statut de l'assurance
            $this->recalculateAssuranceStatus($paiement->assurance_id);
        }
    }

    private function handleTransactionDeclined($transaction)
    {
        $paiement = Paiement::where('fedapay_transaction_id', $transaction['id'])->first();
        if ($paiement) {
            $paiement->update(['status' => 'failed']);
        }
    }

    private function handleTransactionCanceled($transaction)
    {
        $paiement = Paiement::where('fedapay_transaction_id', $transaction['id'])->first();
        if ($paiement) {
            $paiement->update(['status' => 'canceled']);
            // Annulation -> s'assurer que l'assurance reste en cours
            $this->recalculateAssuranceStatus($paiement->assurance_id);
        }
    }

    private function mapFedaPayStatus($fedaPayStatus)
    {
        $statusMap = [
            'pending' => 'pending',
            'approved' => 'completed',
            'declined' => 'failed',
            'canceled' => 'canceled'
        ];

        return $statusMap[$fedaPayStatus] ?? 'pending';
    }

    /**
     * Recalcule et synchronise le statut de l'assurance en fonction des paiements confirmés.
     */
    private function recalculateAssuranceStatus($assuranceId)
    {
        if (!$assuranceId) return;
        $assurance = Assurance::find($assuranceId);
        if (!$assurance) return;

        // Somme des paiements confirmés
        $totalPaid = Paiement::where('assurance_id', $assuranceId)
            ->where('status', 'completed')
            ->sum('montant');

        $assuranceAmount = (float) $assurance->montant;
        $paidAmount = (float) $totalPaid;

        if ($assuranceAmount > 0 && $paidAmount >= $assuranceAmount) {
            if ($assurance->status !== 'solder') {
                $assurance->update(['status' => 'solder']);
            }
        } else {
            if ($assurance->status !== 'enCours') {
                $assurance->update(['status' => 'enCours']);
            }
        }
    }
}

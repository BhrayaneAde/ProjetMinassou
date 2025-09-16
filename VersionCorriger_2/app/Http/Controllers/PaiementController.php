<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Paiement;
use App\Models\Assurance;
use App\Services\FedaPayService;
use Illuminate\Support\Facades\Log;

class PaiementController extends Controller
{
    protected $fedaPayService;

    public function __construct(FedaPayService $fedaPayService)
    {
        $this->fedaPayService = $fedaPayService;
    }

    public function index(){
        $Paiement = Paiement::with(['user','assurance.client'])
            ->where('status', 'completed')
            ->orderBy('id','desc')
            ->get();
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

        // Tous les paiements commencent en 'pending' - même cash nécessite validation
        $status = 'pending';

        $paiement = Paiement::create([
            'assurance_id' => $assuranceId,
            'method_paiement' => $method,
            'select_phone' => $selectPhone,
            'phone' => $phone,
            'montant' => $amount,
            'user_id' => $userId,
            'status' => $status,
        ]);

        // Pour les paiements cash, validation manuelle requise
        if ($method === 'cash') {
            // Validation manuelle: admin doit confirmer le paiement cash
            // Le statut reste 'pending' jusqu'à validation manuelle
<<<<<<< HEAD
            Log::info('Cash payment created - manual validation required', [
=======
            \Log::info('Cash payment created - manual validation required', [
>>>>>>> d6ea7004da59501b504e751dc1df0283b3e20b9f
                'paiement_id' => $paiement->id,
                'assurance_id' => $assuranceId,
                'montant' => $amount
            ]);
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

    public function updatePaiementStatus(Request $request)
    {
        $this->validate($request, [
            'fedapay_transaction_id' => 'required|string',
            'status' => 'required|in:pending,completed,failed,canceled'
        ]);

        $paiement = Paiement::where('fedapay_transaction_id', $request->fedapay_transaction_id)->first();
        
        if (!$paiement) {
            return response()->json([
                'success' => false,
                'message' => 'Paiement non trouvé'
            ], 404);
        }

        $paiement->update(['status' => $request->status]);

        return response()->json([
            'success' => true,
            'message' => 'Statut du paiement mis à jour',
            'paiement' => $paiement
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
     * Gérer les redirections GET de FedaPay (annulation/succès)
     */
    public function fedaPayRedirect(Request $request)
    {
        $transactionId = $request->input('id');
        $status = $request->input('status');
        $close = $request->input('close');

<<<<<<< HEAD
        Log::info('FedaPay redirect received', [
=======
        \Log::info('FedaPay redirect received', [
>>>>>>> d6ea7004da59501b504e751dc1df0283b3e20b9f
            'transaction_id' => $transactionId,
            'status' => $status,
            'close' => $close,
            'all_params' => $request->all()
        ]);

<<<<<<< HEAD
        $frontendUrl = env('FRONTEND_URL', 'https://itsmbenin.com');
=======
        $frontendUrl = env('FRONTEND_URL', 'http://127.0.0.1:5173');
>>>>>>> d6ea7004da59501b504e751dc1df0283b3e20b9f

        // Traiter selon le statut
        if ($transactionId) {
            $paiement = Paiement::where('fedapay_transaction_id', $transactionId)->first();
            
            if ($paiement) {
                // Vérifier si c'est une vraie annulation (pas juste une redirection d'initiation)
                $timeSinceCreation = now()->diffInMinutes($paiement->created_at);
                
                if ($status === 'pending' && $close === 'true' && $timeSinceCreation > 1) {
                    // Transaction annulée par l'utilisateur (après au moins 1 minute)
                    $paiement->update(['status' => 'canceled']);
<<<<<<< HEAD
                     Log::info('Payment canceled by user', ['paiement_id' => $paiement->id]);
=======
                    \Log::info('Payment canceled by user', ['paiement_id' => $paiement->id]);
>>>>>>> d6ea7004da59501b504e751dc1df0283b3e20b9f
                    $redirectUrl = $frontendUrl . '/paiement-annule?transaction_id=' . $transactionId;
                    return response("<script>window.location.href = '{$redirectUrl}';</script>");
                } elseif ($status === 'approved') {
                    // Transaction approuvée
                    $paiement->update(['status' => 'completed']);
                    $this->recalculateAssuranceStatus($paiement->assurance_id);
                    $redirectUrl = $frontendUrl . '/paiement-succes?transaction_id=' . $transactionId;
                    return response("<script>window.location.href = '{$redirectUrl}';</script>");
                }
            }
        }

        // Redirection par défaut (probablement initiation)
        $redirectUrl = $frontendUrl . '/paiement';
        return response("<script>window.location.href = '{$redirectUrl}';</script>");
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
<<<<<<< HEAD
             Log::info('FedaPay: Transaction approuvée', [
=======
            \Log::info('FedaPay: Transaction approuvée', [
>>>>>>> d6ea7004da59501b504e751dc1df0283b3e20b9f
                'transaction_id' => $transaction['id'],
                'paiement_id' => $paiement->id,
                'montant' => $paiement->montant
            ]);
            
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
        } else {
<<<<<<< HEAD
             Log::warning('FedaPay: Transaction approuvée mais paiement non trouvé', [
=======
            \Log::warning('FedaPay: Transaction approuvée mais paiement non trouvé', [
>>>>>>> d6ea7004da59501b504e751dc1df0283b3e20b9f
                'transaction_id' => $transaction['id']
            ]);
        }
    }

    private function handleTransactionDeclined($transaction)
    {
        $paiement = Paiement::where('fedapay_transaction_id', $transaction['id'])->first();
        if ($paiement) {
<<<<<<< HEAD
             Log::warning('FedaPay: Transaction declined', [
=======
            \Log::warning('FedaPay: Transaction declined', [
>>>>>>> d6ea7004da59501b504e751dc1df0283b3e20b9f
                'transaction_id' => $transaction['id'],
                'paiement_id' => $paiement->id
            ]);
            $paiement->update(['status' => 'failed']);
        }
    }

    private function handleTransactionCanceled($transaction)
    {
        $paiement = Paiement::where('fedapay_transaction_id', $transaction['id'])->first();
        if ($paiement) {
<<<<<<< HEAD
             Log::info('FedaPay: Transaction canceled', [
=======
            \Log::info('FedaPay: Transaction canceled', [
>>>>>>> d6ea7004da59501b504e751dc1df0283b3e20b9f
                'transaction_id' => $transaction['id'],
                'paiement_id' => $paiement->id
            ]);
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
        $remainingAmount = max(0, $assuranceAmount - $paidAmount);

<<<<<<< HEAD
         Log::info('Recalcul statut assurance', [
=======
        \Log::info('Recalcul statut assurance', [
>>>>>>> d6ea7004da59501b504e751dc1df0283b3e20b9f
            'assurance_id' => $assuranceId,
            'montant_total' => $assuranceAmount,
            'montant_paye' => $paidAmount,
            'montant_restant' => $remainingAmount
        ]);

        // Optimisation: une seule mise à jour avec tous les changements
        $updates = ['montant_restant' => $remainingAmount];
        
        if ($remainingAmount <= 0 && $assurance->status !== 'solder') {
            $updates['status'] = 'solder';
<<<<<<< HEAD
             Log::info('Insurance fully paid', ['assurance_id' => $assuranceId]);
        } else if ($remainingAmount > 0 && $assurance->status !== 'enCours') {
            $updates['status'] = 'enCours';
        }
=======
            \Log::info('Insurance fully paid', ['assurance_id' => $assuranceId]);
        } elseif ($remainingAmount > 0 && $assurance->status !== 'enCours') {
            $updates['status'] = 'enCours';
        }
        
>>>>>>> d6ea7004da59501b504e751dc1df0283b3e20b9f
        $assurance->update($updates);
    }
}
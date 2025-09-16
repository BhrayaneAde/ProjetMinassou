<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Paiement;
use App\Models\Assurance;

class CashPaymentController extends Controller
{
    /**
     * Valider manuellement un paiement cash
     */
    public function validateCashPayment(Request $request, $paiementId)
    {
        $this->validate($request, [
            'action' => 'required|in:approve,reject',
            'admin_notes' => 'nullable|string|max:500'
        ]);

        $paiement = Paiement::where('id', $paiementId)
            ->where('method_paiement', 'cash')
            ->where('status', 'pending')
            ->first();

        if (!$paiement) {
            return response()->json([
                'success' => false,
                'message' => 'Paiement cash non trouvé ou déjà traité'
            ], 404);
        }

        $action = $request->input('action');
        $adminNotes = $request->input('admin_notes');

        if ($action === 'approve') {
            $paiement->update([
                'status' => 'completed',
                'admin_notes' => $adminNotes,
                'validated_at' => now(),
                'validated_by' => auth()->id()
            ]);

            // Recalculer le statut de l'assurance
            $this->recalculateAssuranceStatus($paiement->assurance_id);

            \Log::info('Cash payment approved', [
                'paiement_id' => $paiement->id,
                'admin_id' => auth()->id(),
                'notes' => $adminNotes
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Paiement cash approuvé',
                'paiement' => $paiement->fresh()
            ]);

        } else {
            $paiement->update([
                'status' => 'rejected',
                'admin_notes' => $adminNotes,
                'validated_at' => now(),
                'validated_by' => auth()->id()
            ]);

            \Log::info('Cash payment rejected', [
                'paiement_id' => $paiement->id,
                'admin_id' => auth()->id(),
                'notes' => $adminNotes
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Paiement cash rejeté',
                'paiement' => $paiement->fresh()
            ]);
        }
    }

    /**
     * Lister les paiements cash en attente de validation
     */
    public function getPendingCashPayments()
    {
        $payments = Paiement::with(['assurance.client', 'user'])
            ->where('method_paiement', 'cash')
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'payments' => $payments
        ]);
    }

    private function recalculateAssuranceStatus($assuranceId)
    {
        if (!$assuranceId) return;
        
        $assurance = Assurance::find($assuranceId);
        if (!$assurance) return;

        $totalPaid = Paiement::where('assurance_id', $assuranceId)
            ->where('status', 'completed')
            ->sum('montant');

        $remainingAmount = max(0, $assurance->montant - $totalPaid);
        
        $updates = ['montant_restant' => $remainingAmount];
        
        if ($remainingAmount <= 0 && $assurance->status !== 'solder') {
            $updates['status'] = 'solder';
        } elseif ($remainingAmount > 0 && $assurance->status !== 'enCours') {
            $updates['status'] = 'enCours';
        }
        
        $assurance->update($updates);
    }
}
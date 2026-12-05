<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\FollowUp;
use App\Models\Quotation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class FollowUpController extends Controller
{
    /**
     * Agrega un seguimiento y, opcionalmente, cambia el estado CRM.
     *
     * Reglas: solo quien tenga permiso quotations.add.followup y cumpla la
     * regla de propiedad (Quotation::canReceiveFollowUpFrom) puede llamar
     * esto. Si es el primer seguimiento de la cotización, se registra
     * first_attention_at. Si cambia el estado, se registra un ActivityLog.
     * Todo corre en una transacción.
     */
    public function store(Request $request, Quotation $quotation): RedirectResponse
    {
        abort_unless($quotation->canReceiveFollowUpFrom($request->user()), 403);

        $validated = $request->validate([
            'quote_number' => ['required', 'string', 'max:255'],
            'amount' => ['nullable', 'required_if:crm_status,'.Quotation::STATUS_GANADA, 'numeric', 'min:0', 'max:999999999.99'],
            'comment' => ['nullable', 'string', 'max:2000'],
            'crm_status' => ['nullable', Rule::in(Quotation::FOLLOW_UP_STATUSES)],
        ]);

        DB::transaction(function () use ($request, $quotation, $validated) {
            $oldStatus = $quotation->crm_status;
            $newStatus = $validated['crm_status'] ?? null;
            $statusChanged = $newStatus !== null && $newStatus !== $oldStatus;
            $isFirstAttention = is_null($quotation->first_attention_at);

            $oldQuoteNumber = $quotation->quote_number;
            $newQuoteNumber = $validated['quote_number'];
            $quoteNumberChanged = $newQuoteNumber !== $oldQuoteNumber;

            // El monto solo se pide (y se guarda) cuando se marca Ganada en
            // este mismo envio; fuera de ese caso se deja el valor que ya
            // tuviera la cotizacion, nunca se borra por no venir en el form.
            $newAmount = $newStatus === Quotation::STATUS_GANADA
                ? $validated['amount']
                : $quotation->amount;
            $amountChanged = $newAmount != $quotation->amount;

            $updates = ['quote_number' => $newQuoteNumber, 'amount' => $newAmount];

            if ($statusChanged) {
                $updates['crm_status'] = $newStatus;
            }

            if ($isFirstAttention) {
                $updates['first_attention_at'] = now();
            }

            $quotation->update($updates);

            if ($statusChanged) {
                ActivityLog::create([
                    'quotation_id' => $quotation->id,
                    'user_id' => $request->user()->id,
                    'action' => 'status_changed',
                    'old_value' => QuotationController::STATUS_LABELS[$oldStatus] ?? $oldStatus,
                    'new_value' => QuotationController::STATUS_LABELS[$newStatus] ?? $newStatus,
                ]);
            }

            if ($quoteNumberChanged) {
                ActivityLog::create([
                    'quotation_id' => $quotation->id,
                    'user_id' => $request->user()->id,
                    'action' => 'quote_number_changed',
                    'old_value' => $oldQuoteNumber,
                    'new_value' => $newQuoteNumber,
                ]);
            }

            if ($amountChanged) {
                ActivityLog::create([
                    'quotation_id' => $quotation->id,
                    'user_id' => $request->user()->id,
                    'action' => 'amount_changed',
                    'old_value' => $quotation->amount,
                    'new_value' => $newAmount,
                ]);
            }

            FollowUp::create([
                'quotation_id' => $quotation->id,
                'user_id' => $request->user()->id,
                'status' => $statusChanged ? $newStatus : $oldStatus,
                'quote_number' => $newQuoteNumber,
                'amount' => $newStatus === Quotation::STATUS_GANADA ? $validated['amount'] : null,
                'comment' => $validated['comment'] ?? null,
            ]);
        });

        return back()->with('status', __('Seguimiento registrado correctamente.'));
    }
}

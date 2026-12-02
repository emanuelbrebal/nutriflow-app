<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProtocolRequest;
use App\Models\Patient;
use App\Services\Diet\ProtocolService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class ProtocolController extends Controller
{
    public function __construct(private ProtocolService $protocols) {}

    /** Salva um novo protocolo para o paciente (autorização: `can:treat,patient`). */
    public function store(StoreProtocolRequest $request, Patient $patient): RedirectResponse
    {
        $this->protocols->create($patient, Auth::user()->nutritionist, $request->validated());

        return redirect()->route('nutritionist.my-patients')->with('success', 'Protocolo salvo com sucesso!');
    }
}

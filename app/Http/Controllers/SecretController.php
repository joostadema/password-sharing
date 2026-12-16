<?php

namespace App\Http\Controllers;

use App\Models\Secret;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

class SecretController extends Controller
{
    private const DISPLAY_TIMEZONE = 'Europe/Amsterdam';

    public function create()
    {
        return view('secrets.create');
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'ciphertext' => ['required', 'string', 'max:10000', 'regex:/^[A-Za-z0-9_-]+$/'],
            'iv' => ['required', 'string', 'size:16', 'regex:/^[A-Za-z0-9_-]+$/'],
            'expires_at' => ['required', 'date_format:Y-m-d'],
            'max_uses' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $expiresAt = Carbon::createFromFormat('Y-m-d', $validated['expires_at'], self::DISPLAY_TIMEZONE)->endOfDay();
        $today = Carbon::now(self::DISPLAY_TIMEZONE)->startOfDay();

        if ($expiresAt->lte($today->copy()->endOfDay()) || $expiresAt->gt($today->copy()->addDays(30)->endOfDay())) {
            throw ValidationException::withMessages([
                'expires_at' => 'The expiry date must be between tomorrow and 30 days from now.',
            ]);
        }

        $secret = Secret::create([
            'ciphertext' => $validated['ciphertext'],
            'iv' => $validated['iv'],
            'expires_at' => $expiresAt->utc(),
            'max_uses' => $validated['max_uses'] ?? null,
        ]);

        return response()->json(['url' => route('secrets.show', $secret)], 201);
    }

    public function show(Secret $secret)
    {
        return view('secrets.show')->with('secret', $secret);
    }

    public function reveal(Secret $secret): JsonResponse
    {
        if ($secret->expires_at->isPast()) {
            $secret->delete();
            abort(410, 'Password link has expired.');
        }

        $counted = Secret::whereKey($secret->id)
            ->where(fn ($query) => $query->whereNull('max_uses')->orWhereColumn('use_count', '<', 'max_uses'))
            ->increment('use_count');

        if ($counted === 0) {
            abort(410);
        }

        Secret::whereKey($secret->id)
            ->whereNotNull('max_uses')
            ->whereColumn('use_count', '>=', 'max_uses')
            ->delete();

        return response()->json(['ciphertext' => $secret->ciphertext, 'iv' => $secret->iv]);
    }
}

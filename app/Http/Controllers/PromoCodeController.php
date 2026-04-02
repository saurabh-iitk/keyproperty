<?php

namespace App\Http\Controllers;

use App\Models\PromoCode;
use Illuminate\Http\Request;

class PromoCodeController extends Controller
{
    public function index()
    {
        $promoCodes = PromoCode::all();
        $data['title'] = 'All Promo Codes';
        return view('admin.promo-codes.index', compact('promoCodes'), $data);
    }

    public function create()
    {
        $data['title'] = 'All Promo Codes';
        return view('admin.promo-codes.add', $data);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'code' => 'required|unique:promo_codes|regex:/^[A-Za-z0-9]+$/|uppercase',
            'type' => 'required|in:flat,percentage',
            'amount' => 'required|numeric|min:0',
            'max_uses' => 'nullable|numeric|min:1',
            'expiry_date' => 'nullable|date'
        ], [
            'code.regex' => 'The promo code may only contain letters and numbers.'
        ]);
    
        $validatedData['code'] = strtoupper($validatedData['code']);

        PromoCode::create($validatedData);
    
        return redirect()->route('promo-codes.index')->with('success', 'Promo code created successfully!');
    }

    public function edit(PromoCode $promoCode)
    {
        $data['title'] = 'Edit Promo Code';
        return view('admin.promo-codes.edit', compact('promoCode'), $data);
    }

    public function update(Request $request, PromoCode $promoCode)
    {
        try {
            $validatedData = $request->validate([
                'code' => [
                    'required',
                    'regex:/^[A-Za-z0-9]+$/'
                ],
                'type' => 'required|in:flat,percentage',
                'amount' => 'required|numeric|min:0',
                'max_uses' => 'nullable|numeric|min:1',
                'expiry_date' => 'nullable|date'
            ]);

            // Convert the code to uppercase
            $validatedData['code'] = strtoupper($validatedData['code']);


            $existingCodeCount = PromoCode::where('code', $validatedData['code'])
                ->where('id', '!=', $promoCode->id) // Exclude the current promo code
                ->count();

            // If the code already exists, redirect back
            if ($existingCodeCount > 0) {
                return redirect()->back()->withInput()->withErrors(['code' => 'The promo code has already been taken.']);
            }


            $promoCode->update($validatedData);

            return redirect()->route('promo-codes.index')->with('success', 'Promo code updated successfully!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Handle validation errors
            $errorMessage = $e->validator->errors()->first(); // Get the first error message
            return redirect()->back()->withInput()->with('error', $errorMessage);
        }
    }





    public function destroy(PromoCode $promoCode)
    {
        $promoCode->delete();
        return redirect()->route('promo-codes.index')->with('success', 'Promo code deleted successfully!');
    }
}

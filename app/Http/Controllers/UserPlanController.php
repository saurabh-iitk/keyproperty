<?php

namespace App\Http\Controllers;
use App\Models\PlanActivation;
use App\Models\User;
use App\Models\Package;
use Illuminate\Http\Request;
use Auth;

class UserPlanController extends Controller
{

    public function index()
    {
        $plan_data = PlanActivation::select('plan_activation.*', 'users.name as uname', 'packages.name as pname')
            ->join('users', 'users.id', '=', 'plan_activation.user_id')
            ->join('packages', 'packages.id', '=', 'plan_activation.pkg_id')
            ->get();
        $data['title'] = 'All User Plans';
        return view('admin.user-plan.index', compact('plan_data', 'data'), $data);
    }



    public function create()
    {
        $user_data = User::whereNotIn('role_id', [1])->get();
        $package_data = Package::whereNotIn('id', [1])->get();

        $data['title'] = 'All Promo Codes';
        return view('admin.user-plan.add', compact('user_data', 'package_data'), $data);
    }

    public function store(Request $request)
    {
        $current_date = date("Y-m-d H:i:s");
        $expiry_date = date('Y-m-d H:i:s', strtotime($current_date . ' +30 days'));
        $id = Auth::user()->id;

        $existingActivation = PlanActivation::where('user_id', $request->user_id)
            ->where('pkg_id', $request->pkg_id)
            ->first();

        if ($existingActivation) {
            if ($existingActivation->expiry_date < $current_date) {
                $existingActivation->start_date = $current_date;
                $existingActivation->expiry_date = $expiry_date;
                $existingActivation->save();
                return redirect()->route('user-plan.index')->with('success', 'Promo code updated successfully!');
            } else {
                return redirect()->route('user-plan.index')->with('alert', 'Activation record already exists for the user and package.');
            }
        } else {
            $data_array = array(
                'activation_by' => $id,
                'user_id' => $request->user_id,
                'pkg_id' => $request->pkg_id,
                'start_date' => $current_date,
                'expiry_date' => $expiry_date,
            );
            PlanActivation::create($data_array);
            return redirect()->route('user-plan.index')->with('success', 'Promo code created successfully!');
        }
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
}



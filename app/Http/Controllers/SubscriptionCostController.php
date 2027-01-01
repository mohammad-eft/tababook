<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\subscription_cost;
use App\classes\homeSetting;
use Illuminate\Support\Facades\Auth;

class SubscriptionCostController extends Controller
{
    public function create()
    {
        return view('admin.plan.createSubscription');
    }
    public function store(Request $request)
    {
        $subscriptionCost = subscription_cost::insertGetId([
            'title' => $request->title , 
            'cost' => $request->cost,
        ]);
        // return view('admin.setting.subCostIndex');
        return to_route('debt.index');
    }
    public function index()
    {
        $subscription_cost = subscription_cost::all();
        return view('admin.plan.subCostIndex' , ['subscription_cost'=> $subscription_cost]);
    }
    public function edit($id)
    {
        $subscriptionCost = subscription_cost::findOrFail($id);
        return view('admin.plan.subCostEdit', ['subscriptionCost' => $subscriptionCost]);
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'cost' => 'required|numeric|min:0',
        ]);

        $subscriptionCost = subscription_cost::findOrFail($id);

        $subscriptionCost->update([
            'title' => $request->title,
            'cost' => $request->cost,
        ]);

        return redirect()
            ->route('debt.index')
            ->with('message', 'پلن با موفقیت ویرایش شد.');
    }
    public function delete($id)
    {
        $subscriptionCost = subscription_cost::findOrFail($id);

        $subscriptionCost->delete();

        return redirect()->back()->with('message', 'پلن با موفقیت حذف شد.');
    }
    public function userIndex()
    {
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('message', 'برای مشاهده پلن‌های اجاره ابتدا وارد حساب کاربری شوید.');
        }

        $plans = subscription_cost::all();
        $setting = homeSetting::all();

        return view('user.subscriptionCost.index', ['plans'=>$plans , 'setting'=>$setting]);
    }
    
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'member');

        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        if ($request->has('search') && $request->search !== '') {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                    ->orWhere('email', 'like', "%{$request->search}%")
                    ->orWhere('id_card', 'like', "%{$request->search}%");
            });
        }

        $members = $query->latest()->paginate(20);

        return view('admin.members.index', compact('members'));
    }

    public function create()
    {
        return view('admin.members.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'phone' => 'required|string|max:20',
            'id_card' => 'required|string|size:13|unique:users',
            'address' => 'required|string',
            'password' => ['required', 'confirmed', Password::min(8)],
            'role' => 'required|in:member',
            'status' => 'required|in:active,pending',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'id_card' => $request->id_card,
            'address' => $request->address,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.members.index')
            ->with('success', 'เพิ่มสมาชิกสำเร็จ');
    }

    public function show(User $member)
    {
        if ($member->role !== 'member') {
            abort(404);
        }

        $member->load(['savings', 'loans.loanType', 'loans.payments']);

        $totalSavings = $member->savings()->where('status', 'approved')->sum('amount');
        $outstandingDebt = $member->loans()->where('status', 'disbursed')->sum('amount');

        return view('admin.members.show', compact('member', 'totalSavings', 'outstandingDebt'));
    }

    public function approve(User $member)
    {
        if ($member->status !== 'pending') {
            return back()->with('error', 'สมาชิกนี้ไม่ได้อยู่ในสถานะรอการอนุมัติ');
        }

        $member->update(['status' => 'active']);

        $member->notifications()->create([
            'title' => 'บัญชีได้รับการอนุมัติ',
            'message' => 'บัญชีของคุณได้รับการอนุมัติแล้ว สามารถเข้าใช้งานระบบได้',
            'type' => 'general',
        ]);

        return back()->with('success', 'อนุมัติสมาชิกสำเร็จ');
    }

    public function suspend(User $member)
    {
        if ($member->role === 'admin') {
            return back()->with('error', 'ไม่สามารถระงับบัญชีผู้ดูแลระบบได้');
        }

        $member->update(['status' => 'suspended']);

        return back()->with('success', 'ระงับบัญชีสมาชิกสำเร็จ');
    }

    public function activate(User $member)
    {
        $member->update(['status' => 'active']);

        return back()->with('success', 'เปิดใช้งานบัญชีสมาชิกสำเร็จ');
    }

    public function update(Request $request, User $member)
    {
        if ($member->role !== 'member') {
            abort(404);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
        ]);

        $member->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'address' => $request->address,
        ]);

        return redirect()->route('admin.members.show', $member)
            ->with('success', 'อัปเดตข้อมูลสมาชิกสำเร็จ');
    }
}

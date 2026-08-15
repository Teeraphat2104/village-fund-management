<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MemberSaving;
use Illuminate\Http\Request;

class SavingController extends Controller
{
    public function index(Request $request)
    {
        $query = MemberSaving::with('user');

        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        $savings = $query->latest()->paginate(20);

        return view('admin.savings.index', compact('savings'));
    }

    public function show(MemberSaving $saving)
    {
        $saving->load('user');

        return view('admin.savings.show', compact('saving'));
    }

    public function approve(MemberSaving $saving)
    {
        if ($saving->status !== 'pending') {
            return back()->with('error', 'สลิปนี้ไม่ได้อยู่ในสถานะรอตรวจสอบ');
        }

        $saving->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        $saving->user->notifications()->create([
            'title' => 'เงินสัจจะได้รับการอนุมัติ',
            'message' => "เงินสัจจะเดือน {$saving->month} จำนวน {$saving->amount} บาท ได้รับการอนุมัติแล้ว",
            'type' => 'general',
        ]);

        return back()->with('success', 'อนุมัติสลิปสำเร็จ');
    }

    public function reject(MemberSaving $saving)
    {
        if ($saving->status !== 'pending') {
            return back()->with('error', 'สลิปนี้ไม่ได้อยู่ในสถานะรอตรวจสอบ');
        }

        $saving->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        $saving->user->notifications()->create([
            'title' => 'เงินสัจจะถูกปฏิเสธ',
            'message' => "เงินสัจจะเดือน {$saving->month} ถูกปฏิเสธ กรุณาส่งใหม่",
            'type' => 'general',
        ]);

        return back()->with('success', 'ปฏิเสธสลิปสำเร็จ');
    }
}

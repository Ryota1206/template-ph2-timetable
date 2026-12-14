<?php

namespace App\Http\Controllers;

use App\Models\TimetableEntry;
use Illuminate\Support\Facades\DB;

class EntryApprovalController extends Controller
{
    public function approve(TimetableEntry $entry)
    {
        return DB::transaction(function () use ($entry) {
            $course = $entry->course()->lockForUpdate()->firstOrFail();
            $entry = TimetableEntry::query()
                ->lockForUpdate()
                ->findOrFail($entry->id);
            if ($entry->status !== 'pending') {
                return back()->withErrors(['approval' => '申請中の申請だけ承認できます。']);
            }
            $approvedCount = TimetableEntry::where('course_id', $entry->course_id)
                ->where('status', 'approved')
                ->count();
            if ($approvedCount >= $course->capacity) {
                return back()->withErrors(['approval' => 'この授業は定員に達しています。']);
            }
            $entry->status = 'approved';
            $entry->decided_at = now();
            $entry->save();

            return back();
        });

    }

    public function reject(TimetableEntry $entry)
    {
        $updated =TimetableEntry::whereKey($entry->id)
        ->where('status','pending')
        ->update([
            'status'=>'rejected',
            'decided_at'=>now(),
        ]);
        if($updated ===0){
            return back()->withErrors(['approval'=>'申請中の申請だけ却下できます。']);
        }
        return back();
    }

    public function index()
    {
        $entries = TimetableEntry::where('status', 'pending')
            ->with('course', 'user')
            ->get();

        return view('admin.entries.index', [
            'entries' => $entries,
        ]);
    }
}
